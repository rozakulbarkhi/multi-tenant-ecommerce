<?php

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Event;

// Disable tenant database creation and deletion events for unit tests
beforeEach(function () {
    Event::fake([
        \Stancl\Tenancy\Events\TenantCreated::class,
        \Stancl\Tenancy\Events\CreatingDatabase::class,
        \Stancl\Tenancy\Events\DatabaseCreated::class,
        \Stancl\Tenancy\Events\TenantDeleted::class,
        \Stancl\Tenancy\Events\DeletingDatabase::class,
        \Stancl\Tenancy\Events\DatabaseDeleted::class,
    ]);
});

test('can create dynamic database connection for tenant', function () {
    $tenant = Tenant::create([
        'name' => 'Dynamic Connection Tenant',
        'domain' => 'dynamic.example.com',
        'database' => 'tenant_dynamic_db',
    ]);

    // Create dynamic database connection configuration
    $connectionName = "tenant_{$tenant->id}";
    $config = [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ];

    Config::set("database.connections.{$connectionName}", $config);

    // Test that the connection can be established
    expect(Config::get("database.connections.{$connectionName}"))->toBe($config);

    // Test connection
    DB::purge($connectionName);
    $connection = DB::connection($connectionName);
    expect($connection)->not->toBeNull();
});

test('can switch default database connection', function () {
    $tenant = Tenant::create([
        'name' => 'Switch Connection Tenant',
        'domain' => 'switch.example.com',
        'database' => 'tenant_switch_db',
    ]);

    $originalConnection = Config::get('database.default');
    $newConnectionName = "tenant_{$tenant->id}";

    // Configure new connection
    Config::set("database.connections.{$newConnectionName}", [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    // Switch default connection
    Config::set('database.default', $newConnectionName);
    DB::purge($newConnectionName);
    DB::reconnect($newConnectionName);

    expect(Config::get('database.default'))->toBe($newConnectionName);

    // Restore original connection
    Config::set('database.default', $originalConnection);
    DB::reconnect($originalConnection);
});

test('tenant databases are isolated from each other', function () {
    $tenant1 = Tenant::create([
        'name' => 'Isolation Tenant 1',
        'domain' => 'isolation1.example.com',
        'database' => 'tenant_isolation1_db',
    ]);

    $tenant2 = Tenant::create([
        'name' => 'Isolation Tenant 2',
        'domain' => 'isolation2.example.com',
        'database' => 'tenant_isolation2_db',
    ]);

    $connection1 = "tenant_{$tenant1->id}";
    $connection2 = "tenant_{$tenant2->id}";

    // Configure separate connections
    Config::set("database.connections.{$connection1}", [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    Config::set("database.connections.{$connection2}", [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    // Create table in first tenant database
    Schema::connection($connection1)->create('test_table', function ($table) {
        $table->id();
        $table->string('name');
    });

    DB::connection($connection1)->table('test_table')->insert(['name' => 'Tenant 1 Data']);

    // Verify second tenant doesn't have the table
    expect(Schema::connection($connection2)->hasTable('test_table'))->toBeFalse();

    // Verify first tenant has the data
    $count = DB::connection($connection1)->table('test_table')->count();
    expect($count)->toBe(1);
});

test('can execute queries on specific tenant connection', function () {
    $tenant = Tenant::create([
        'name' => 'Query Tenant',
        'domain' => 'query.example.com',
        'database' => 'tenant_query_db',
    ]);

    $connectionName = "tenant_{$tenant->id}";

    Config::set("database.connections.{$connectionName}", [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    // Create a test table
    Schema::connection($connectionName)->create('test_queries', function ($table) {
        $table->id();
        $table->string('title');
        $table->text('content');
    });

    // Insert data
    DB::connection($connectionName)->table('test_queries')->insert([
        'title' => 'Test Query',
        'content' => 'This is test content',
    ]);

    // Query data
    $result = DB::connection($connectionName)->table('test_queries')->first();

    expect($result)->not->toBeNull();
    expect($result->title)->toBe('Test Query');
    expect($result->content)->toBe('This is test content');
});

test('can handle database transactions on tenant connection', function () {
    $tenant = Tenant::create([
        'name' => 'Transaction Tenant',
        'domain' => 'transaction.example.com',
        'database' => 'tenant_transaction_db',
    ]);

    $connectionName = "tenant_{$tenant->id}";

    Config::set("database.connections.{$connectionName}", [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    // Create test table
    Schema::connection($connectionName)->create('transaction_test', function ($table) {
        $table->id();
        $table->string('name');
    });

    // Test successful transaction
    DB::connection($connectionName)->transaction(function () use ($connectionName) {
        DB::connection($connectionName)->table('transaction_test')->insert(['name' => 'Transaction Data']);
    });

    $count = DB::connection($connectionName)->table('transaction_test')->count();
    expect($count)->toBe(1);

    // Test rolled back transaction
    try {
        DB::connection($connectionName)->transaction(function () use ($connectionName) {
            DB::connection($connectionName)->table('transaction_test')->insert(['name' => 'Rollback Data']);
            throw new \Exception('Force rollback');
        });
    } catch (\Exception $e) {
        // Expected exception
    }

    $count = DB::connection($connectionName)->table('transaction_test')->count();
    expect($count)->toBe(1); // Should still be 1, rollback data not committed
});

test('can check if tenant database connection exists', function () {
    $tenant = Tenant::create([
        'name' => 'Exists Check Tenant',
        'domain' => 'exists.example.com',
        'database' => 'tenant_exists_db',
    ]);

    $connectionName = "tenant_{$tenant->id}";

    // Initially should not exist
    expect(Config::has("database.connections.{$connectionName}"))->toBeFalse();

    // Create connection
    Config::set("database.connections.{$connectionName}", [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    // Now should exist
    expect(Config::has("database.connections.{$connectionName}"))->toBeTrue();
});

test('can remove tenant database connection', function () {
    $tenant = Tenant::create([
        'name' => 'Remove Connection Tenant',
        'domain' => 'remove.example.com',
        'database' => 'tenant_remove_db',
    ]);

    $connectionName = "tenant_{$tenant->id}";

    // Create connection
    Config::set("database.connections.{$connectionName}", [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    expect(Config::has("database.connections.{$connectionName}"))->toBeTrue();

    // Remove connection
    Config::set("database.connections.{$connectionName}", null);

    expect(Config::get("database.connections.{$connectionName}"))->toBeNull();
});

test('can handle multiple concurrent tenant connections', function () {
    $tenants = [];
    $connections = [];

    // Create multiple tenants
    for ($i = 1; $i <= 3; $i++) {
        $tenant = Tenant::create([
            'name' => "Concurrent Tenant {$i}",
            'domain' => "concurrent{$i}.example.com",
            'database' => "tenant_concurrent_{$i}_db",
        ]);

        $tenants[] = $tenant;
        $connectionName = "tenant_{$tenant->id}";
        $connections[] = $connectionName;

        Config::set("database.connections.{$connectionName}", [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    // Verify all connections exist
    foreach ($connections as $connection) {
        expect(Config::has("database.connections.{$connection}"))->toBeTrue();
    }

    // Create different tables in each connection
    foreach ($connections as $index => $connection) {
        Schema::connection($connection)->create("table_{$index}", function ($table) {
            $table->id();
            $table->string('data');
        });

        DB::connection($connection)->table("table_{$index}")->insert([
            'data' => "Data for connection {$index}"
        ]);
    }

    // Verify isolation - each connection should only have its own table
    foreach ($connections as $index => $connection) {
        expect(Schema::connection($connection)->hasTable("table_{$index}"))->toBeTrue();

        // Check other tables don't exist in this connection
        foreach ($connections as $otherIndex => $otherConnection) {
            if ($index !== $otherIndex) {
                expect(Schema::connection($connection)->hasTable("table_{$otherIndex}"))->toBeFalse();
            }
        }
    }
});

test('can perform schema operations on tenant database', function () {
    $tenant = Tenant::create([
        'name' => 'Schema Tenant',
        'domain' => 'schema.example.com',
        'database' => 'tenant_schema_db',
    ]);

    $connectionName = "tenant_{$tenant->id}";

    Config::set("database.connections.{$connectionName}", [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ]);

    // Create table
    Schema::connection($connectionName)->create('schema_test', function ($table) {
        $table->id();
        $table->string('name');
        $table->integer('age');
    });

    expect(Schema::connection($connectionName)->hasTable('schema_test'))->toBeTrue();

    // Add column
    Schema::connection($connectionName)->table('schema_test', function ($table) {
        $table->string('email')->nullable();
    });

    expect(Schema::connection($connectionName)->hasColumn('schema_test', 'email'))->toBeTrue();

    // Drop table
    Schema::connection($connectionName)->dropIfExists('schema_test');

    expect(Schema::connection($connectionName)->hasTable('schema_test'))->toBeFalse();
});

test('tenant database connection configuration is validated', function () {
    $tenant = Tenant::create([
        'name' => 'Validation Tenant',
        'domain' => 'validation.example.com',
        'database' => 'tenant_validation_db',
    ]);

    $connectionName = "tenant_{$tenant->id}";

    // Test valid configuration
    $validConfig = [
        'driver' => 'sqlite',
        'database' => ':memory:',
        'prefix' => '',
    ];

    Config::set("database.connections.{$connectionName}", $validConfig);

    $retrievedConfig = Config::get("database.connections.{$connectionName}");
    expect($retrievedConfig)->toBe($validConfig);
    expect($retrievedConfig['driver'])->toBe('sqlite');
    expect($retrievedConfig['database'])->toBe(':memory:');

    // Test that connection can be established
    $connection = DB::connection($connectionName);
    expect($connection)->not->toBeNull();
});

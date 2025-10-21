<?php

namespace Tests;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

abstract class TenantTestCase extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant1;
    protected Tenant $tenant2;
    protected User $adminUser1;
    protected User $customerUser1;
    protected User $adminUser2;
    protected User $customerUser2;

    protected function setUp(): void
    {
        parent::setUp();

        try {
            DB::statement("SET SESSION sql_mode=''");
            DB::statement("SET SESSION max_prepared_stmt_count=0");
        } catch (\Exception $e) {
        }

        DB::disconnect();

        DB::connection('central')->setPdo(null);

        $this->setupTenants();
        $this->setupTenantUsers();
    }

    /**
     * Create test tenants with their databases
     */
    protected function setupTenants(): void
    {
        try {
            DB::statement("SET SESSION sql_mode=''");
            DB::statement("SET SESSION max_prepared_stmt_count=0");
        } catch (\Exception $e) {
        }

        DB::disconnect();

        DB::connection('central')->setPdo(null);

        $this->tenant1 = Tenant::create([
            'id' => 'test-tenant-1',
            'name' => 'Test Tenant 1',
            'description' => 'First test tenant',
            'email' => 'admin@tenant1.test',
            'is_active' => true,
        ]);

        $this->tenant1->domains()->create([
            'domain' => 'tenant1.test',
        ]);

        $this->tenant2 = Tenant::create([
            'id' => 'test-tenant-2',
            'name' => 'Test Tenant 2',
            'description' => 'Second test tenant',
            'email' => 'admin@tenant2.test',
            'is_active' => true,
        ]);

        $this->tenant2->domains()->create([
            'domain' => 'tenant2.test',
        ]);

        DB::disconnect();

        $this->runTenantMigrations($this->tenant1);
        $this->runTenantMigrations($this->tenant2);
    }

    /**
     * Run migrations for a specific tenant
     */
    protected function runTenantMigrations(Tenant $tenant): void
    {
        DB::disconnect();

        tenancy()->initialize($tenant);

        try {
            DB::statement("SET SESSION sql_mode=''");
            DB::statement("SET SESSION max_prepared_stmt_count=0");
        } catch (\Exception $e) {
        }

        DB::connection()->setPdo(null);

        $this->artisan('migrate', [
            '--path' => 'database/migrations/tenant',
            '--realpath' => true,
            '--force' => true,
        ]);

        tenancy()->end();

        DB::disconnect();
        DB::reconnect('central');
        DB::connection('central')->setPdo(null);
    }

    /**
     * Setup users for each tenant
     */
    protected function setupTenantUsers(): void
    {
        tenancy()->initialize($this->tenant1);

        try {
            DB::statement("SET SESSION sql_mode=''");
            DB::statement("SET SESSION max_prepared_stmt_count=0");
        } catch (\Exception $e) {
        }

        DB::connection()->setPdo(null);

        $this->adminUser1 = User::create([
            'name' => 'Admin User 1',
            'email' => 'admin@tenant1.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->customerUser1 = User::create([
            'name' => 'Customer User 1',
            'email' => 'customer@tenant1.test',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        tenancy()->end();

        tenancy()->initialize($this->tenant2);

        try {
            DB::statement("SET SESSION sql_mode=''");
            DB::statement("SET SESSION max_prepared_stmt_count=0");
        } catch (\Exception $e) {
        }

        DB::connection()->setPdo(null);

        $this->adminUser2 = User::create([
            'name' => 'Admin User 2',
            'email' => 'admin@tenant2.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->customerUser2 = User::create([
            'name' => 'Customer User 2',
            'email' => 'customer@tenant2.test',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        tenancy()->end();
    }

    /**
     * Initialize tenancy for a specific tenant
     */
    protected function initializeTenancy(Tenant $tenant): void
    {
        tenancy()->initialize($tenant);
    }

    /**
     * End current tenancy
     */
    protected function endTenancy(): void
    {
        tenancy()->end();
    }

    /**
     * Assert that data exists only in the specified tenant's database
     */
    protected function assertDataExistsOnlyInTenant(Tenant $tenant, string $table, array $conditions): void
    {
        $this->initializeTenancy($tenant);
        $this->assertDatabaseHas($table, $conditions);
        $this->endTenancy();

        $otherTenant = $tenant->id === $this->tenant1->id ? $this->tenant2 : $this->tenant1;
        $this->initializeTenancy($otherTenant);
        $this->assertDatabaseMissing($table, $conditions);
        $this->endTenancy();
    }

    /**
     * Get the count of records in a table for a specific tenant
     */
    protected function getRecordCountForTenant(Tenant $tenant, string $table): int
    {
        $this->initializeTenancy($tenant);
        $count = DB::table($table)->count();
        $this->endTenancy();

        return $count;
    }

    /**
     * Run a closure within a tenant context
     */
    protected function runInTenantContext(Tenant $tenant, \Closure $callback)
    {
        tenancy()->initialize($tenant);

        try {
            return $callback();
        } finally {
            tenancy()->end();
        }
    }

    protected function tearDown(): void
    {
        try {
            DB::statement("SET SESSION sql_mode=''");
            DB::statement("SET SESSION max_prepared_stmt_count=0");
        } catch (\Exception $e) {
        }

        if (isset($this->tenant1)) {
            try {
                DB::disconnect();
                $this->tenant1->delete();
            } catch (\Exception $e) {
                Log::warning('Tenant cleanup error: ' . $e->getMessage());
            }
        }

        if (isset($this->tenant2)) {
            try {
                DB::disconnect();
                $this->tenant2->delete();
            } catch (\Exception $e) {
                Log::warning('Tenant cleanup error: ' . $e->getMessage());
            }
        }

        parent::tearDown();
    }
}

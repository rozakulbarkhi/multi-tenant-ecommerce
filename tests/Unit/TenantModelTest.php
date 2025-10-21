<?php

use App\Models\Tenant;
use Illuminate\Support\Str;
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

test('tenant model can be created with required attributes', function () {
    $tenant = Tenant::create([
        'name' => 'Test Tenant',
        'email' => 'test@example.com',
    ]);

    expect($tenant)->toBeInstanceOf(Tenant::class);
    expect($tenant->id)->toBeString();
    expect($tenant->name)->toBe('Test Tenant');
    expect($tenant->email)->toBe('test@example.com');
});

test('tenant model has correct fillable attributes', function () {
    $tenant = new Tenant();
    
    expect($tenant->getFillable())->toContain('name');
    expect($tenant->getFillable())->toContain('email');
    expect($tenant->getFillable())->toContain('description');
    expect($tenant->getFillable())->toContain('is_active');
});

test('tenant model can be found by id', function () {
    $tenant = Tenant::create([
        'name' => 'Findable Tenant',
        'email' => 'findable@example.com',
    ]);

    $foundTenant = Tenant::find($tenant->id);

    expect($foundTenant)->not->toBeNull();
    expect($foundTenant->name)->toBe('Findable Tenant');
    expect($foundTenant->email)->toBe('findable@example.com');
});

test('tenant model can be updated', function () {
    $tenant = Tenant::create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
    ]);

    $tenant->update([
        'name' => 'Updated Name',
        'email' => 'updated@example.com',
    ]);

    expect($tenant->fresh()->name)->toBe('Updated Name');
    expect($tenant->fresh()->email)->toBe('updated@example.com');
});

test('tenant model can be deleted', function () {
    $tenant = Tenant::create([
        'name' => 'Delete Test Tenant',
        'email' => 'delete@example.com',
    ]);

    $tenantId = $tenant->id;
    $tenant->delete();

    expect(Tenant::find($tenantId))->toBeNull();
});

test('tenant model can have multiple tenants', function () {
    $tenant1 = Tenant::create([
        'name' => 'Tenant One',
        'email' => 'tenant1@example.com',
    ]);

    $tenant2 = Tenant::create([
        'name' => 'Tenant Two',
        'email' => 'tenant2@example.com',
    ]);

    expect(Tenant::count())->toBeGreaterThanOrEqual(2);
    expect($tenant1->name)->toBe('Tenant One');
    expect($tenant2->name)->toBe('Tenant Two');
});

test('tenant model stores timestamps correctly', function () {
    $beforeCreation = now()->subSecond();
    
    $tenant = Tenant::create([
        'name' => 'Timestamp Test Tenant',
        'email' => 'timestamp@example.com',
    ]);

    $afterCreation = now()->addSecond();

    expect($tenant->created_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
    expect($tenant->updated_at)->toBeInstanceOf(\Illuminate\Support\Carbon::class);
    expect($tenant->created_at->between($beforeCreation, $afterCreation))->toBeTrue();
    expect($tenant->updated_at->between($beforeCreation, $afterCreation))->toBeTrue();
});

test('tenant model can be serialized to array', function () {
    $tenant = Tenant::create([
        'name' => 'Array Test Tenant',
        'email' => 'array@example.com',
        'description' => 'Test description',
        'is_active' => true,
    ]);

    $array = $tenant->toArray();

    expect($array)->toBeArray();
    expect($array)->toHaveKey('id');
    expect($array)->toHaveKey('name');
    expect($array)->toHaveKey('email');
    expect($array)->toHaveKey('description');
    expect($array)->toHaveKey('is_active');
    expect($array['name'])->toBe('Array Test Tenant');
    expect($array['email'])->toBe('array@example.com');
});

test('tenant model can be serialized to json', function () {
    $tenant = Tenant::create([
        'name' => 'JSON Test Tenant',
        'email' => 'json@example.com',
        'description' => 'Test description for JSON',
        'is_active' => false,
    ]);

    $json = $tenant->toJson();

    expect($json)->toBeString();
    
    $decoded = json_decode($json, true);
    expect($decoded)->toBeArray();
    expect($decoded['name'])->toBe('JSON Test Tenant');
    expect($decoded['email'])->toBe('json@example.com');
    expect($decoded['is_active'])->toBeFalse();
});

test('tenant model has correct table name', function () {
    $tenant = new Tenant();
    
    expect($tenant->getTable())->toBe('tenants');
});

test('tenant model uses correct primary key', function () {
    $tenant = new Tenant();
    
    expect($tenant->getKeyName())->toBe('id');
    expect($tenant->getKeyType())->toBe('string');
    expect($tenant->getIncrementing())->toBeFalse();
});

test('tenant model has correct connection', function () {
    $tenant = new Tenant();
    
    expect($tenant->getConnectionName())->toBe('central');
});

test('tenant model has correct casts', function () {
    $tenant = new Tenant();
    
    expect($tenant->getCasts())->toHaveKey('is_active');
    expect($tenant->getCasts()['is_active'])->toBe('boolean');
});

test('tenant model has custom columns defined', function () {
    $customColumns = Tenant::getCustomColumns();
    
    expect($customColumns)->toBeArray();
    expect($customColumns)->toContain('name');
    expect($customColumns)->toContain('email');
    expect($customColumns)->toContain('description');
    expect($customColumns)->toContain('is_active');
});

test('tenant model can have description', function () {
    $tenant = Tenant::create([
        'name' => 'Description Test Tenant',
        'email' => 'description@example.com',
        'description' => 'This is a test description',
    ]);

    expect($tenant->description)->toBe('This is a test description');
});

test('tenant model defaults is_active to true', function () {
    $tenant = Tenant::create([
        'name' => 'Active Test Tenant',
        'email' => 'active@example.com',
    ]);

    expect($tenant->is_active)->toBeTrue();
});

test('tenant model can be set as inactive', function () {
    $tenant = Tenant::create([
        'name' => 'Inactive Test Tenant',
        'email' => 'inactive@example.com',
        'is_active' => false,
    ]);

    expect($tenant->is_active)->toBeFalse();
});
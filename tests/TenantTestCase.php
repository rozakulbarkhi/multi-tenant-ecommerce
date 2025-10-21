<?php

namespace Tests;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

        $this->setupTenants();
        $this->setupTenantUsers();
    }

    /**
     * Create test tenants with their databases
     */
    protected function setupTenants(): void
    {
        // Create first tenant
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

        // Create second tenant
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

        // Run migrations for both tenants
        $this->runTenantMigrations($this->tenant1);
        $this->runTenantMigrations($this->tenant2);
    }

    /**
     * Run migrations for a specific tenant
     */
    protected function runTenantMigrations(Tenant $tenant): void
    {
        tenancy()->initialize($tenant);

        $this->artisan('migrate', [
            '--path' => 'database/migrations/tenant',
            '--realpath' => true,
            '--force' => true,
        ]);

        tenancy()->end();
    }

    /**
     * Setup users for each tenant
     */
    protected function setupTenantUsers(): void
    {
        // Setup users for tenant 1
        tenancy()->initialize($this->tenant1);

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

        // Setup users for tenant 2
        tenancy()->initialize($this->tenant2);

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
        // Check data exists in the specified tenant
        $this->initializeTenancy($tenant);
        $this->assertDatabaseHas($table, $conditions);
        $this->endTenancy();

        // Check data doesn't exist in other tenants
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
        // Clean up tenant databases
        if (isset($this->tenant1)) {
            $this->tenant1->delete();
        }

        if (isset($this->tenant2)) {
            $this->tenant2->delete();
        }

        parent::tearDown();
    }
}

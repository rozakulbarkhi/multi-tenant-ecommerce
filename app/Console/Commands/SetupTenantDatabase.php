<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Database\Seeders\TenantUserSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SetupTenantDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:setup {tenant_id? : The tenant ID to setup}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup tenant database with migrations and seeders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenantId = $this->argument('tenant_id');

        if ($tenantId) {
            $tenant = Tenant::find($tenantId);
            if (!$tenant) {
                $this->error("Tenant with ID {$tenantId} not found.");
                return 1;
            }
            $this->setupTenant($tenant);
        } else {
            $tenants = Tenant::all();
            if ($tenants->isEmpty()) {
                $this->info('No tenants found.');
                return 0;
            }

            foreach ($tenants as $tenant) {
                $this->setupTenant($tenant);
            }
        }

        return 0;
    }

    /**
     * Setup a specific tenant
     */
    private function setupTenant(Tenant $tenant): void
    {
        $this->info("Setting up tenant database for {$tenant->id}...");
        
        try {
            // Create the MySQL database if it doesn't exist
            $databaseName = "tenant{$tenant->id}";
            
            try {
                // Connect to MySQL without specifying a database
                $connection = new \PDO(
                    "mysql:host=" . config('database.connections.mysql.host') . ";port=" . config('database.connections.mysql.port'),
                    config('database.connections.mysql.username'),
                    config('database.connections.mysql.password')
                );
                
                // Create the database if it doesn't exist
                $connection->exec("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                $this->info("Created/verified database: {$databaseName}");
                
            } catch (\PDOException $e) {
                $this->error("Failed to create database: " . $e->getMessage());
                return;
            }
            
            $this->info("Running migrations for tenant {$tenant->id}...");
            
            tenancy()->initialize($tenant);
            
            // Run migrations
            $this->call('migrate', [
                '--force' => true,
                '--path' => database_path('migrations/tenant'),
                '--realpath' => true,
            ]);
            
            // Run seeders
            $this->call('db:seed', [
                '--class' => TenantUserSeeder::class,
                '--force' => true,
            ]);
            
            $this->call('db:seed', [
                '--class' => \Database\Seeders\CategorySeeder::class,
                '--force' => true,
            ]);
            
            $this->info("✅ Successfully setup tenant {$tenant->id}");
            
        } catch (\Exception $e) {
            $this->error("❌ Failed to setup tenant {$tenant->id}: " . $e->getMessage());
        } finally {
            tenancy()->end();
        }
    }
}

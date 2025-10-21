<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CreateTenant extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:create {name : The name of the tenant} {domain : The domain for the tenant}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new tenant with the specified name and domain';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');
        $domain = $this->argument('domain');

        $existingDomain = DB::connection('central')
            ->table('domains')
            ->where('domain', $domain)
            ->exists();

        if ($existingDomain) {
            $this->error("Domain '{$domain}' already exists!");
            return 1;
        }

        try {
            $tenant = new Tenant();
            $tenant->setConnection('central');
            $tenant->id = Str::slug($name) . '-' . Str::random(4);
            $tenant->name = $name;
            $tenant->description = "Tenant created via command line";
            $tenant->email = 'admin@' . $domain;
            $tenant->is_active = true;
            $tenant->save();

            $tenant->domains()->create([
                'domain' => $domain,
            ]);

            $this->info("✅ Tenant '{$name}' created successfully!");
            $this->info("   - Tenant ID: {$tenant->id}");
            $this->info("   - Domain: {$domain}");
            $this->info("   - Email: {$tenant->email}");

            $this->line('');
            $this->info("Next steps:");
            $this->info("1. Run migrations and seed data: php artisan tenant:setup {$tenant->id}");
            $this->info("2. Add to /etc/hosts: 127.0.0.1 {$domain}");
            $this->info("3. Access your store: http://{$domain}:8000");

            $this->line('');
            $this->showTenantList();

            return 0;
        } catch (\Exception $e) {
            $this->error("❌ Failed to create tenant: " . $e->getMessage());
            return 1;
        }
    }

    /**
     * Display a list of all existing tenants
     */
    private function showTenantList()
    {
        $tenants = Tenant::with('domains')->get();

        if ($tenants->isEmpty()) {
            $this->info("📋 No tenants found.");
            return;
        }

        $this->info("📋 All Tenants:");
        $this->line("┌─────────────────────────────────────────────────────────────────────────────┐");
        $this->line("│ ID                    │ Name                  │ Domain                │ Status │");
        $this->line("├─────────────────────────────────────────────────────────────────────────────┤");

        foreach ($tenants as $tenant) {
            $domain = $tenant->domains->first()?->domain ?? 'No domain';
            $status = $tenant->is_active ? '✅ Active' : '❌ Inactive';
            $id = Str::limit($tenant->id, 20);
            $name = Str::limit($tenant->name, 20);
            $domainDisplay = Str::limit($domain, 20);

            $this->line(sprintf(
                "│ %-20s │ %-20s │ %-20s │ %-6s │",
                $id,
                $name,
                $domainDisplay,
                $status
            ));
        }

        $this->line("└─────────────────────────────────────────────────────────────────────────────┘");

        $this->line('');
        $this->info("🌐 Access Links:");
        foreach ($tenants as $tenant) {
            if ($tenant->domains->isNotEmpty() && $tenant->is_active) {
                $domain = $tenant->domains->first()->domain;
                $this->info("   • {$tenant->name}: http://{$domain}:8000");
            }
        }

        $this->line('');
        $this->comment("💡 Tip: Add domains to /etc/hosts with: 127.0.0.1 [domain]");
        $this->comment("💡 Use 'php artisan tenant:setup [tenant-id]' to set up tenant databases");
    }
}

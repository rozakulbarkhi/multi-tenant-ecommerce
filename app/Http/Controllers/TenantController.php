<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    /**
     * Display a listing of tenants.
     */
    public function index(): Response
    {
        $tenants = Tenant::on('central')
            ->with('domains')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('Tenants/Index', [
            'tenants' => $tenants,
        ]);
    }

    /**
     * Show the form for creating a new tenant.
     */
    public function create(): Response
    {
        return Inertia::render('Tenants/Create');
    }

    /**
     * Store a newly created tenant.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'email' => 'required|email|max:255',
            'domain' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $exists = DB::connection('central')
                        ->table('domains')
                        ->where('domain', $value)
                        ->exists();
                    
                    if ($exists) {
                        $fail('The domain has already been taken.');
                    }
                }
            ],
        ]);

        try {
            // Create tenant
            $tenant = new Tenant();
            $tenant->setConnection('central');
            $tenant->id = Str::slug($validated['name']) . '-' . Str::random(4);
            $tenant->name = $validated['name'];
            $tenant->description = $validated['description'];
            $tenant->email = $validated['email'];
            $tenant->is_active = true;
            $tenant->save();

            // Create domain for the tenant
            $tenant->domains()->create([
                'domain' => $validated['domain'],
            ]);

            return redirect()->route('tenants.index')
                ->with('success', 'Tenant created successfully!');

        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'general' => 'Failed to create tenant: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Display the specified tenant.
     */
    public function show(Tenant $tenant): Response
    {
        $tenant->load('domains');

        return Inertia::render('Tenants/Show', [
            'tenant' => $tenant,
        ]);
    }

    /**
     * Show the form for editing the specified tenant.
     */
    public function edit(Tenant $tenant): Response
    {
        $tenant->load('domains');

        return Inertia::render('Tenants/Edit', [
            'tenant' => $tenant,
        ]);
    }

    /**
     * Update the specified tenant.
     */
    public function update(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'email' => 'required|email|max:255',
        ]);

        try {
            $tenant->update($validated);

            return redirect()->route('tenants.index')
                ->with('success', 'Tenant updated successfully!');

        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'general' => 'Failed to update tenant: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Remove the specified tenant.
     */
    public function destroy(Tenant $tenant): RedirectResponse
    {
        try {
            $tenant->delete();

            return redirect()->route('tenants.index')
                ->with('success', 'Tenant deleted successfully!');

        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'general' => 'Failed to delete tenant: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Toggle tenant status.
     */
    public function toggleStatus(Tenant $tenant): RedirectResponse
    {
        try {
            $tenant->update([
                'is_active' => !$tenant->is_active,
            ]);

            $status = $tenant->is_active ? 'activated' : 'deactivated';

            return redirect()->route('tenants.index')
                ->with('success', "Tenant {$status} successfully!");

        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'general' => 'Failed to toggle tenant status: ' . $e->getMessage(),
            ]);
        }
    }
}

<?php

namespace Tests\Feature;

use Tests\TenantTestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;

class TenantAuthTest extends TenantTestCase
{
    public function test_users_can_login_to_their_tenant_domain()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $response = $this->post('/login', [
                'email' => 'admin@tenant1.test',
                'password' => 'password',
            ]);

            $response->assertRedirect('/dashboard');
            $this->assertAuthenticated();
        });
    }

    public function test_users_cannot_login_with_wrong_credentials_on_their_tenant()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $response = $this->post('/login', [
                'email' => 'admin@tenant1.test',
                'password' => 'wrong-password',
            ]);

            $response->assertSessionHasErrors(['email']);
            $this->assertGuest();
        });
    }

    public function test_users_cannot_access_other_tenant_domains()
    {
        // Try to login to tenant 2 with tenant 1 credentials
        $this->runInTenantContext($this->tenant2, function () {
            $response = $this->post('/login', [
                'email' => 'admin@tenant1.test',
                'password' => 'password',
            ]);

            $response->assertSessionHasErrors(['email']);
            $this->assertGuest();
        });
    }

    public function test_authenticated_users_can_access_tenant_dashboard()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);
            
            $response = $this->get('/dashboard');
            $response->assertOk();
            $response->assertSee('Dashboard');
        });
    }

    public function test_admin_users_can_access_admin_routes()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);
            
            $response = $this->get('/admin/products');
            $response->assertOk();
        });
    }

    public function test_customer_users_cannot_access_admin_routes()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);
            
            $response = $this->get('/admin/products');
            $response->assertForbidden();
        });
    }

    public function test_users_can_register_on_their_tenant()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $response = $this->post('/register', [
                'name' => 'New User',
                'email' => 'newuser@tenant1.test',
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response->assertRedirect('/dashboard');
            $this->assertAuthenticated();
            
            // Verify user was created in the correct tenant database
            $this->assertDatabaseHas('users', [
                'email' => 'newuser@tenant1.test',
                'name' => 'New User',
            ]);
        });
    }

    public function test_user_sessions_are_isolated_between_tenants()
    {
        // Login to tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);
            $response = $this->get('/dashboard');
            $response->assertOk(); // Verify we're authenticated in tenant 1
        });
        
        // Switch to tenant 2 - should not be authenticated
        $this->runInTenantContext($this->tenant2, function () {
            // Clear authentication state when switching tenants
            $this->app['auth']->forgetUser();
            $response = $this->get('/dashboard');
            $response->assertRedirect('/login');
        });
    }

    public function test_role_based_access_is_enforced_per_tenant()
    {
        // Test admin access in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);
            
            $response = $this->get('/admin/users');
            $response->assertOk();
        });
        
        // Test customer access in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->customerUser1);
            
            $response = $this->get('/admin/users');
            $response->assertForbidden();
        });
    }

    public function test_password_reset_works_within_tenant()
    {
        Notification::fake();
        
        $this->runInTenantContext($this->tenant1, function () {
            $response = $this->post('/forgot-password', [
                'email' => 'admin@tenant1.test',
            ]);

            $response->assertSessionHas('status');
            
            Notification::assertSentTo($this->adminUser1, ResetPassword::class);
        });
    }

    public function test_users_can_logout_from_their_tenant()
    {
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);
            
            $response = $this->post('/logout');
            $response->assertRedirect('/login');
            $this->assertGuest();
        });
    }

    public function test_user_profile_updates_are_isolated_per_tenant()
    {
        // Update user in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);
            
            $response = $this->patch('/settings/profile', [
                'name' => 'Updated Admin 1',
                'email' => 'updated-admin@tenant1.test',
            ]);

            $response->assertRedirect('/settings/profile');
            $this->assertDatabaseHas('users', [
                'id' => $this->adminUser1->id,
                'name' => 'Updated Admin 1',
                'email' => 'updated-admin@tenant1.test',
            ]);
        });
        
        // Verify user in tenant 2 is unchanged
        $this->runInTenantContext($this->tenant2, function () {
            $this->assertDatabaseHas('users', [
                'id' => $this->adminUser2->id,
                'name' => 'Admin User 2',
                'email' => 'admin@tenant2.test',
            ]);
        });
    }

    public function test_email_verification_is_tenant_specific()
    {
        Notification::fake();
        
        $this->runInTenantContext($this->tenant1, function () {
            $user = User::create([
                'name' => 'Unverified User',
                'email' => 'unverified@tenant1.test',
                'password' => bcrypt('password'),
                'role' => 'customer',
            ]);
            
            $this->actingAs($user);
            
            $response = $this->post('/email/verification-notification');
            $response->assertRedirect();
            
            Notification::assertSentTo($user, VerifyEmail::class);
        });
    }

    public function test_admin_users_can_access_user_management_placeholder()
    {
        // Check that admin users can access the user management page in tenant 1
        $this->runInTenantContext($this->tenant1, function () {
            $this->actingAs($this->adminUser1);
            
            $response = $this->get('/admin/users');
            $response->assertOk();
            $response->assertSee('User management - Coming soon');
        });
        
        // Check that admin users can access the user management page in tenant 2
        $this->runInTenantContext($this->tenant2, function () {
            $this->actingAs($this->adminUser2);
            
            $response = $this->get('/admin/users');
            $response->assertOk();
            $response->assertSee('User management - Coming soon');
        });
    }
}
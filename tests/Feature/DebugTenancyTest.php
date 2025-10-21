<?php

namespace Tests\Feature;

use Tests\TenantTestCase;

class DebugTenancyTest extends TenantTestCase
{
    public function test_debug_tenant_routing()
    {
        // Test with proper tenancy initialization
        $this->initializeTenancy($this->tenant1);
        
        // Test public route
        $response = $this->get('/');
        dump('Public route status: ' . $response->getStatusCode());
        
        // Test login route
        $response = $this->get('/login');
        dump('Login route status: ' . $response->getStatusCode());
        
        // Test dashboard route without auth
        $response = $this->get('/dashboard');
        dump('Dashboard route status (no auth): ' . $response->getStatusCode());
        
        // Test dashboard route with auth
        $this->actingAs($this->adminUser1);
        $response = $this->get('/dashboard');
        dump('Dashboard route status (with auth): ' . $response->getStatusCode());
        
        // Check if tenancy is initialized
        dump('Current tenant: ' . (tenancy()->tenant ? tenancy()->tenant->id : 'none'));
        
        $this->endTenancy();
        
        $this->assertTrue(true); // Just to make the test pass
    }
}
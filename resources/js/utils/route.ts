import admin from '@/routes/admin';
import appearance from '@/routes/appearance';
import password from '@/routes/password';
import profile from '@/routes/profile';
import stancl from '@/routes/stancl';
import storage from '@/routes/storage';
import tenant from '@/routes/tenant';
import tenants from '@/routes/tenants';
import twoFactor from '@/routes/two-factor';
import verification from '@/routes/verification';

// Create a routes object that contains all route namespaces
const routes = {
    admin,
    tenant,
    tenants,
    password,
    profile,
    verification,
    'two-factor': twoFactor,
    appearance,
    storage,
    stancl,
};

/**
 * Global route function that mimics Laravel's route() helper
 * @param name - The route name (e.g., 'tenant.login.store', 'admin.products.index')
 * @param params - Route parameters
 * @param options - Query options
 * @returns The route URL
 */
export function route(name: string, params?: any, options?: any): string {
    const parts = name.split('.');

    if (parts.length < 2) {
        throw new Error(`Invalid route name: ${name}`);
    }

    const namespace = parts[0];
    const routePath = parts.slice(1);

    if (!(namespace in routes)) {
        throw new Error(`Unknown route namespace: ${namespace}`);
    }

    let current: any = routes[namespace as keyof typeof routes];

    // Navigate through the route path
    for (let i = 0; i < routePath.length - 1; i++) {
        const segment = routePath[i];
        if (current[segment]) {
            current = current[segment];
        } else {
            throw new Error(`Route not found: ${name}`);
        }
    }

    // Get the final route function
    const finalRoute = routePath[routePath.length - 1];

    if (current[finalRoute] && typeof current[finalRoute].url === 'function') {
        // If it's a route function with url method
        if (params !== undefined) {
            return current[finalRoute].url(params, options);
        } else {
            return current[finalRoute].url(options);
        }
    } else if (
        current[finalRoute] &&
        typeof current[finalRoute] === 'function'
    ) {
        // If it's a direct route function
        if (params !== undefined) {
            const routeResult = current[finalRoute](params, options);
            return routeResult.url || routeResult;
        } else {
            const routeResult = current[finalRoute](options);
            return routeResult.url || routeResult;
        }
    } else {
        throw new Error(`Route function not found: ${name}`);
    }
}

// Make it available globally
if (typeof window !== 'undefined') {
    (window as any).route = route
}

export default route;

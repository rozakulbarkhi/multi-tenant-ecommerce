<template>
    <div class="min-h-screen bg-gray-50">
        <header class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600"
                            >
                                <svg
                                    class="h-5 w-5 text-white"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H7m2 0v-5a2 2 0 012-2h2a2 2 0 012 2v5m-6 0V9a2 2 0 012-2h2a2 2 0 012 2v9"
                                    />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h1 class="text-2xl font-bold text-gray-900">
                                {{ tenant?.name || 'Store' }}
                            </h1>
                            <p v-if="pageTitle" class="text-sm text-gray-500">
                                {{ pageTitle }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <Link
                            :href="route('tenant.dashboard')"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                            :class="{ 'text-indigo-600 font-semibold': $page.component === 'Tenant/Dashboard' }"
                        >
                            Dashboard
                        </Link>
                        <Link
                            :href="route('tenant.orders.index')"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                            :class="{ 'text-indigo-600 font-semibold': $page.component.startsWith('Tenant/Order') }"
                        >
                            Orders
                        </Link>
                        <Link
                            :href="route('tenant.public.shop.index')"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                        >
                            Shop
                        </Link>

                        <span class="text-sm text-gray-700"
                            >Welcome, {{ user?.name || 'User' }}</span
                        >
                        <button
                            @click="logout"
                            class="rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-800 transition-colors hover:bg-gray-200"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
            <div class="px-4 py-6 sm:px-0">
                <slot />
            </div>
        </main>

        <NotificationContainer />
    </div>
</template>

<script setup lang="ts">
import NotificationContainer from '@/components/NotificationContainer.vue';
import { useNotifications } from '@/composables/useNotifications';
import { logout as logoutRoute } from '@/routes/tenant';
import { Link, router } from '@inertiajs/vue3';

interface Props {
    tenant: {
        id: string;
        name: string;
        description?: string;
    };
    user: {
        id: number;
        name: string;
        email: string;
        role: 'admin' | 'customer';
    };
    pageTitle?: string;
}

defineProps<Props>();

const { success } = useNotifications();

const logout = () => {
    success('Logout Successful', 'You have been logged out successfully.');

    setTimeout(() => {
        router.visit(logoutRoute(), {
            method: 'post',
        });
    }, 1000);
};
</script>
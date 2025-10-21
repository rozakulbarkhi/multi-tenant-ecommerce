<template>
    <DashboardLayout
        :tenant="tenant"
        :user="user"
        :page-title="
            user.role === 'admin'
                ? 'Administrator Dashboard'
                : 'Customer Dashboard'
        "
    >
        <div v-if="user.role === 'admin'" class="px-4 py-6 sm:px-0">
            <div class="mb-8">
                <h2 class="mb-4 text-lg font-medium text-gray-900">
                    Store Overview
                </h2>
                <div
                    class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg
                                        class="h-6 w-6 text-gray-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"
                                        />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="truncate text-sm font-medium text-gray-500"
                                        >
                                            Total Users
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ stats?.totalUsers || 0 }}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg
                                        class="h-6 w-6 text-gray-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                        />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="truncate text-sm font-medium text-gray-500"
                                        >
                                            Total Products
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ stats?.totalProducts || 0 }}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg
                                        class="h-6 w-6 text-gray-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                        />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="truncate text-sm font-medium text-gray-500"
                                        >
                                            Total Orders
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            {{ stats?.totalOrders || 0 }}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-lg bg-white shadow">
                        <div class="p-5">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg
                                        class="h-6 w-6 text-gray-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"
                                        />
                                    </svg>
                                </div>
                                <div class="ml-5 w-0 flex-1">
                                    <dl>
                                        <dt
                                            class="truncate text-sm font-medium text-gray-500"
                                        >
                                            Revenue
                                        </dt>
                                        <dd
                                            class="text-lg font-medium text-gray-900"
                                        >
                                            ${{ stats?.totalRevenue || '0.00' }}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h2 class="mb-4 text-lg font-medium text-gray-900">
                    Quick Actions
                </h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <button
                        @click="showComingSoonAlert"
                        class="group relative w-full rounded-lg bg-white p-6 text-left shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                    >
                        <div>
                            <span
                                class="inline-flex rounded-lg bg-indigo-50 p-3 text-indigo-600 ring-4 ring-white"
                            >
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"
                                    />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-8">
                            <h3 class="text-lg font-medium text-gray-800">
                                Manage Users
                            </h3>
                            <p class="mt-2 text-sm text-gray-500">
                                Add, edit, and manage user accounts
                            </p>
                        </div>
                    </button>

                    <Link
                        :href="route('admin.products.index')"
                        class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                    >
                        <div>
                            <span
                                class="inline-flex rounded-lg bg-green-50 p-3 text-green-600 ring-4 ring-white"
                            >
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                    />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-8">
                            <h3 class="text-lg font-medium text-gray-800">
                                <span
                                    class="absolute inset-0"
                                    aria-hidden="true"
                                ></span>
                                Manage Products
                            </h3>
                            <p class="mt-2 text-sm text-gray-500">
                                Add, edit, and manage your product catalog
                            </p>
                        </div>
                    </Link>

                    <Link
                        :href="route('admin.orders.index')"
                        class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                    >
                        <div>
                            <span
                                class="inline-flex rounded-lg bg-yellow-50 p-3 text-yellow-600 ring-4 ring-white"
                            >
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                    />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-8">
                            <h3 class="text-lg font-medium text-gray-800">
                                <span
                                    class="absolute inset-0"
                                    aria-hidden="true"
                                ></span>
                                Manage Orders
                            </h3>
                            <p class="mt-2 text-sm text-gray-500">
                                View and manage customer orders
                            </p>
                        </div>
                    </Link>
                </div>
            </div>
        </div>

        <div v-else class="px-4 py-6 sm:px-0">
            <div class="mb-8">
                <h2 class="mb-4 text-lg font-medium text-gray-900">
                    Welcome to {{ tenant.name }}
                </h2>
                <div
                    class="grid max-w-md grid-cols-1 gap-6 sm:grid-cols-1 lg:grid-cols-1"
                >
                    <Link
                        :href="route('tenant.orders.index')"
                        class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                    >
                        <div>
                            <span
                                class="inline-flex rounded-lg bg-blue-50 p-3 text-blue-600 ring-4 ring-white"
                            >
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                                    />
                                </svg>
                            </span>
                        </div>
                        <div class="mt-8">
                            <h3 class="text-lg font-medium text-slate-700">
                                <span
                                    class="absolute inset-0"
                                    aria-hidden="true"
                                ></span>
                                My Orders
                            </h3>
                            <p class="mt-2 text-sm text-gray-500">
                                View your order history and track purchases
                            </p>
                        </div>
                    </Link>
                </div>
            </div>

            <div v-if="recentOrders && recentOrders.length > 0" class="mb-8">
                <h2 class="mb-4 text-lg font-medium text-gray-900">
                    Recent Orders
                </h2>
                <div class="overflow-hidden bg-white shadow sm:rounded-md">
                    <ul class="divide-y divide-gray-200">
                        <li
                            v-for="(order, index) in recentOrders"
                            :key="order.id || `recent-order-${index}`"
                            class="px-6 py-4"
                        >
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-300"
                                        >
                                            <svg
                                                class="h-5 w-5 text-gray-600"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                                />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div
                                            class="text-sm font-medium text-gray-900"
                                        >
                                            Order #{{
                                                order.order_number ||
                                                order.id ||
                                                'N/A'
                                            }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{
                                                order.created_at
                                                    ? new Date(
                                                          order.created_at,
                                                      ).toLocaleDateString()
                                                    : 'N/A'
                                            }}
                                        </div>
                                        <div class="mt-1">
                                            <span
                                                :class="getStatusBadgeClass(order.status)"
                                                class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium"
                                            >
                                                {{ getStatusLabel(order.status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="text-sm text-gray-900">
                                        ${{ order.total || '0.00' }}
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <NotificationContainer />
    </DashboardLayout>
</template>

<script setup lang="ts">
import NotificationContainer from '@/components/NotificationContainer.vue';
import { useNotifications } from '@/composables/useNotifications';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { Link } from '@inertiajs/vue3';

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
    stats?: {
        totalUsers: number;
        totalProducts: number;
        totalOrders: number;
        totalRevenue: string;
    };
    recentOrders?: Array<{
        id: number | null;
        order_number?: string | null;
        total: string | null;
        created_at: string | null;
        status?: string | null;
    }>;
    featuredProducts?: Array<{
        id: number;
        name: string;
        description: string;
        price: string;
        image?: string;
    }>;
}

defineProps<Props>();

const { info } = useNotifications();

const showComingSoonAlert = () => {
    info('Coming Soon', 'This feature is not available yet.');
};

const getStatusLabel = (status: string | null | undefined) => {
    if (!status) return 'Unknown';
    
    const statusLabels: Record<string, string> = {
        pending: 'Pending',
        processing: 'Processing',
        completed: 'Completed',
        cancelled: 'Cancelled'
    };
    
    return statusLabels[status] || 'Unknown';
};

const getStatusBadgeClass = (status: string | null | undefined) => {
    if (!status) return 'bg-gray-100 text-gray-800';
    
    const statusClasses: Record<string, string> = {
        pending: 'bg-yellow-100 text-yellow-800',
        processing: 'bg-blue-100 text-blue-800',
        completed: 'bg-green-100 text-green-800',
        cancelled: 'bg-red-100 text-red-800'
    };
    
    return statusClasses[status] || 'bg-gray-100 text-gray-800';
};
</script>

<template>
    <DashboardLayout :tenant="tenant" :user="user" page-title="Manage Orders">
        <div class="px-4 py-6 sm:px-0">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold text-gray-900">
                    Order Management
                </h1>
                <p class="mt-2 text-sm text-gray-700">
                    View and manage all customer orders
                </p>
            </div>

            <!-- Orders Table -->
            <div class="overflow-hidden bg-white shadow sm:rounded-md">
                <div v-if="orders.data.length === 0" class="p-6 text-center">
                    <svg
                        class="mx-auto h-12 w-12 text-gray-400"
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
                    <h3 class="mt-2 text-sm font-medium text-gray-900">
                        No orders found
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{
                            localFilters.search
                                ? 'Try adjusting your search criteria.'
                                : 'No orders have been placed yet.'
                        }}
                    </p>
                </div>

                <ul v-else class="divide-y divide-gray-200">
                    <li
                        v-for="order in orders.data"
                        :key="order.id"
                        class="px-6 py-4"
                    >
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <div class="flex-shrink-0">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100"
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
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center space-x-3">
                                        <p
                                            class="text-sm font-medium text-gray-900"
                                        >
                                            Order #{{ order.order_number }}
                                        </p>
                                        <span
                                            :class="[
                                                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                                order.status === 'completed'
                                                    ? 'bg-green-100 text-green-800'
                                                    : order.status ===
                                                        'cancelled'
                                                      ? 'bg-red-100 text-red-800'
                                                      : order.status ===
                                                          'processing'
                                                        ? 'bg-yellow-100 text-yellow-800'
                                                        : 'bg-gray-100 text-gray-800',
                                            ]"
                                        >
                                            {{ order.status || 'pending' }}
                                        </span>
                                    </div>
                                    <div
                                        class="mt-1 flex items-center space-x-2 text-sm text-gray-500"
                                    >
                                        <span>{{
                                            order.user?.name ||
                                            'Unknown Customer'
                                        }}</span>
                                        <span>•</span>
                                        <span>{{
                                            order.user?.email || 'No email'
                                        }}</span>
                                        <span>•</span>
                                        <span>{{
                                            formatDate(order.created_at)
                                        }}</span>
                                    </div>
                                    <div class="mt-1 text-sm text-gray-500">
                                        {{ order.order_items?.length || 0 }}
                                        item(s)
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="text-right">
                                    <p
                                        class="text-sm font-medium text-gray-900"
                                    >
                                        ${{ order.total }}
                                    </p>
                                </div>
                                <Link
                                    :href="route('admin.orders.show', order.id)"
                                    class="inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600"
                                >
                                    View Details
                                </Link>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Pagination -->
            <div
                v-if="orders.last_page > 1"
                class="mt-6 flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6"
            >
                <div class="flex flex-1 justify-between sm:hidden">
                    <Link
                        v-if="orders.prev_page_url"
                        :href="orders.prev_page_url"
                        class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Previous
                    </Link>
                    <Link
                        v-if="orders.next_page_url"
                        :href="orders.next_page_url"
                        class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Next
                    </Link>
                </div>
                <div
                    class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
                >
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing
                            <span class="font-medium">{{ orders.from }}</span>
                            to
                            <span class="font-medium">{{ orders.to }}</span>
                            of
                            <span class="font-medium">{{ orders.total }}</span>
                            results
                        </p>
                    </div>
                    <div>
                        <nav
                            class="isolate inline-flex -space-x-px rounded-md shadow-sm"
                            aria-label="Pagination"
                        >
                            <Link
                                v-if="orders.prev_page_url"
                                :href="orders.prev_page_url"
                                class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                            >
                                <span class="sr-only">Previous</span>
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    aria-hidden="true"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </Link>
                            <Link
                                v-if="orders.next_page_url"
                                :href="orders.next_page_url"
                                class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                            >
                                <span class="sr-only">Next</span>
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    aria-hidden="true"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </Link>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>

<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { Link } from '@inertiajs/vue3';
import { reactive } from 'vue';

interface User {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'customer';
}

interface Tenant {
    id: string;
    name: string;
    domain: string;
}

interface OrderItem {
    id: number;
    product_name: string;
    quantity: number;
    price: string;
}

interface Order {
    id: number;
    order_number: string;
    total: string;
    status: string;
    created_at: string;
    user?: User;
    order_items?: OrderItem[];
}

interface PaginatedOrders {
    data: Order[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    prev_page_url: string | null;
    next_page_url: string | null;
}

interface Props {
    tenant: Tenant;
    user: User;
    orders: PaginatedOrders;
    filters: {
        search?: string;
    };
}

const props = defineProps<Props>();

const localFilters = reactive({
    search: props.filters.search || '',
});

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

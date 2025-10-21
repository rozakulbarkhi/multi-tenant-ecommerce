<template>
    <DashboardLayout :tenant="tenant" :user="user" page-title="My Orders">
        <div class="rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900">My Orders</h2>
                </div>

                <div class="mb-6">
                    <div>
                        <label
                            for="search"
                            class="mb-1 block text-sm font-medium text-gray-700"
                            >Search</label
                        >
                        <input
                            id="search"
                            v-model="localFilters.search"
                            @input="applyFilters"
                            type="text"
                            placeholder="Search orders..."
                            class="rounded-md border border-gray-300 px-3 py-2 text-sm text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                        />
                    </div>
                </div>

                <div
                    v-if="orders && orders.data && orders.data.length > 0"
                    class="space-y-6"
                >
                    <div
                        v-for="(order, index) in orders.data"
                        :key="order.id || `order-${index}`"
                        class="rounded-lg border border-gray-200 p-6"
                    >
                        <div class="mb-4 flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    Order #{{ order.id || 'N/A' }}
                                </h3>
                                <p class="text-sm text-gray-600">
                                    Placed on
                                    {{
                                        order.created_at
                                            ? formatDate(order.created_at)
                                            : 'N/A'
                                    }}
                                </p>
                                <div class="mt-2">
                                    <span
                                        :class="getStatusBadgeClass(order.status)"
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{ getStatusLabel(order.status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-gray-900">
                                    ${{ order.total || '0.00' }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div
                                v-for="item in order.order_items || []"
                                :key="item.id"
                                class="flex items-center space-x-4 rounded-md bg-gray-50 p-3"
                            >
                                <img
                                    :src="
                                        (item.product && item.product.image) ||
                                        '/placeholder-product.jpg'
                                    "
                                    :alt="
                                        (item.product && item.product.name) ||
                                        'Product'
                                    "
                                    class="h-16 w-16 rounded-md object-cover"
                                />
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900">
                                        {{
                                            (item.product &&
                                                item.product.name) ||
                                            'Unknown Product'
                                        }}
                                    </h4>
                                    <p class="text-sm text-gray-600">
                                        Quantity: {{ item.quantity || 0 }} × ${{
                                            item.price || '0.00'
                                        }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">
                                        ${{
                                            (
                                                (item.quantity || 0) *
                                                parseFloat(item.price || '0')
                                            ).toFixed(2)
                                        }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <Link
                                v-if="order.id"
                                :href="route('tenant.orders.show', order.id)"
                                class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                            >
                                View Details
                            </Link>
                            <span v-else class="text-sm text-gray-400">
                                Details unavailable
                            </span>
                        </div>
                    </div>
                </div>

                <div v-else class="py-12 text-center">
                    <div class="mb-4 text-gray-400">
                        <svg
                            class="mx-auto h-12 w-12"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-2 text-lg font-medium text-gray-900">
                        No orders found
                    </h3>
                    <p class="text-gray-600">
                        You haven't placed any orders yet. Your order history
                        will appear here once you make a purchase.
                    </p>
                </div>

                <div v-if="orders && orders.links" class="mt-6">
                    <nav class="flex justify-center">
                        <div class="flex space-x-1">
                            <template
                                v-for="link in orders.links"
                                :key="link.label"
                            >
                                <Link
                                    v-if="link.url"
                                    :href="link.url"
                                    :class="[
                                        'rounded-md px-3 py-2 text-sm',
                                        link.active
                                            ? 'bg-indigo-600 text-white'
                                            : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
                                    ]"
                                >
                                    {{ link.label }}
                                </Link>
                                <span
                                    v-else
                                    :class="[
                                        'cursor-not-allowed rounded-md border border-gray-300 bg-gray-100 px-3 py-2 text-sm text-gray-400',
                                    ]"
                                >
                                    {{ link.label }}
                                </span>
                            </template>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>

<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Order {
    id: number | null;
    total: string | null;
    created_at: string | null;
    status?: string | null;
    order_items: Array<{
        id: number;
        quantity: number | null;
        price: string | null;
        product: {
            name: string | null;
            price: string | null;
            image?: string | null;
        } | null;
    }> | null;
}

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
    orders?: {
        data: Order[];
        links: Array<{
            label: string;
            url: string | null;
            active: boolean;
        }>;
    };
    filters?: {
        search?: string;
    };
}

const props = defineProps<Props>();

const localFilters = ref({
    search: props.filters?.search || '',
});

const applyFilters = () => {
    router.get(route('tenant.orders.index'), localFilters.value, {
        preserveState: true,
        replace: true,
    });
};

const formatDate = (dateString: string | null | undefined) => {
    if (!dateString) {
        return 'N/A';
    }

    try {
        const date = new Date(dateString);
        if (isNaN(date.getTime())) {
            return 'Invalid Date';
        }
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
        });
    } catch {
        return 'Invalid Date';
    }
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

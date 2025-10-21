<template>
    <DashboardLayout :tenant="tenant" :user="user" page-title="Order Details">
        <div class="rounded-lg bg-white shadow">
            <div class="px-4 py-5 sm:p-6">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            Order Details
                        </h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Order #{{
                                order?.order_number || order?.id || 'N/A'
                            }}
                        </p>
                    </div>
                    <Link
                        :href="route('tenant.orders.index')"
                        class="inline-flex items-center rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-800 transition-colors hover:bg-gray-200"
                    >
                        ← Back to Orders
                    </Link>
                </div>

                <div v-if="order" class="space-y-6">
                    <!-- Order Status and Info -->
                    <div
                        class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4"
                    >
                        <div class="rounded-lg bg-gray-50 p-4">
                            <dt class="text-sm font-medium text-gray-500">
                                Status
                            </dt>
                            <dd
                                class="mt-1 text-lg font-semibold text-gray-900"
                            >
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="{
                                        'bg-yellow-100 text-yellow-800':
                                            order.status === 'pending',
                                        'bg-blue-100 text-blue-800':
                                            order.status === 'processing',
                                        'bg-green-100 text-green-800':
                                            order.status === 'completed',
                                        'bg-red-100 text-red-800':
                                            order.status === 'cancelled',
                                        'bg-gray-100 text-gray-800':
                                            !order.status,
                                    }"
                                >
                                    {{ order.status || 'Pending' }}
                                </span>
                            </dd>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4">
                            <dt class="text-sm font-medium text-gray-500">
                                Order Date
                            </dt>
                            <dd
                                class="mt-1 text-lg font-semibold text-gray-900"
                            >
                                {{ formatDate(order.created_at) }}
                            </dd>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4">
                            <dt class="text-sm font-medium text-gray-500">
                                Total Amount
                            </dt>
                            <dd
                                class="mt-1 text-lg font-semibold text-gray-900"
                            >
                                ${{ order.total || '0.00' }}
                            </dd>
                        </div>
                        <div class="rounded-lg bg-gray-50 p-4">
                            <dt class="text-sm font-medium text-gray-500">
                                Items
                            </dt>
                            <dd
                                class="mt-1 text-lg font-semibold text-gray-900"
                            >
                                {{ order.order_items?.length || 0 }} item(s)
                            </dd>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div>
                        <h3 class="mb-4 text-lg font-medium text-gray-900">
                            Order Items
                        </h3>
                        <div
                            class="ring-opacity-5 overflow-hidden shadow ring-1 ring-black md:rounded-lg"
                        >
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium tracking-wide text-gray-500 uppercase"
                                        >
                                            Product
                                        </th>
                                        <th
                                            scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium tracking-wide text-gray-500 uppercase"
                                        >
                                            Quantity
                                        </th>
                                        <th
                                            scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium tracking-wide text-gray-500 uppercase"
                                        >
                                            Price
                                        </th>
                                        <th
                                            scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium tracking-wide text-gray-500 uppercase"
                                        >
                                            Total
                                        </th>
                                    </tr>
                                </thead>
                                <tbody
                                    class="divide-y divide-gray-200 bg-white"
                                >
                                    <tr
                                        v-for="item in order.order_items"
                                        :key="item.id"
                                        class="hover:bg-gray-50"
                                    >
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div
                                                    class="h-10 w-10 flex-shrink-0"
                                                >
                                                    <img
                                                        v-if="
                                                            item.product?.image
                                                        "
                                                        class="h-10 w-10 rounded-lg object-cover"
                                                        :src="
                                                            item.product.image
                                                        "
                                                        :alt="
                                                            item.product
                                                                ?.name ||
                                                            'Product'
                                                        "
                                                    />
                                                    <div
                                                        v-else
                                                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-200"
                                                    >
                                                        <svg
                                                            class="h-6 w-6 text-gray-400"
                                                            fill="none"
                                                            viewBox="0 0 24 24"
                                                            stroke="currentColor"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                            />
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div
                                                        class="text-sm font-medium text-gray-900"
                                                    >
                                                        {{
                                                            item.product
                                                                ?.name ||
                                                            'Unknown Product'
                                                        }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm whitespace-nowrap text-gray-900"
                                        >
                                            {{ item.quantity || 0 }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm whitespace-nowrap text-gray-900"
                                        >
                                            ${{ item.price || '0.00' }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900"
                                        >
                                            ${{ calculateItemTotal(item) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
                        Order not found
                    </h3>
                    <p class="text-gray-600">
                        The order you're looking for doesn't exist or you don't
                        have permission to view it.
                    </p>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>

<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { Link } from '@inertiajs/vue3';

interface OrderItem {
    id: number;
    quantity: number | null;
    price: string | null;
    product: {
        id: number;
        name: string | null;
        image?: string | null;
    } | null;
}

interface Order {
    id: number | null;
    order_number?: string | null;
    total: string | null;
    status?: string | null;
    created_at: string | null;
    order_items?: OrderItem[] | null;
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
    order?: Order | null;
}

defineProps<Props>();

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
            hour: '2-digit',
            minute: '2-digit',
        });
    } catch {
        return 'Invalid Date';
    }
};

const calculateItemTotal = (item: OrderItem) => {
    const quantity = item.quantity || 0;
    const price = parseFloat(item.price || '0');
    return (quantity * price).toFixed(2);
};
</script>

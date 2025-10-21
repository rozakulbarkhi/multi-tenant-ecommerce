<template>
    <DashboardLayout :tenant="tenant" :user="user" page-title="Order Details">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl">
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">
                                Order Details
                            </h1>
                            <p class="mt-1 text-sm text-gray-500">
                                Order #{{ order.order_number }}
                            </p>
                        </div>
                        <div class="flex items-center space-x-3">
                            <span
                                :class="[
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                    {
                                        'bg-yellow-100 text-yellow-800':
                                            order.status === 'pending',
                                        'bg-blue-100 text-blue-800':
                                            order.status === 'processing',
                                        'bg-green-100 text-green-800':
                                            order.status === 'completed',
                                        'bg-red-100 text-red-800':
                                            order.status === 'cancelled',
                                    },
                                ]"
                            >
                                {{
                                    order.status.charAt(0).toUpperCase() +
                                    order.status.slice(1)
                                }}
                            </span>
                            <Link
                                :href="route('admin.orders.index')"
                                class="inline-flex items-center rounded-md bg-gray-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-gray-500"
                            >
                                Back to Orders
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3
                            class="text-base leading-6 font-semibold text-gray-900"
                        >
                            Order Information
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Details about this order.
                        </p>
                    </div>
                    <div class="border-t border-gray-200">
                        <dl>
                            <div
                                class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6"
                            >
                                <dt class="text-sm font-medium text-gray-500">
                                    Order Number
                                </dt>
                                <dd
                                    class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0"
                                >
                                    {{ order.order_number }}
                                </dd>
                            </div>
                            <div
                                class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6"
                            >
                                <dt class="text-sm font-medium text-gray-500">
                                    Customer
                                </dt>
                                <dd
                                    class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0"
                                >
                                    {{ order.user.name }} ({{
                                        order.user.email
                                    }})
                                </dd>
                            </div>
                            <div
                                class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6"
                            >
                                <dt class="text-sm font-medium text-gray-500">
                                    Status
                                </dt>
                                <dd
                                    class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0"
                                >
                                    <span
                                        :class="[
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                            {
                                                'bg-yellow-100 text-yellow-800':
                                                    order.status === 'pending',
                                                'bg-blue-100 text-blue-800':
                                                    order.status ===
                                                    'processing',
                                                'bg-green-100 text-green-800':
                                                    order.status ===
                                                    'completed',
                                                'bg-red-100 text-red-800':
                                                    order.status ===
                                                    'cancelled',
                                            },
                                        ]"
                                    >
                                        {{
                                            order.status
                                                .charAt(0)
                                                .toUpperCase() +
                                            order.status.slice(1)
                                        }}
                                    </span>
                                </dd>
                            </div>
                            <div
                                class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6"
                            >
                                <dt class="text-sm font-medium text-gray-500">
                                    Order Date
                                </dt>
                                <dd
                                    class="mt-1 text-sm text-gray-900 sm:col-span-2 sm:mt-0"
                                >
                                    {{ formatDate(order.created_at) }}
                                </dd>
                            </div>
                            <div
                                class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6"
                            >
                                <dt class="text-sm font-medium text-gray-500">
                                    Total Amount
                                </dt>
                                <dd
                                    class="mt-1 text-sm font-semibold text-gray-900 sm:col-span-2 sm:mt-0"
                                >
                                    ${{ parseFloat(order.total).toFixed(2) }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="mt-8 overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3
                            class="text-base leading-6 font-semibold text-gray-900"
                        >
                            Order Items
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Products included in this order.
                        </p>
                    </div>
                    <div class="border-t border-gray-200">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                        >
                                            Product
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                        >
                                            Quantity
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                        >
                                            Price
                                        </th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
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
                                    >
                                        <td
                                            class="px-6 py-4 text-sm whitespace-nowrap text-gray-900"
                                        >
                                            {{ item.product.name }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm whitespace-nowrap text-gray-500"
                                        >
                                            {{ item.quantity }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm whitespace-nowrap text-gray-500"
                                        >
                                            ${{
                                                parseFloat(item.price).toFixed(
                                                    2,
                                                )
                                            }}
                                        </td>
                                        <td
                                            class="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900"
                                        >
                                            ${{
                                                (
                                                    parseFloat(item.price) *
                                                    item.quantity
                                                ).toFixed(2)
                                            }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Status Management -->
                <div class="mt-8 overflow-hidden bg-white shadow sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3
                            class="text-base leading-6 font-semibold text-gray-900"
                        >
                            Order Management
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Update the order status.
                        </p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                        <!-- Status Update Form -->
                        <div class="max-w-md">
                            <div class="space-y-4">
                                <div>
                                    <label
                                        for="status"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                        >Order Status</label
                                    >
                                    <div class="flex items-center space-x-3">
                                        <select
                                            id="status"
                                            v-model="form.status"
                                            @change="updateStatus"
                                            :disabled="form.processing"
                                            class="block w-full flex-1 rounded-lg border-gray-300 px-3 py-2.5 text-sm text-slate-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-50"
                                            :class="{
                                                'border-red-300':
                                                    form.errors.status,
                                            }"
                                        >
                                            <option value="pending">
                                                📋 Pending
                                            </option>
                                            <option value="processing">
                                                ⚡ Processing
                                            </option>
                                            <option value="completed">
                                                ✅ Completed
                                            </option>
                                            <option value="cancelled">
                                                ❌ Cancelled
                                            </option>
                                        </select>
                                        <div
                                            v-if="form.processing"
                                            class="flex items-center text-sm text-gray-500"
                                        >
                                            <svg
                                                class="mr-2 -ml-1 h-4 w-4 animate-spin text-indigo-600"
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                            >
                                                <circle
                                                    class="opacity-25"
                                                    cx="12"
                                                    cy="12"
                                                    r="10"
                                                    stroke="currentColor"
                                                    stroke-width="4"
                                                ></circle>
                                                <path
                                                    class="opacity-75"
                                                    fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                                ></path>
                                            </svg>
                                            Updating...
                                        </div>
                                    </div>
                                    <p
                                        v-if="form.errors.status"
                                        class="mt-2 text-sm text-red-600"
                                    >
                                        {{ form.errors.status }}
                                    </p>
                                    <p
                                        v-if="
                                            !form.processing &&
                                            form.recentlySuccessful
                                        "
                                        class="mt-2 text-sm text-green-600"
                                    >
                                        Status updated successfully!
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>

<script setup lang="ts">
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

interface Product {
    id: number;
    name: string;
    price: string;
}

interface OrderItem {
    id: number;
    quantity: number;
    price: string;
    product: Product;
}

interface User {
    id: number;
    name: string;
    email: string;
    role: 'admin' | 'customer';
}

interface Tenant {
    id: string;
    name: string;
}

interface Order {
    id: number;
    order_number: string;
    status: string;
    total: string;
    created_at: string;
    user: User;
    order_items: OrderItem[];
}

const props = defineProps<{
    order: Order;
    tenant: Tenant;
    user: User;
}>();

const form = useForm({
    status: props.order.status,
});

const updateStatus = () => {
    form.patch(route('admin.orders.updateStatus', props.order.id), {
        preserveScroll: true,
    });
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

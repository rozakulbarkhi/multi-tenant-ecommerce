<template>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white shadow">
                <div class="px-4 py-5 sm:p-6">
                    <div class="mb-6 flex items-center justify-between">
                        <h1 class="text-2xl font-bold text-gray-900">
                            My Orders
                        </h1>
                        <Link
                            :href="route('tenant.shop.index')"
                            class="rounded-md bg-indigo-600 px-4 py-2 text-white transition-colors hover:bg-indigo-700"
                        >
                            Continue Shopping
                        </Link>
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
                                class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                            />
                        </div>
                    </div>

                    <div
                        v-if="orders && orders.data && orders.data.length > 0"
                        class="space-y-6"
                    >
                        <div
                            v-for="order in orders.data"
                            :key="order.id"
                            class="rounded-lg border border-gray-200 p-6"
                        >
                            <div class="mb-4 flex items-start justify-between">
                                <div>
                                    <h3
                                        class="text-lg font-semibold text-gray-900"
                                    >
                                        Order #{{ order.id }}
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        Placed on
                                        {{ formatDate(order.created_at) }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">
                                        ${{ order.total }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div
                                    v-for="item in order.order_items"
                                    :key="item.id"
                                    class="flex items-center space-x-4 rounded-md bg-gray-50 p-3"
                                >
                                    <img
                                        :src="
                                            item.product.image ||
                                            '/placeholder-product.jpg'
                                        "
                                        :alt="item.product.name"
                                        class="h-16 w-16 rounded-md object-cover"
                                    />
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">
                                            {{ item.product.name }}
                                        </h4>
                                        <p class="text-sm text-gray-600">
                                            Quantity: {{ item.quantity }} × ${{
                                                item.price
                                            }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">
                                            ${{
                                                (
                                                    item.quantity *
                                                    parseFloat(item.price)
                                                ).toFixed(2)
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 flex items-center justify-between">
                                <Link
                                    :href="
                                        route('tenant.orders.show', order.id)
                                    "
                                    class="text-sm font-medium text-indigo-600 hover:text-indigo-800"
                                >
                                    View Details
                                </Link>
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
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                                />
                            </svg>
                        </div>
                        <h3 class="mb-2 text-lg font-medium text-gray-900">
                            No orders found
                        </h3>
                        <p class="mb-4 text-gray-600">
                            You haven't placed any orders yet.
                        </p>
                        <Link
                            :href="route('tenant.shop.index')"
                            class="rounded-md bg-indigo-600 px-6 py-2 text-white transition-colors hover:bg-indigo-700"
                        >
                            Start Shopping
                        </Link>
                    </div>

                    <div v-if="orders && orders.links" class="mt-6">
                        <nav class="flex justify-center">
                            <div class="flex space-x-1">
                                <Link
                                    v-for="link in orders.links"
                                    :key="link.label"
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
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Order {
    id: number;
    total: string;
    created_at: string;
    order_items: Array<{
        id: number;
        quantity: number;
        price: string;
        product: {
            name: string;
            price: string;
            image?: string;
        };
    }>;
}

interface Props {
    orders?: {
        data: Order[];
        links: Array<{
            label: string;
            url: string;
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

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

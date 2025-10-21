<template>
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white shadow">
                <div class="px-4 py-5 sm:p-6">
                    <h1 class="mb-6 text-2xl font-bold text-gray-900">
                        Checkout
                    </h1>

                    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                        <div>
                            <h2
                                class="mb-4 text-lg font-semibold text-gray-900"
                            >
                                Order Summary
                            </h2>

                            <div class="space-y-4">
                                <div
                                    v-for="item in cartItems"
                                    :key="item.id"
                                    class="flex items-center space-x-4 rounded-md border border-gray-200 p-4"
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
                                        <h3 class="font-medium text-gray-900">
                                            {{ item.product.name }}
                                        </h3>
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
                                                    item.quantity * item.price
                                                ).toFixed(2)
                                            }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 border-t border-gray-200 pt-4">
                                <div class="flex items-center justify-between">
                                    <span
                                        class="text-lg font-semibold text-gray-900"
                                        >Total:</span
                                    >
                                    <span
                                        class="text-xl font-bold text-gray-900"
                                        >${{ total }}</span
                                    >
                                </div>
                            </div>
                        </div>

                        <div>
                            <h2
                                class="mb-4 text-lg font-semibold text-gray-900"
                            >
                                Order Confirmation
                            </h2>

                            <div class="space-y-4">
                                <div class="rounded-md bg-gray-50 p-4">
                                    <h3 class="mb-2 font-medium text-gray-900">
                                        Order Details
                                    </h3>
                                    <p class="mb-1 text-sm text-gray-600">
                                        <strong>Customer:</strong>
                                        {{ user?.name || 'Guest' }}
                                    </p>
                                    <p class="mb-1 text-sm text-gray-600">
                                        <strong>Email:</strong>
                                        {{ user?.email || 'N/A' }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <strong>Total Amount:</strong> ${{
                                            total
                                        }}
                                    </p>
                                </div>

                                <div
                                    class="rounded-md border border-blue-200 bg-blue-50 p-4"
                                >
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg
                                                class="h-5 w-5 text-blue-400"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-blue-700">
                                                By placing this order, you
                                                confirm that you want to
                                                purchase the items in your cart
                                                for the total amount shown
                                                above.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <form @submit.prevent="submitOrder">
                                    <div
                                        class="flex items-center justify-between pt-6"
                                    >
                                        <Link
                                            :href="
                                                route('tenant.public.cart.view')
                                            "
                                            class="font-medium text-indigo-600 hover:text-indigo-800"
                                        >
                                            ← Back to Cart
                                        </Link>
                                        <button
                                            type="submit"
                                            :disabled="form.processing"
                                            class="rounded-md bg-indigo-600 px-6 py-3 text-white transition-colors hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                                        >
                                            <span v-if="form.processing">
                                                Processing...
                                            </span>
                                            <span v-else>
                                                Confirm Order (${{ total }})
                                            </span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';

interface CartItem {
    id: number;
    quantity: number;
    price: number;
    product: {
        id: number;
        name: string;
        image?: string;
    };
}

interface User {
    id: number;
    name: string;
    email: string;
}

defineProps<{
    cartItems: CartItem[];
    total: string;
    user: User;
}>();

const form = useForm({});

const submitOrder = () => {
    form.post(route('tenant.orders.store'), {
        onSuccess: () => {},
    });
};
</script>

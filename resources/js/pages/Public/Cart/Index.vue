<template>
    <Head title="Shopping Cart" />

    <div class="min-h-screen bg-white">
        <PublicNavbar :tenant="tenant" :is-authenticated="isAuthenticated" />

        <div class="bg-gray-50 py-8">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">
                        Shopping Cart
                    </h1>
                    <p class="mt-2 text-gray-600">
                        Review your items and proceed to checkout
                    </p>
                </div>

                <div
                    v-if="cartItems.length > 0"
                    class="lg:grid lg:grid-cols-12 lg:items-start lg:gap-x-12 xl:gap-x-16"
                >
                    <section
                        aria-labelledby="cart-heading"
                        class="lg:col-span-7"
                    >
                        <h2 id="cart-heading" class="sr-only">
                            Items in your shopping cart
                        </h2>

                        <ul
                            role="list"
                            class="divide-y divide-gray-200 rounded-lg border-gray-200 bg-white px-6"
                        >
                            <li
                                v-for="item in cartItems"
                                :key="item.id"
                                class="flex py-6 sm:py-10"
                            >
                                <div class="flex-shrink-0">
                                    <div
                                        v-if="item.product.image"
                                        class="h-24 w-24 overflow-hidden rounded-md"
                                    >
                                        <img
                                            :src="item.product.image"
                                            :alt="item.product.name"
                                            class="h-full w-full object-cover object-center"
                                        />
                                    </div>
                                    <div
                                        v-else
                                        class="flex h-24 w-24 items-center justify-center rounded-md bg-gray-200"
                                    >
                                        <svg
                                            class="h-8 w-8 text-gray-400"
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

                                <div
                                    class="ml-4 flex flex-1 flex-col justify-between sm:ml-6"
                                >
                                    <div
                                        class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0"
                                    >
                                        <div>
                                            <div class="flex justify-between">
                                                <h3 class="text-sm">
                                                    <Link
                                                        :href="
                                                            route(
                                                                'tenant.public.products.show',
                                                                item.product.id,
                                                            )
                                                        "
                                                        class="font-medium text-gray-700 hover:text-gray-800"
                                                    >
                                                        {{ item.product.name }}
                                                    </Link>
                                                </h3>
                                            </div>
                                            <div class="mt-1 flex text-sm">
                                                <p class="text-gray-500">
                                                    {{
                                                        item.product.category
                                                            ?.name
                                                    }}
                                                </p>
                                            </div>
                                            <p
                                                class="mt-1 text-sm font-medium text-gray-900"
                                            >
                                                ${{ item.product.price }}
                                            </p>
                                        </div>
                                    </div>

                                    <p
                                        class="mt-4 flex space-x-2 text-sm text-gray-700"
                                    >
                                        <svg
                                            v-if="
                                                item.product.stock_quantity > 0
                                            "
                                            class="h-5 w-5 flex-shrink-0 text-green-500"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                        <svg
                                            v-else
                                            class="h-5 w-5 flex-shrink-0 text-red-500"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                        <span>{{
                                            item.product.stock_quantity > 0
                                                ? 'In stock'
                                                : 'Out of stock'
                                        }}</span>
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </section>

                    <section
                        aria-labelledby="summary-heading"
                        class="mt-16 rounded-lg bg-gray-50 px-4 py-6 sm:p-6 lg:col-span-5 lg:mt-0 lg:p-8"
                    >
                        <h2
                            id="summary-heading"
                            class="text-lg font-medium text-gray-900"
                        >
                            Order summary
                        </h2>

                        <dl class="mt-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <dt class="text-sm text-gray-600">Subtotal</dt>
                                <dd class="text-sm font-medium text-gray-900">
                                    ${{ total.toFixed(2) }}
                                </dd>
                            </div>
                            <div
                                class="flex items-center justify-between border-t border-gray-200 pt-4"
                            >
                                <dt
                                    class="flex items-center text-sm text-gray-600"
                                >
                                    <span>Shipping estimate</span>
                                </dt>
                                <dd class="text-sm font-medium text-gray-900">
                                    $5.00
                                </dd>
                            </div>
                            <div
                                class="flex items-center justify-between border-t border-gray-200 pt-4"
                            >
                                <dt class="text-base font-medium text-gray-900">
                                    Order total
                                </dt>
                                <dd class="text-base font-medium text-gray-900">
                                    ${{ (total + 5).toFixed(2) }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-6">
                            <div v-if="isAuthenticated">
                                <Link
                                    :href="route('tenant.orders.checkout')"
                                    class="flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                                >
                                    Proceed to Checkout
                                </Link>
                            </div>

                            <div v-else>
                                <div class="mb-4 rounded-md bg-yellow-50 p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg
                                                class="h-5 w-5 text-yellow-400"
                                                viewBox="0 0 20 20"
                                                fill="currentColor"
                                            >
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3
                                                class="text-sm font-medium text-yellow-800"
                                            >
                                                Sign in required
                                            </h3>
                                            <div
                                                class="mt-2 text-sm text-yellow-700"
                                            >
                                                <p>
                                                    You need to sign in to
                                                    proceed with checkout.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-3">
                                    <Link
                                        :href="route('tenant.login')"
                                        class="flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                                    >
                                        Sign In to Checkout
                                    </Link>

                                    <Link
                                        :href="route('tenant.register')"
                                        class="flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-6 py-3 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                                    >
                                        Create Account
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <div
                            class="mt-6 flex justify-center text-center text-sm text-gray-500"
                        >
                            <p>
                                or
                                <Link
                                    :href="route('tenant.public.shop.index')"
                                    class="font-medium text-indigo-600 hover:text-indigo-500"
                                >
                                    Continue Shopping
                                    <span aria-hidden="true"> &rarr;</span>
                                </Link>
                            </p>
                        </div>
                    </section>
                </div>

                <div v-else class="py-12 text-center">
                    <svg
                        class="mx-auto h-12 w-12 text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"
                        />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">
                        Your cart is empty
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Start adding some products to your cart.
                    </p>
                    <div class="mt-6">
                        <Link
                            :href="route('tenant.public.shop.index')"
                            class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                        >
                            <svg
                                class="mr-2 -ml-1 h-5 w-5"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            Start Shopping
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import PublicNavbar from '@/components/PublicNavbar.vue';
import { Head, Link } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';

interface CartItem {
    id: number;
    product: {
        id: number;
        name: string;
        price: number;
        image?: string;
        stock_quantity: number;
        category?: {
            name: string;
        };
    };
    quantity: number;
    price: number;
}

interface Props {
    tenant: {
        id: number;
        name: string;
        description?: string;
    };
    isAuthenticated: boolean;
    cartItems?: CartItem[];
    total?: number;
}

const props = defineProps<Props>();

const cartItems = ref<CartItem[]>(props.cartItems || []);
const total = ref(props.total || 0);

const fetchCartItems = async () => {
    try {
        const response = await fetch(route('tenant.public.cart.index'));
        const data = await response.json();
        cartItems.value = data.cartItems;
        total.value = data.total;
    } catch (error) {
        console.error('Error fetching cart items:', error);
    }
};

onMounted(() => {
    // Only fetch if data wasn't provided server-side
    if (!props.cartItems) {
        fetchCartItems();
    }
});
</script>

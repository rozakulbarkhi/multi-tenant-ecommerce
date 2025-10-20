<template>
    <Head title="Shopping Cart" />

    <div class="min-h-screen bg-gray-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
                <p class="mt-2 text-gray-600">
                    Review your items and proceed to checkout
                </p>
            </div>

            <div
                v-if="cartItems.length > 0"
                class="lg:grid lg:grid-cols-12 lg:items-start lg:gap-x-12 xl:gap-x-16"
            >
                <section aria-labelledby="cart-heading" class="lg:col-span-7">
                    <h2 id="cart-heading" class="sr-only">
                        Items in your shopping cart
                    </h2>

                    <ul
                        role="list"
                        class="divide-y divide-gray-200 border-t border-b border-gray-200"
                    >
                        <li
                            v-for="item in cartItems"
                            :key="item.id"
                            class="flex py-6 sm:py-10"
                        >
                            <div class="flex-shrink-0">
                                <div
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
                                                            'tenant.shop.show',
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
                                                {{ item.product.category.name }}
                                            </p>
                                        </div>
                                        <p
                                            class="mt-1 text-sm font-medium text-gray-900"
                                        >
                                            ${{ item.product.price }}
                                        </p>
                                    </div>

                                    <div class="mt-4 sm:mt-0 sm:pr-9">
                                        <div class="flex items-center">
                                            <label
                                                :for="`quantity-${item.id}`"
                                                class="sr-only"
                                                >Quantity,
                                                {{ item.product.name }}</label
                                            >
                                            <select
                                                :id="`quantity-${item.id}`"
                                                :name="`quantity-${item.id}`"
                                                v-model="item.quantity"
                                                @change="updateQuantity(item)"
                                                class="max-w-full rounded-md border border-gray-300 py-1.5 text-left text-base leading-5 font-medium text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 focus:outline-none sm:text-sm"
                                            >
                                                <option
                                                    v-for="i in Math.min(
                                                        item.product
                                                            .stock_quantity,
                                                        10,
                                                    )"
                                                    :key="i"
                                                    :value="i"
                                                >
                                                    {{ i }}
                                                </option>
                                            </select>
                                        </div>

                                        <div class="absolute top-0 right-0">
                                            <button
                                                @click="removeItem(item.id)"
                                                type="button"
                                                class="-m-2 inline-flex p-2 text-gray-400 hover:text-gray-500"
                                            >
                                                <span class="sr-only"
                                                    >Remove</span
                                                >
                                                <svg
                                                    class="h-5 w-5"
                                                    viewBox="0 0 20 20"
                                                    fill="currentColor"
                                                >
                                                    <path
                                                        fill-rule="evenodd"
                                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"
                                                    />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <p
                                    class="mt-4 flex space-x-2 text-sm text-gray-700"
                                >
                                    <svg
                                        v-if="item.product.stock_quantity > 0"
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
                                ${{ total?.toFixed(2) }}
                            </dd>
                        </div>
                        <div
                            class="flex items-center justify-between border-t border-gray-200 pt-4"
                        >
                            <dt class="flex items-center text-sm text-gray-600">
                                <span>Shipping estimate</span>
                            </dt>
                            <dd class="text-sm font-medium text-gray-900">
                                $5.00
                            </dd>
                        </div>
                        <div
                            class="flex items-center justify-between border-t border-gray-200 pt-4"
                        >
                            <dt class="flex text-sm text-gray-600">
                                <span>Tax estimate</span>
                            </dt>
                            <dd class="text-sm font-medium text-gray-900">
                                ${{ (total * 0.08).toFixed(2) }}
                            </dd>
                        </div>
                        <div
                            class="flex items-center justify-between border-t border-gray-200 pt-4"
                        >
                            <dt class="text-base font-medium text-gray-900">
                                Order total
                            </dt>
                            <dd class="text-base font-medium text-gray-900">
                                ${{ (total + 5 + total * 0.08).toFixed(2) }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-6">
                        <button
                            type="button"
                            class="w-full rounded-md border border-transparent bg-indigo-600 px-4 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-50 focus:outline-none"
                        >
                            Checkout
                        </button>
                    </div>

                    <div
                        class="mt-6 flex justify-center text-center text-sm text-gray-500"
                    >
                        <p>
                            or
                            <Link
                                :href="route('tenant.shop')"
                                class="font-medium text-indigo-600 hover:text-indigo-500"
                            >
                                Continue Shopping
                                <span aria-hidden="true"> &rarr;</span>
                            </Link>
                        </p>
                    </div>
                </section>
            </div>

            <div v-else class="text-center">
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
                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                    />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">
                    Your cart is empty
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Start adding some items to your cart.
                </p>
                <div class="mt-6">
                    <Link
                        :href="route('tenant.shop')"
                        class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                    >
                        <svg
                            class="mr-2 -ml-1 h-5 w-5"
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
                        Start Shopping
                    </Link>
                </div>
            </div>

            <div v-if="cartItems.length > 0" class="mt-8 flex justify-end">
                <button
                    @click="clearCart"
                    type="button"
                    class="text-sm text-red-600 hover:text-red-500"
                >
                    Clear Cart
                </button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';

interface Product {
    id: number;
    name: string;
    price: number;
    stock_quantity: number;
    category: {
        name: string;
    };
}

interface CartItem {
    id: number;
    quantity: number;
    product: Product;
}

interface Tenant {
    id: string;
    name: string;
}

defineProps<{
    cartItems?: CartItem[];
    total?: number;
    tenant: Tenant;
}>();

const updateQuantity = (item: CartItem) => {
    router.put(
        route('tenant.cart.update', item.id),
        {
            quantity: item.quantity,
        },
        {
            preserveScroll: true,
        },
    );
};

const removeItem = (itemId: number) => {
    router.delete(route('tenant.cart.destroy', itemId), {
        preserveScroll: true,
    });
};

const clearCart = () => {
    if (confirm('Are you sure you want to clear your cart?')) {
        router.delete(route('tenant.cart.clear'), {
            preserveScroll: true,
        });
    }
};
</script>

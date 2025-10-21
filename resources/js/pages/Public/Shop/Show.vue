<template>
    <Head :title="product?.name || 'Product'" />

    <div
        v-if="!isProductAvailable"
        class="flex min-h-screen items-center justify-center bg-gray-50"
    >
        <div class="text-center">
            <div
                class="mx-auto h-32 w-32 animate-spin rounded-full border-b-2 border-indigo-600"
            ></div>
            <p class="mt-4 text-gray-600">Loading product...</p>
        </div>
    </div>

    <div v-else class="min-h-screen bg-white">
        <PublicNavbar :tenant="tenant" :is-authenticated="isAuthenticated" />

        <nav class="border-b border-gray-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center space-x-4 py-4">
                    <Link
                        :href="route('tenant.public.shop.index')"
                        class="text-gray-500 hover:text-gray-700"
                    >
                        Shop
                    </Link>
                    <svg
                        class="h-5 w-5 text-gray-300"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                    >
                        <path
                            fill-rule="evenodd"
                            d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span class="text-gray-900">{{
                        product?.name || 'Product'
                    }}</span>
                </div>
            </div>
        </nav>

        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:items-start lg:gap-x-8">
                <div class="flex flex-col-reverse">
                    <div class="aspect-w-1 aspect-h-1 w-full">
                        <div
                            class="aspect-square w-full overflow-hidden rounded-lg"
                        >
                            <img
                                v-if="product?.image"
                                :src="product.image"
                                :alt="product?.name || 'Product'"
                                class="h-full w-full object-cover object-center"
                            />
                            <div
                                v-else
                                class="flex h-full w-full items-center justify-center bg-gray-200"
                            >
                                <svg
                                    class="h-24 w-24 text-gray-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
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
                    </div>
                </div>

                <div class="mt-10 px-4 sm:mt-16 sm:px-0 lg:mt-0">
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                        {{ product?.name || 'Product' }}
                    </h1>

                    <div class="mt-3">
                        <h2 class="sr-only">Product information</h2>
                        <p class="text-3xl tracking-tight text-gray-900">
                            ${{ product?.price || '0.00' }}
                        </p>
                    </div>

                    <div class="mt-6">
                        <h3 class="sr-only">Description</h3>
                        <div
                            class="space-y-6 text-base text-gray-700"
                            v-html="
                                product?.description ||
                                'No description available'
                            "
                        ></div>
                    </div>

                    <div class="mt-6">
                        <div class="flex items-center">
                            <h3 class="text-sm font-medium text-gray-900">
                                Category:
                            </h3>
                            <p class="ml-2 text-sm text-gray-500">
                                {{ product?.category?.name || 'Uncategorized' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div class="flex items-center">
                            <h3 class="text-sm font-medium text-gray-900">
                                Availability:
                            </h3>
                            <p
                                class="ml-2 text-sm"
                                :class="
                                    (product?.stock_quantity || 0) > 0
                                        ? 'text-green-600'
                                        : 'text-red-600'
                                "
                            >
                                {{
                                    (product?.stock_quantity || 0) > 0
                                        ? `${product?.stock_quantity} in stock`
                                        : 'Out of stock'
                                }}
                            </p>
                        </div>
                    </div>

                    <div v-if="!isAuthenticated" class="mt-10">
                        <div class="rounded-md bg-blue-50 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg
                                        class="h-5 w-5 text-blue-400"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                        />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3
                                        class="text-sm font-medium text-blue-800"
                                    >
                                        Sign in to purchase
                                    </h3>
                                    <div class="mt-2 text-sm text-blue-700">
                                        <p>
                                            You need to be signed in to add
                                            items to your cart and make
                                            purchases.
                                        </p>
                                    </div>
                                    <div class="mt-4">
                                        <div class="-mx-2 -my-1.5 flex">
                                            <Link
                                                :href="route('tenant.login')"
                                                class="rounded-md bg-blue-50 px-2 py-1.5 text-sm font-medium text-blue-800 hover:bg-blue-100 focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 focus:ring-offset-blue-50 focus:outline-none"
                                            >
                                                Sign In
                                            </Link>
                                            <Link
                                                :href="route('tenant.register')"
                                                class="ml-3 rounded-md bg-blue-50 px-2 py-1.5 text-sm font-medium text-blue-800 hover:bg-blue-100 focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 focus:ring-offset-blue-50 focus:outline-none"
                                            >
                                                Create Account
                                            </Link>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="mt-10 flex">
                            <button
                                @click="handleAddToCart"
                                :disabled="(product?.stock_quantity || 0) === 0"
                                class="flex max-w-xs flex-1 items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-50 focus:outline-none disabled:cursor-not-allowed disabled:bg-gray-300 sm:w-full"
                            >
                                Add to Cart
                            </button>
                        </div>

                        <div class="mt-6">
                            <Link
                                :href="route('tenant.public.shop.index')"
                                class="font-medium text-indigo-600 hover:text-indigo-500"
                            >
                                ← Continue Shopping
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="relatedProducts.length > 0" class="mt-24">
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                    Related Products
                </h2>

                <div
                    class="mt-8 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <div
                        v-for="relatedProduct in relatedProducts"
                        :key="relatedProduct.id"
                        class="group relative"
                    >
                        <div
                            class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-lg bg-gray-200"
                        >
                            <img
                                v-if="relatedProduct.image"
                                :src="relatedProduct.image"
                                :alt="relatedProduct.name"
                                class="h-64 w-full object-cover object-center group-hover:opacity-75"
                            />
                            <div
                                v-else
                                class="flex h-64 w-full items-center justify-center bg-gray-200"
                            >
                                <svg
                                    class="h-12 w-12 text-gray-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                    />
                                </svg>
                            </div>
                        </div>
                        <h3 class="mt-4 text-sm text-gray-700">
                            <Link
                                :href="
                                    route(
                                        'tenant.public.products.show',
                                        relatedProduct.id,
                                    )
                                "
                            >
                                <span class="absolute inset-0"></span>
                                {{ relatedProduct.name }}
                            </Link>
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{
                                relatedProduct.category?.name || 'Uncategorized'
                            }}
                        </p>
                        <p class="mt-1 text-lg font-medium text-gray-900">
                            ${{ relatedProduct.price }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        v-if="showLoginModal"
        class="fixed inset-0 z-50 overflow-y-auto"
        aria-labelledby="modal-title"
        role="dialog"
        aria-modal="true"
    >
        <div
            class="flex min-h-screen items-end justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0"
        >
            <div
                class="bg-opacity-75 fixed inset-0 bg-gray-500 transition-opacity"
                aria-hidden="true"
                @click="showLoginModal = false"
            ></div>

            <span
                class="hidden sm:inline-block sm:h-screen sm:align-middle"
                aria-hidden="true"
                >&#8203;</span
            >

            <div
                class="inline-block transform overflow-hidden rounded-lg bg-white px-4 pt-5 pb-4 text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-sm sm:p-6 sm:align-middle"
            >
                <div>
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-100"
                    >
                        <svg
                            class="h-6 w-6 text-indigo-600"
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
                    <div class="mt-3 text-center sm:mt-5">
                        <h3
                            class="text-lg leading-6 font-medium text-gray-900"
                            id="modal-title"
                        >
                            Sign in to add to cart
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">
                                You need to be signed in to add items to your
                                cart. Sign in to your account or create a new
                                one to continue shopping.
                            </p>
                        </div>
                    </div>
                </div>
                <div
                    class="mt-5 sm:mt-6 sm:grid sm:grid-flow-row-dense sm:grid-cols-2 sm:gap-3"
                >
                    <Link
                        :href="route('tenant.login')"
                        class="inline-flex w-full justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none sm:col-start-2 sm:text-sm"
                    >
                        Sign In
                    </Link>
                    <Link
                        :href="route('tenant.register')"
                        class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none sm:col-start-1 sm:mt-0 sm:text-sm"
                    >
                        Create Account
                    </Link>
                </div>
                <div class="mt-3">
                    <button
                        @click="showLoginModal = false"
                        class="w-full text-center text-sm text-gray-500 hover:text-gray-700"
                    >
                        Continue browsing
                    </button>
                </div>
            </div>
        </div>

        <div class="fixed right-6 bottom-6 z-50">
            <Link
                :href="route('tenant.public.cart.view')"
                class="relative inline-flex items-center rounded-full bg-indigo-600 p-3 text-white shadow-lg hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
            >
                <svg
                    class="h-6 w-6"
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
                <span
                    v-if="cartCount > 0"
                    class="absolute -top-2 -right-2 inline-flex items-center justify-center rounded-full bg-red-500 px-2 py-1 text-xs leading-none font-bold text-white"
                >
                    {{ cartCount }}
                </span>
            </Link>
        </div>
    </div>
</template>

<script setup lang="ts">
import PublicNavbar from '@/components/PublicNavbar.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

interface Product {
    id: number;
    name: string;
    description: string;
    price: string;
    stock_quantity: number;
    image?: string;
    is_active: boolean;
    category_id: number;
    created_at: string;
    updated_at: string;
    category?: {
        id: number;
        name: string;
        description: string;
        created_at: string;
        updated_at: string;
    };
}

const props = defineProps<{
    product: Product | null;
    relatedProducts: Product[];
    isAuthenticated: boolean;
    tenant: {
        id: number;
        name: string;
        description?: string;
    };
}>();

const showLoginModal = ref(false);
const cartCount = ref(0);

const safeProduct = computed(() => {
    return props.product;
});

const isProductAvailable = computed(() => {
    return safeProduct.value !== null && safeProduct.value !== undefined;
});

const fetchCartCount = async () => {
    try {
        const response = await fetch(route('tenant.public.cart.count'));
        const data = await response.json();
        cartCount.value = data.count;
    } catch (error) {
        console.error('Error fetching cart count:', error);
    }
};

const handleAddToCart = () => {
    if (!props.product?.id) {
        console.error('Product ID is not available');
        return;
    }

    router.post(
        route('tenant.public.cart.store'),
        {
            product_id: props.product.id,
            quantity: 1,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                fetchCartCount();

                window.dispatchEvent(new CustomEvent('cart-updated'));
            },
            onError: (errors: any) => {
                console.error('Error adding to cart:', errors);
            },
        },
    );
};

onMounted(() => {
    fetchCartCount();
});
</script>

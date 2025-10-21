<template>
    <Head title="Shop" />

    <div class="min-h-screen bg-white">
        <PublicNavbar :tenant="tenant" :is-authenticated="isAuthenticated" />
        <div class="bg-white">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8">
                <div class="text-center">
                    <h1
                        class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl"
                    >
                        {{ tenant.name }} Shop
                    </h1>
                    <p class="mx-auto mt-4 max-w-3xl text-xl text-gray-500">
                        {{
                            tenant.description ||
                            'Discover our amazing products'
                        }}
                    </p>
                </div>

                <div
                    v-if="!isAuthenticated"
                    class="mt-8 flex justify-center space-x-4"
                >
                    <Link
                        :href="route('tenant.login')"
                        class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                    >
                        Sign In
                    </Link>
                    <Link
                        :href="route('tenant.register')"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-6 py-3 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none"
                    >
                        Create Account
                    </Link>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div
                class="flex items-center justify-between border-b border-gray-200 pt-24 pb-6"
            >
                <h2 class="text-xl font-bold tracking-tight text-gray-900">
                    Products
                </h2>

                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input
                            v-model="searchQuery"
                            @keyup.enter="applyFilters"
                            type="text"
                            placeholder="Search products..."
                            class="wrounded-md block w-full rounded-md border border-gray-300 py-2 pr-3 pl-10 text-sm text-slate-700 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500"
                        />
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                        >
                            <svg
                                class="h-5 w-5 text-gray-400"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                />
                            </svg>
                        </div>
                    </div>

                    <select
                        v-model="selectedCategory"
                        @change="applyFilters"
                        class="block rounded-md border border-gray-300 py-2 pr-10 pl-3 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="">All Categories</option>
                        <option
                            v-for="category in categories"
                            :key="category.id"
                            :value="category.id"
                        >
                            {{ category.name }}
                        </option>
                    </select>

                    <select
                        v-model="sortBy"
                        @change="applyFilters"
                        class="block rounded-md border border-gray-400 py-2 pr-10 pl-3 text-sm text-slate-700 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                        <option value="name">Name A-Z</option>
                        <option value="name-desc">Name Z-A</option>
                        <option value="price">Price Low to High</option>
                        <option value="price-desc">Price High to Low</option>
                    </select>
                </div>
            </div>

            <div
                class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8"
            >
                <div
                    v-for="product in products.data"
                    :key="product.id"
                    class="group relative"
                >
                    <div
                        class="aspect-w-1 aspect-h-1 xl:aspect-w-7 xl:aspect-h-8 w-full overflow-hidden rounded-lg bg-gray-200"
                    >
                        <img
                            v-if="product.image"
                            :src="product.image"
                            :alt="product.name"
                            class="h-80 w-full object-cover object-center group-hover:opacity-75"
                        />
                        <div
                            v-else
                            class="flex h-80 w-full items-center justify-center bg-gray-200"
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
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                />
                            </svg>
                        </div>
                    </div>
                    <h3 class="mt-4 text-sm text-gray-700">
                        <Link
                            :href="
                                route('tenant.public.products.show', product.id)
                            "
                        >
                            <span class="absolute inset-0"></span>
                            {{ product.name }}
                        </Link>
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        {{ product.category.name }}
                    </p>
                    <p class="mt-1 text-lg font-medium text-gray-900">
                        ${{ product.price }}
                    </p>

                    <p
                        class="mt-1 text-sm"
                        :class="
                            product.stock_quantity > 0
                                ? 'text-green-600'
                                : 'text-red-600'
                        "
                    >
                        {{
                            product.stock_quantity > 0
                                ? `${product.stock_quantity} in stock`
                                : 'Out of stock'
                        }}
                    </p>

                    <div class="mt-4">
                        <button
                            @click="handleAddToCart(product.id)"
                            :disabled="product.stock_quantity === 0"
                            class="w-full rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:outline-none disabled:cursor-not-allowed disabled:bg-gray-300"
                        >
                            Add to Cart
                        </button>
                    </div>
                </div>

                <div
                    v-if="products.data.length === 0"
                    class="col-span-full py-12 text-center"
                >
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
                            d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2M4 13h2m0 0V9a2 2 0 012-2h2m0 0V6a2 2 0 012-2h2.586a1 1 0 01.707.293l2.414 2.414A1 1 0 0016 7.414V9a2 2 0 012 2v2m0 0v2a2 2 0 01-2 2h-2m0 0H9a2 2 0 01-2-2v-2m0 0V9a2 2 0 012-2h2"
                        />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">
                        No products found
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Try adjusting your search or filter criteria.
                    </p>
                </div>
            </div>

            <div
                v-if="products.data.length > 0"
                class="mt-12 flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6"
            >
                <div class="flex flex-1 justify-between sm:hidden">
                    <Link
                        v-if="products.prev_page_url"
                        :href="products.prev_page_url"
                        class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                    >
                        Previous
                    </Link>
                    <Link
                        v-if="products.next_page_url"
                        :href="products.next_page_url"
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
                            <span class="font-medium">{{ products.from }}</span>
                            to
                            <span class="font-medium">{{ products.to }}</span>
                            of
                            <span class="font-medium">{{
                                products.total
                            }}</span>
                            results
                        </p>
                    </div>
                    <div>
                        <nav
                            class="isolate inline-flex -space-x-px rounded-md shadow-sm"
                            aria-label="Pagination"
                        >
                            <Link
                                v-if="products.prev_page_url"
                                :href="products.prev_page_url"
                                class="relative inline-flex items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                            >
                                <span class="sr-only">Previous</span>
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z"
                                        clip-rule="evenodd"
                                    />
                                </svg>
                            </Link>
                            <Link
                                v-if="products.next_page_url"
                                :href="products.next_page_url"
                                class="relative inline-flex items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                            >
                                <span class="sr-only">Next</span>
                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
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

        <!-- Floating Cart Button -->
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
import { onMounted, ref } from 'vue';

interface Category {
    id: number;
    name: string;
    description?: string;
    products_count?: number;
}

interface Product {
    id: number;
    name: string;
    description?: string;
    price: number;
    stock_quantity: number;
    image?: string;
    category: {
        id: number;
        name: string;
    };
}

interface Tenant {
    id: number;
    name: string;
    description?: string;
    domain: string;
}

interface ProductResponse {
    data: Product[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from?: number;
    to?: number;
    prev_page_url?: string;
    next_page_url?: string;
}

interface Filters {
    search?: string;
    category?: string;
    sort?: string;
    order?: 'asc' | 'desc';
}

defineProps<{
    products: ProductResponse;
    categories: Category[];
    filters: Filters;
    tenant: Tenant;
    isAuthenticated: boolean;
}>();

const searchQuery = ref('');
const selectedCategory = ref('');
const sortBy = ref('name');
const showLoginModal = ref(false);
const cartCount = ref(0);

const fetchCartCount = async () => {
    try {
        const response = await fetch(route('tenant.public.cart.count'));
        const data = await response.json();
        cartCount.value = data.count;
    } catch (error) {
        console.error('Error fetching cart count:', error);
    }
};

const applyFilters = () => {
    const params: any = {};

    if (searchQuery.value) {
        params.search = searchQuery.value;
    }

    if (selectedCategory.value) {
        params.category = selectedCategory.value;
    }

    if (sortBy.value) {
        const [sort, order] = sortBy.value.includes('-desc')
            ? [sortBy.value.replace('-desc', ''), 'desc']
            : [sortBy.value, 'asc'];
        params.sort = sort;
        params.order = order;
    }

    router.get(route('tenant.public.shop.index'), params, {
        preserveState: true,
        preserveScroll: true,
    });
};

const handleAddToCart = (productId: number) => {
    router.post(
        route('tenant.public.cart.store'),
        {
            product_id: productId,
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

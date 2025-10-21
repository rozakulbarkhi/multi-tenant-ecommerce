<template>
    <Head :title="`Search Results - ${tenant.name}`" />

    <PublicNavbar :tenant="tenant" :is-authenticated="isAuthenticated" />

    <div class="min-h-screen bg-gray-50">
        <header class="bg-white shadow-sm">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">
                            {{ tenant.name }}
                        </h1>
                        <p class="mt-1 text-sm text-gray-600">
                            {{ tenant.description }}
                        </p>
                    </div>
                    <div v-if="!isAuthenticated" class="flex space-x-4">
                        <Link
                            :href="route('tenant.login')"
                            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                        >
                            Login
                        </Link>
                        <Link
                            :href="route('tenant.register')"
                            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Register
                        </Link>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <nav class="mb-8">
                <ol class="flex items-center space-x-2 text-sm text-gray-500">
                    <li>
                        <Link
                            :href="route('tenant.public.shop.index')"
                            class="hover:text-gray-700"
                        >
                            Shop
                        </Link>
                    </li>
                    <li class="flex items-center">
                        <svg
                            class="h-4 w-4 text-gray-400"
                            fill="currentColor"
                            viewBox="0 0 20 20"
                        >
                            <path
                                fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <span class="ml-2 font-medium text-gray-900"
                            >Search Results</span
                        >
                    </li>
                </ol>
            </nav>

            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900">
                    Search Results
                    <span v-if="searchQuery" class="text-gray-600"
                        >for "{{ searchQuery }}"</span
                    >
                </h2>
                <p class="mt-2 text-gray-600">
                    {{ products.total }}
                    {{ products.total === 1 ? 'product' : 'products' }} found
                </p>
            </div>

            <div class="lg:grid lg:grid-cols-4 lg:gap-8">
                <div class="mb-8 lg:mb-0">
                    <div class="mb-6">
                        <label
                            for="search"
                            class="block text-sm font-medium text-gray-700"
                            >Search Products</label
                        >
                        <div class="mt-1">
                            <input
                                id="search"
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search products..."
                                class="block w-full rounded-md border-gray-400 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                                @input="applyFilters"
                            />
                        </div>
                    </div>

                    <div class="mb-6">
                        <label
                            for="sort"
                            class="block text-sm font-medium text-gray-700"
                            >Sort by</label
                        >
                        <select
                            id="sort"
                            v-model="sortBy"
                            class="mt-1 block w-full rounded-md border-gray-400 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            @change="applyFilters"
                        >
                            <option value="name">Name (A-Z)</option>
                            <option value="name-desc">Name (Z-A)</option>
                            <option value="price">Price (Low to High)</option>
                            <option value="price-desc">
                                Price (High to Low)
                            </option>
                            <option value="created_at-desc">
                                Newest First
                            </option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-sm font-medium text-gray-900">
                            Filter by Category
                        </h3>
                        <div class="mt-3 space-y-2">
                            <label class="flex items-center">
                                <input
                                    v-model="selectedCategories"
                                    type="checkbox"
                                    value=""
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    @change="applyFilters"
                                />
                                <span class="ml-2 text-sm text-gray-600"
                                    >All Categories</span
                                >
                            </label>
                            <label
                                v-for="category in categories"
                                :key="category.id"
                                class="flex items-center"
                            >
                                <input
                                    v-model="selectedCategories"
                                    type="checkbox"
                                    :value="category.id"
                                    class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    @change="applyFilters"
                                />
                                <span class="ml-2 text-sm text-gray-600"
                                    >{{ category.name }} ({{
                                        category.products_count
                                    }})</span
                                >
                            </label>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-900">
                            Browse Categories
                        </h3>
                        <ul class="mt-3 space-y-2">
                            <li>
                                <Link
                                    :href="route('tenant.public.shop.index')"
                                    class="text-sm text-gray-600 hover:text-gray-900"
                                >
                                    All Products
                                </Link>
                            </li>
                            <li
                                v-for="category in categories"
                                :key="category.id"
                            >
                                <Link
                                    :href="
                                        route(
                                            'tenant.public.categories.show',
                                            category.id,
                                        )
                                    "
                                    class="text-sm text-gray-600 hover:text-gray-900"
                                >
                                    {{ category.name }} ({{
                                        category.products_count
                                    }})
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <div
                        v-if="products.data.length > 0"
                        class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <div
                            v-for="product in products.data"
                            :key="product.id"
                            class="group relative rounded-lg bg-white p-6 shadow-sm ring-1 ring-gray-200 hover:shadow-md"
                        >
                            <div
                                class="aspect-square w-full overflow-hidden rounded-lg bg-gray-200"
                            >
                                <img
                                    :src="
                                        product.image ||
                                        'https://via.placeholder.com/400x400/e5e7eb/9ca3af?text=No+Image'
                                    "
                                    :alt="product.name"
                                    class="h-full w-full object-cover object-center group-hover:opacity-75"
                                />
                            </div>

                            <div class="mt-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    <Link
                                        :href="
                                            route(
                                                'tenant.public.products.show',
                                                product.id,
                                            )
                                        "
                                    >
                                        <span
                                            class="absolute inset-0"
                                            aria-hidden="true"
                                        ></span>
                                        {{ product.name }}
                                    </Link>
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ product.category.name }}
                                </p>
                                <p
                                    class="mt-2 text-lg font-medium text-gray-900"
                                >
                                    ${{ product.price }}
                                </p>

                                <div class="mt-2">
                                    <span
                                        v-if="product.stock_quantity > 0"
                                        class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800"
                                    >
                                        In Stock ({{ product.stock_quantity }})
                                    </span>
                                    <span
                                        v-else
                                        class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-medium text-red-800"
                                    >
                                        Out of Stock
                                    </span>
                                </div>

                                <button
                                    v-if="product.stock_quantity > 0"
                                    @click="handleAddToCart(product.id)"
                                    class="mt-4 w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                                >
                                    Add to Cart
                                </button>
                                <button
                                    v-else
                                    disabled
                                    class="mt-4 w-full cursor-not-allowed rounded-md bg-gray-300 px-4 py-2 text-sm font-medium text-gray-500"
                                >
                                    Out of Stock
                                </button>
                            </div>
                        </div>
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
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                            />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">
                            No products found
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            <span v-if="searchQuery"
                                >No products match your search for "{{
                                    searchQuery
                                }}".</span
                            >
                            <span v-else
                                >Try adjusting your search or filters.</span
                            >
                        </p>
                        <div class="mt-6">
                            <Link
                                :href="route('tenant.public.shop.index')"
                                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                            >
                                Browse All Products
                            </Link>
                        </div>
                    </div>

                    <div v-if="products.data.length > 0" class="mt-8">
                        <nav
                            class="flex items-center justify-between border-t border-gray-200 px-4 sm:px-0"
                        >
                            <div class="-mt-px flex w-0 flex-1">
                                <Link
                                    v-if="products.prev_page_url"
                                    :href="products.prev_page_url"
                                    class="inline-flex items-center border-t-2 border-transparent pt-4 pr-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
                                >
                                    <svg
                                        class="mr-3 h-5 w-5 text-gray-400"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M7.707 14.707a1 1 0 01-1.414 0L3.586 12l2.707-2.707a1 1 0 011.414 1.414L6.414 12l1.293 1.293a1 1 0 010 1.414z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    Previous
                                </Link>
                            </div>
                            <div class="hidden md:-mt-px md:flex">
                                <span
                                    class="inline-flex items-center border-t-2 border-transparent px-4 pt-4 text-sm font-medium text-gray-500"
                                >
                                    Page {{ products.current_page }} of
                                    {{ products.last_page }}
                                </span>
                            </div>
                            <div class="-mt-px flex w-0 flex-1 justify-end">
                                <Link
                                    v-if="products.next_page_url"
                                    :href="products.next_page_url"
                                    class="inline-flex items-center border-t-2 border-transparent pt-4 pl-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
                                >
                                    Next
                                    <svg
                                        class="ml-3 h-5 w-5 text-gray-400"
                                        fill="currentColor"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M12.293 5.293a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 01-1.414-1.414L14.586 10l-1.293-1.293a1 1 0 010-1.414z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </Link>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="showLoginModal" class="fixed inset-0 z-50 overflow-y-auto">
            <div
                class="flex min-h-screen items-end justify-center px-4 pt-4 pb-20 text-center sm:block sm:p-0"
            >
                <div
                    class="bg-opacity-75 fixed inset-0 bg-gray-500 transition-opacity"
                    @click="showLoginModal = false"
                ></div>
                <div
                    class="inline-block transform overflow-hidden rounded-lg bg-white text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle"
                >
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10"
                            >
                                <svg
                                    class="h-6 w-6 text-blue-600"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    />
                                </svg>
                            </div>
                            <div
                                class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left"
                            >
                                <h3
                                    class="text-lg leading-6 font-medium text-gray-900"
                                >
                                    Login Required
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">
                                        Please log in to add items to your cart
                                        and make purchases.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6"
                    >
                        <Link
                            :href="route('tenant.login')"
                            class="inline-flex w-full justify-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-base font-medium text-white shadow-sm hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm"
                        >
                            Login
                        </Link>
                        <button
                            @click="showLoginModal = false"
                            class="mt-3 inline-flex w-full justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-base font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import PublicNavbar from '@/components/PublicNavbar.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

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
    categories?: number[];
    sort?: string;
    order?: 'asc' | 'desc';
}

const props = defineProps<{
    products: ProductResponse;
    categories: Category[];
    filters: Filters;
    tenant: Tenant;
    isAuthenticated: boolean;
}>();

const searchQuery = ref(props.filters?.search || '');
const sortBy = ref(props.filters?.sort || 'name');
const selectedCategories = ref(props.filters?.categories || []);
const showLoginModal = ref(false);

const applyFilters = () => {
    const params = {};

    if (searchQuery.value) {
        (params as any).search = searchQuery.value;
    }

    if (sortBy.value && sortBy.value !== 'name') {
        const [sort, order] = sortBy.value.includes('-')
            ? sortBy.value.split('-')
            : [sortBy.value, 'asc'];
        (params as any).sort = sort;
        (params as any).order = order === 'desc' ? 'desc' : 'asc';
    }

    if (selectedCategories.value && selectedCategories.value.length > 0) {
        (params as any).categories = selectedCategories.value;
    }

    router.get(route('tenant.public.search'), params, {
        preserveState: true,
        replace: true,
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
                window.dispatchEvent(new CustomEvent('cart-updated'));
            },
            onError: (errors) => {
                console.error('Error adding to cart:', errors);
            },
        },
    );
};
</script>

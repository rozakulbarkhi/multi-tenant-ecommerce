<template>
    <div class="min-h-screen bg-gray-50">
        <header class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600"
                            >
                                <svg
                                    class="h-5 w-5 text-white"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H7m2 0v-5a2 2 0 012-2h2a2 2 0 012 2v5m-6 0V9a2 2 0 012-2h2a2 2 0 012 2v9"
                                    />
                                </svg>
                            </div>
                        </div>
                        <div class="ml-4">
                            <h1 class="text-2xl font-bold text-gray-900">
                                {{ tenant.name }}
                            </h1>
                            <p class="text-sm text-gray-500">
                                {{
                                    user.role === 'admin'
                                        ? 'Administrator'
                                        : 'Customer'
                                }}
                                Dashboard
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-700"
                            >Welcome, {{ user.name }}</span
                        >
                        <button
                            @click="logout"
                            class="rounded-md bg-gray-100 px-3 py-2 text-sm font-medium text-gray-800 transition-colors hover:bg-gray-200"
                        >
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl py-6 sm:px-6 lg:px-8">
            <div v-if="user.role === 'admin'" class="px-4 py-6 sm:px-0">
                <div class="mb-8">
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Store Overview
                    </h2>
                    <div
                        class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4"
                    >
                        <div class="overflow-hidden rounded-lg bg-white shadow">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg
                                            class="h-6 w-6 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"
                                            />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt
                                                class="truncate text-sm font-medium text-gray-500"
                                            >
                                                Total Users
                                            </dt>
                                            <dd
                                                class="text-lg font-medium text-gray-900"
                                            >
                                                {{ stats?.totalUsers || 0 }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-hidden rounded-lg bg-white shadow">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg
                                            class="h-6 w-6 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                            />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt
                                                class="truncate text-sm font-medium text-gray-500"
                                            >
                                                Total Products
                                            </dt>
                                            <dd
                                                class="text-lg font-medium text-gray-900"
                                            >
                                                {{ stats?.totalProducts || 0 }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-hidden rounded-lg bg-white shadow">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg
                                            class="h-6 w-6 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                            />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt
                                                class="truncate text-sm font-medium text-gray-500"
                                            >
                                                Total Orders
                                            </dt>
                                            <dd
                                                class="text-lg font-medium text-gray-900"
                                            >
                                                {{ stats?.totalOrders || 0 }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-hidden rounded-lg bg-white shadow">
                            <div class="p-5">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0">
                                        <svg
                                            class="h-6 w-6 text-gray-400"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"
                                            />
                                        </svg>
                                    </div>
                                    <div class="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt
                                                class="truncate text-sm font-medium text-gray-500"
                                            >
                                                Revenue
                                            </dt>
                                            <dd
                                                class="text-lg font-medium text-gray-900"
                                            >
                                                ${{
                                                    stats?.totalRevenue ||
                                                    '0.00'
                                                }}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Quick Actions
                    </h2>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <Link
                            :href="route('admin.users.index')"
                            class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                        >
                            <div>
                                <span
                                    class="inline-flex rounded-lg bg-indigo-50 p-3 text-indigo-600 ring-4 ring-white"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"
                                        />
                                    </svg>
                                </span>
                            </div>
                            <div class="mt-8">
                                <h3 class="text-lg font-medium text-gray-800">
                                    <span
                                        class="absolute inset-0"
                                        aria-hidden="true"
                                    ></span>
                                    Manage Users
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    Add, edit, and manage user accounts
                                </p>
                            </div>
                        </Link>

                        <Link
                            :href="route('admin.products.index')"
                            class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                        >
                            <div>
                                <span
                                    class="inline-flex rounded-lg bg-green-50 p-3 text-green-600 ring-4 ring-white"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                                        />
                                    </svg>
                                </span>
                            </div>
                            <div class="mt-8">
                                <h3 class="text-lg font-medium text-gray-800">
                                    <span
                                        class="absolute inset-0"
                                        aria-hidden="true"
                                    ></span>
                                    Manage Products
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    Add, edit, and manage your product catalog
                                </p>
                            </div>
                        </Link>

                        <Link
                            :href="route('admin.orders.index')"
                            class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                        >
                            <div>
                                <span
                                    class="inline-flex rounded-lg bg-yellow-50 p-3 text-yellow-600 ring-4 ring-white"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                        />
                                    </svg>
                                </span>
                            </div>
                            <div class="mt-8">
                                <h3 class="text-lg font-medium text-gray-800">
                                    <span
                                        class="absolute inset-0"
                                        aria-hidden="true"
                                    ></span>
                                    Manage Orders
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    View and manage customer orders
                                </p>
                            </div>
                        </Link>
                    </div>
                </div>
            </div>

            <div v-else class="px-4 py-6 sm:px-0">
                <div class="mb-8">
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Welcome to {{ tenant.name }}
                    </h2>
                    <div
                        class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <Link
                            :href="route('tenant.shop')"
                            class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                        >
                            <div>
                                <span
                                    class="inline-flex rounded-lg bg-indigo-50 p-3 text-indigo-600 ring-4 ring-white"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"
                                        />
                                    </svg>
                                </span>
                            </div>
                            <div class="mt-8">
                                <h3 class="text-lg font-medium">
                                    <span
                                        class="absolute inset-0"
                                        aria-hidden="true"
                                    ></span>
                                    Browse Products
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    Explore our product catalog
                                </p>
                            </div>
                        </Link>

                        <Link
                            :href="route('tenant.cart')"
                            class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                        >
                            <div>
                                <span
                                    class="inline-flex rounded-lg bg-green-50 p-3 text-green-600 ring-4 ring-white"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"
                                        />
                                    </svg>
                                </span>
                            </div>
                            <div class="mt-8">
                                <h3 class="text-lg font-medium">
                                    <span
                                        class="absolute inset-0"
                                        aria-hidden="true"
                                    ></span>
                                    Shopping Cart
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    View items in your cart
                                </p>
                            </div>
                        </Link>

                        <Link
                            :href="route('tenant.orders')"
                            class="group relative rounded-lg bg-white p-6 shadow transition-shadow focus-within:ring-2 focus-within:ring-indigo-500 focus-within:ring-inset hover:shadow-md"
                        >
                            <div>
                                <span
                                    class="inline-flex rounded-lg bg-yellow-50 p-3 text-yellow-600 ring-4 ring-white"
                                >
                                    <svg
                                        class="h-6 w-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                                        />
                                    </svg>
                                </span>
                            </div>
                            <div class="mt-8">
                                <h3 class="text-lg font-medium">
                                    <span
                                        class="absolute inset-0"
                                        aria-hidden="true"
                                    ></span>
                                    My Orders
                                </h3>
                                <p class="mt-2 text-sm text-gray-500">
                                    View your order history
                                </p>
                            </div>
                        </Link>
                    </div>
                </div>

                <div
                    v-if="recentOrders && recentOrders.length > 0"
                    class="mb-8"
                >
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Recent Orders
                    </h2>
                    <div class="overflow-hidden bg-white shadow sm:rounded-md">
                        <ul class="divide-y divide-gray-200">
                            <li
                                v-for="order in recentOrders"
                                :key="order.id"
                                class="px-6 py-4"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <div
                                                class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-300"
                                            >
                                                <svg
                                                    class="h-5 w-5 text-gray-600"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                                    />
                                                </svg>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div
                                                class="text-sm font-medium text-gray-900"
                                            >
                                                Order #{{ order.id }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ order.created_at }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="text-sm text-gray-900">
                                            ${{ order.total }}
                                        </div>
                                        <div class="ml-2 flex-shrink-0">
                                            <span
                                                class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-semibold text-green-800"
                                            >
                                                {{ order.status }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div v-if="featuredProducts && featuredProducts.length > 0">
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Featured Products
                    </h2>
                    <div
                        class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3"
                    >
                        <div
                            v-for="product in featuredProducts"
                            :key="product.id"
                            class="overflow-hidden rounded-lg bg-white shadow"
                        >
                            <div class="aspect-w-1 aspect-h-1 bg-gray-200">
                                <img
                                    v-if="product.image"
                                    :src="product.image"
                                    :alt="product.name"
                                    class="h-48 w-full object-cover"
                                />
                                <div
                                    v-else
                                    class="flex h-48 w-full items-center justify-center bg-gray-300"
                                >
                                    <svg
                                        class="h-12 w-12 text-gray-400"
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
                            <div class="p-4">
                                <h3 class="text-lg font-medium text-gray-900">
                                    {{ product.name }}
                                </h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ product.description }}
                                </p>
                                <div
                                    class="mt-4 flex items-center justify-between"
                                >
                                    <span
                                        class="text-lg font-bold text-gray-900"
                                        >${{ product.price }}</span
                                    >
                                    <button
                                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-700"
                                    >
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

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
    stats?: {
        totalUsers: number;
        totalProducts: number;
        totalOrders: number;
        totalRevenue: string;
    };
    recentOrders?: Array<{
        id: number;
        total: string;
        status: string;
        created_at: string;
    }>;
    featuredProducts?: Array<{
        id: number;
        name: string;
        description: string;
        price: string;
        image?: string;
    }>;
}

defineProps<Props>();

const logout = () => {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = route('tenant.logout');

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');
    if (csrfToken) {
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);
    }

    document.body.appendChild(form);
    form.submit();
};
</script>

<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { Menu, ShoppingCart, X } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

interface Props {
    tenant: {
        id: number;
        name: string;
        description?: string;
    };
    isAuthenticated: boolean;
}

defineProps<Props>();

const cartCount = ref(0);
const isMenuOpen = ref(false);

const fetchCartCount = async () => {
    try {
        const response = await fetch(route('tenant.public.cart.count'));
        const data = await response.json();
        cartCount.value = data.count;
    } catch (error) {
        console.error('Error fetching cart count:', error);
        cartCount.value = 0;
    }
};

const goToCart = () => {
    router.visit(route('tenant.public.cart.view'));
};

const toggleMenu = () => {
    isMenuOpen.value = !isMenuOpen.value;
};

onMounted(() => {
    fetchCartCount();
});

window.addEventListener('cart-updated', () => {
    fetchCartCount();
});
</script>

<template>
    <nav class="border-b border-gray-200 bg-white shadow-sm">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <Link
                        :href="route('tenant.public.shop.index')"
                        class="flex items-center space-x-2"
                    >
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
                        <span class="text-xl font-bold text-gray-900">{{
                            tenant.name
                        }}</span>
                    </Link>
                </div>

                <div class="hidden items-center space-x-8 md:flex">
                    <Link
                        :href="route('tenant.public.shop.index')"
                        class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                    >
                        Shop
                    </Link>

                    <button
                        @click="goToCart"
                        class="relative p-2 text-gray-700 hover:text-gray-900"
                    >
                        <ShoppingCart class="h-5 w-5" />
                        <span
                            v-if="cartCount > 0"
                            class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-indigo-600 text-xs font-medium text-white"
                        >
                            {{ cartCount }}
                        </span>
                    </button>

                    <div
                        v-if="!isAuthenticated"
                        class="flex items-center space-x-4"
                    >
                        <Link
                            :href="route('tenant.login')"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                        >
                            Sign In
                        </Link>
                        <Link
                            :href="route('tenant.register')"
                            class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                        >
                            Sign Up
                        </Link>
                    </div>
                    <div v-else class="flex items-center space-x-4">
                        <Link
                            :href="route('tenant.dashboard')"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                        >
                            Dashboard
                        </Link>
                    </div>
                </div>

                <div class="md:hidden">
                    <button
                        @click="toggleMenu"
                        class="p-2 text-gray-700 hover:text-gray-900"
                    >
                        <Menu v-if="!isMenuOpen" class="h-6 w-6" />
                        <X v-else class="h-6 w-6" />
                    </button>
                </div>
            </div>

            <div
                v-if="isMenuOpen"
                class="border-t border-gray-200 py-4 md:hidden"
            >
                <div class="flex flex-col space-y-4">
                    <Link
                        :href="route('tenant.public.shop.index')"
                        class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                        @click="isMenuOpen = false"
                    >
                        Shop
                    </Link>

                    <button
                        @click="
                            goToCart();
                            isMenuOpen = false;
                        "
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                    >
                        <ShoppingCart class="mr-2 h-5 w-5" />
                        Cart
                        <span
                            v-if="cartCount > 0"
                            class="ml-2 flex h-5 w-5 items-center justify-center rounded-full bg-indigo-600 text-xs font-medium text-white"
                        >
                            {{ cartCount }}
                        </span>
                    </button>

                    <div
                        v-if="!isAuthenticated"
                        class="flex flex-col space-y-2 border-t border-gray-200 pt-4"
                    >
                        <Link
                            :href="route('tenant.login')"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                            @click="isMenuOpen = false"
                        >
                            Sign In
                        </Link>
                        <Link
                            :href="route('tenant.register')"
                            class="rounded-md bg-indigo-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-indigo-700"
                            @click="isMenuOpen = false"
                        >
                            Sign Up
                        </Link>
                    </div>
                    <div v-else class="border-t border-gray-200 pt-4">
                        <Link
                            :href="route('tenant.dashboard')"
                            class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900"
                            @click="isMenuOpen = false"
                        >
                            Dashboard
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</template>

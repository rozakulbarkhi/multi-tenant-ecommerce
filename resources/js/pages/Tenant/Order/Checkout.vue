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
                                Shipping Information
                            </h2>

                            <form
                                @submit.prevent="submitOrder"
                                class="space-y-4"
                            >
                                <div
                                    class="grid grid-cols-1 gap-4 sm:grid-cols-2"
                                >
                                    <div>
                                        <label
                                            for="first_name"
                                            class="mb-1 block text-sm font-medium text-gray-700"
                                        >
                                            First Name
                                        </label>
                                        <input
                                            id="first_name"
                                            v-model="form.first_name"
                                            type="text"
                                            required
                                            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                        />
                                        <div
                                            v-if="form.errors.first_name"
                                            class="mt-1 text-sm text-red-600"
                                        >
                                            {{ form.errors.first_name }}
                                        </div>
                                    </div>
                                    <div>
                                        <label
                                            for="last_name"
                                            class="mb-1 block text-sm font-medium text-gray-700"
                                        >
                                            Last Name
                                        </label>
                                        <input
                                            id="last_name"
                                            v-model="form.last_name"
                                            type="text"
                                            required
                                            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                        />
                                        <div
                                            v-if="form.errors.last_name"
                                            class="mt-1 text-sm text-red-600"
                                        >
                                            {{ form.errors.last_name }}
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label
                                        for="email"
                                        class="mb-1 block text-sm font-medium text-gray-700"
                                    >
                                        Email
                                    </label>
                                    <input
                                        id="email"
                                        v-model="form.email"
                                        type="email"
                                        required
                                        class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                    />
                                    <div
                                        v-if="form.errors.email"
                                        class="mt-1 text-sm text-red-600"
                                    >
                                        {{ form.errors.email }}
                                    </div>
                                </div>

                                <div>
                                    <label
                                        for="phone"
                                        class="mb-1 block text-sm font-medium text-gray-700"
                                    >
                                        Phone Number
                                    </label>
                                    <input
                                        id="phone"
                                        v-model="form.phone"
                                        type="tel"
                                        required
                                        class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                    />
                                    <div
                                        v-if="form.errors.phone"
                                        class="mt-1 text-sm text-red-600"
                                    >
                                        {{ form.errors.phone }}
                                    </div>
                                </div>

                                <div>
                                    <label
                                        for="address"
                                        class="mb-1 block text-sm font-medium text-gray-700"
                                    >
                                        Address
                                    </label>
                                    <input
                                        id="address"
                                        v-model="form.address"
                                        type="text"
                                        required
                                        class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                    />
                                    <div
                                        v-if="form.errors.address"
                                        class="mt-1 text-sm text-red-600"
                                    >
                                        {{ form.errors.address }}
                                    </div>
                                </div>

                                <div
                                    class="grid grid-cols-1 gap-4 sm:grid-cols-3"
                                >
                                    <div>
                                        <label
                                            for="city"
                                            class="mb-1 block text-sm font-medium text-gray-700"
                                        >
                                            City
                                        </label>
                                        <input
                                            id="city"
                                            v-model="form.city"
                                            type="text"
                                            required
                                            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                        />
                                        <div
                                            v-if="form.errors.city"
                                            class="mt-1 text-sm text-red-600"
                                        >
                                            {{ form.errors.city }}
                                        </div>
                                    </div>
                                    <div>
                                        <label
                                            for="state"
                                            class="mb-1 block text-sm font-medium text-gray-700"
                                        >
                                            State
                                        </label>
                                        <input
                                            id="state"
                                            v-model="form.state"
                                            type="text"
                                            required
                                            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                        />
                                        <div
                                            v-if="form.errors.state"
                                            class="mt-1 text-sm text-red-600"
                                        >
                                            {{ form.errors.state }}
                                        </div>
                                    </div>
                                    <div>
                                        <label
                                            for="zip_code"
                                            class="mb-1 block text-sm font-medium text-gray-700"
                                        >
                                            ZIP Code
                                        </label>
                                        <input
                                            id="zip_code"
                                            v-model="form.zip_code"
                                            type="text"
                                            required
                                            class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                        />
                                        <div
                                            v-if="form.errors.zip_code"
                                            class="mt-1 text-sm text-red-600"
                                        >
                                            {{ form.errors.zip_code }}
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label
                                        for="notes"
                                        class="mb-1 block text-sm font-medium text-gray-700"
                                    >
                                        Order Notes (Optional)
                                    </label>
                                    <textarea
                                        id="notes"
                                        v-model="form.notes"
                                        rows="3"
                                        class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                        placeholder="Any special instructions for your order..."
                                    ></textarea>
                                </div>

                                <div
                                    class="flex items-center justify-between pt-6"
                                >
                                    <Link
                                        :href="route('tenant.cart.index')"
                                        class="font-medium text-indigo-600 hover:text-indigo-800"
                                    >
                                        ← Back to Cart
                                    </Link>
                                    <button
                                        type="submit"
                                        :disabled="form.processing"
                                        class="rounded-md bg-indigo-600 px-6 py-3 text-white transition-colors hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                                    >
                                        <span v-if="form.processing"
                                            >Processing...</span
                                        >
                                        <span v-else
                                            >Place Order (${{ total }})</span
                                        >
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    cartItems: Array,
    total: String,
    user: Object,
});

const form = useForm({
    first_name: props.user?.name?.split(' ')[0] || '',
    last_name: props.user?.name?.split(' ').slice(1).join(' ') || '',
    email: props.user?.email || '',
    phone: '',
    address: '',
    city: '',
    state: '',
    zip_code: '',
    notes: '',
});

const submitOrder = () => {
    form.post(route('tenant.orders.store'), {
        onSuccess: () => {
            // Order placed successfully, redirect will be handled by controller
        },
    });
};
</script>

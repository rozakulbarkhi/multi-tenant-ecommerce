<template>
    <div class="min-h-screen bg-gray-50">
        <div class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">
                            Add New Product
                        </h1>
                        <p class="mt-1 text-sm text-gray-500">
                            Create a new product for your store
                        </p>
                    </div>
                    <a
                        :href="route('admin.products.index')"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50"
                    >
                        <svg
                            class="mr-2 -ml-1 h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"
                            />
                        </svg>
                        Back to Products
                    </a>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
            <form @submit.prevent="submit" class="space-y-8">
                <div class="rounded-lg bg-white p-6 shadow">
                    <h3 class="mb-6 text-lg font-medium text-gray-900">
                        Basic Information
                    </h3>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-gray-700"
                                >Product Name *</label
                            >
                            <input
                                v-model="form.name"
                                type="text"
                                required
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                :class="{ 'border-red-500': errors?.name }"
                            />
                            <p
                                v-if="errors?.name"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.name }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-gray-700"
                                >Category *</label
                            >
                            <select
                                v-model="form.category_id"
                                required
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                :class="{
                                    'border-red-500': errors?.category_id,
                                }"
                            >
                                <option value="">Select a category</option>
                                <option
                                    v-for="category in categories"
                                    :key="category.id"
                                    :value="category.id"
                                >
                                    {{ category.name }}
                                </option>
                            </select>
                            <p
                                v-if="errors?.category_id"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.category_id }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="is_active"
                                class="block text-sm font-medium text-gray-700"
                                >Status</label
                            >
                            <select
                                id="is_active"
                                v-model="form.is_active"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 focus:outline-none"
                            >
                                <option :value="true">Active</option>
                                <option :value="false">Inactive</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label
                                class="mb-2 block text-sm font-medium text-gray-700"
                                >Description</label
                            >
                            <textarea
                                v-model="form.description"
                                rows="4"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                :class="{
                                    'border-red-500': errors?.description,
                                }"
                            ></textarea>
                            <p
                                v-if="errors?.description"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.description }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <h3 class="mb-6 text-lg font-medium text-gray-900">
                        Pricing & Inventory
                    </h3>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-gray-700"
                                >Price *</label
                            >
                            <div class="relative">
                                <div
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3"
                                >
                                    <span class="text-gray-500 sm:text-sm"
                                        >$</span
                                    >
                                </div>
                                <input
                                    v-model="form.price"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    required
                                    class="w-full rounded-md border border-gray-300 py-2 pr-3 pl-7 text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                    :class="{ 'border-red-500': errors?.price }"
                                />
                            </div>
                            <p
                                v-if="errors?.price"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.price }}
                            </p>
                        </div>

                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-gray-700"
                                >Stock Quantity *</label
                            >
                            <input
                                v-model="form.stock_quantity"
                                type="number"
                                min="0"
                                required
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                :class="{
                                    'border-red-500': errors?.stock_quantity,
                                }"
                            />
                            <p
                                v-if="errors?.stock_quantity"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.stock_quantity }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <h3 class="mb-6 text-lg font-medium text-gray-900">
                        Product Image
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label
                                class="mb-2 block text-sm font-medium text-gray-700"
                                >Image URL</label
                            >
                            <input
                                v-model="form.image"
                                type="url"
                                placeholder="https://example.com/image.jpg"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                                :class="{ 'border-red-500': errors?.image }"
                            />
                            <p
                                v-if="errors?.image"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.image }}
                            </p>
                            <p class="mt-1 text-sm text-gray-500">
                                Enter a URL for the product image
                            </p>
                        </div>

                        <div v-if="form.image" class="mt-4">
                            <label
                                class="mb-2 block text-sm font-medium text-gray-700"
                                >Preview</label
                            >
                            <div
                                class="h-32 w-32 overflow-hidden rounded-lg border border-gray-300"
                            >
                                <img
                                    :src="form.image"
                                    :alt="form.name"
                                    class="h-full w-full object-cover"
                                    @error="imageError = true"
                                    @load="imageError = false"
                                />
                            </div>
                            <p
                                v-if="imageError"
                                class="mt-1 text-sm text-red-600"
                            >
                                Failed to load image
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <a
                        :href="route('admin.products.index')"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                    <button
                        type="submit"
                        :disabled="processing"
                        class="rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 disabled:opacity-50"
                    >
                        <span v-if="processing">Creating...</span>
                        <span v-else>Create Product</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script lang="ts">
import { useNotifications } from '@/composables/useNotifications';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

interface Category {
    id: number;
    name: string;
}

interface Errors {
    name?: string;
    category_id?: string;
    description?: string;
    price?: string;
    stock_quantity?: string;
    image?: string;
    is_active?: boolean;
}

export default {
    props: {
        categories: Array as () => Category[],
        errors: {
            type: Object as () => Errors,
            required: false,
        },
    },
    setup() {
        const imageError = ref(false);
        const { success, error } = useNotifications();

        const form = useForm({
            name: '',
            description: '',
            category_id: '',
            price: 0,
            stock_quantity: 0,
            image: '',
            is_active: true,
        });

        const submit = () => {
            form.post(route('admin.products.store'), {
                preserveScroll: true,
                onSuccess: () => {
                    success('Product Created', 'Product created successfully!');
                },
                onError: () => {
                    error(
                        'Creation Failed',
                        'Failed to create product. Please check the form and try again.',
                    );
                },
            });
        };

        return {
            form,
            imageError,
            submit,
            processing: form.processing,
        };
    },
};
</script>

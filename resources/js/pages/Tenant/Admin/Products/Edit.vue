<template>
    <div class="min-h-screen bg-gray-50">
        <div class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-6">
                    <div>
                        <nav class="flex" aria-label="Breadcrumb">
                            <ol class="flex items-center space-x-4">
                                <li>
                                    <a
                                        :href="route('admin.products.index')"
                                        class="text-gray-400 hover:text-gray-500"
                                    >
                                        Products
                                    </a>
                                </li>
                                <li>
                                    <div class="flex items-center">
                                        <svg
                                            class="h-5 w-5 flex-shrink-0 text-gray-300"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                        <a
                                            v-if="product.id"
                                            :href="
                                                route(
                                                    'admin.products.show',
                                                    product.id,
                                                )
                                            "
                                            class="ml-4 text-gray-400 hover:text-gray-500"
                                        >
                                            {{ product.name }}
                                        </a>
                                        <span v-else class="ml-4 text-gray-400">
                                            {{ product.name }}
                                        </span>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex items-center">
                                        <svg
                                            class="h-5 w-5 flex-shrink-0 text-gray-300"
                                            fill="currentColor"
                                            viewBox="0 0 20 20"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                        <span
                                            class="ml-4 text-sm font-medium text-gray-500"
                                            >Edit</span
                                        >
                                    </div>
                                </li>
                            </ol>
                        </nav>
                        <h1 class="mt-2 text-3xl font-bold text-gray-900">
                            Edit Product
                        </h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
            <form @submit.prevent="updateProduct" class="space-y-6">
                <div class="rounded-lg bg-white p-6 shadow">
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Basic Information
                    </h2>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label
                                for="name"
                                class="block text-sm font-medium text-gray-700"
                                >Product Name</label
                            >
                            <input
                                id="name"
                                v-model="form.name"
                                type="text"
                                required
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 focus:outline-none"
                            />
                            <p
                                v-if="errors.name"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.name }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="category_id"
                                class="block text-sm font-medium text-gray-700"
                                >Category</label
                            >
                            <select
                                id="category_id"
                                v-model="form.category_id"
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 focus:outline-none"
                            >
                                <option value="">Select a category</option>
                                <option
                                    v-for="category in categories"
                                    :key="(category as any).id"
                                    :value="(category as any).id"
                                >
                                    {{ (category as any).name }}
                                </option>
                            </select>
                            <p
                                v-if="errors.category_id"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.category_id }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">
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

                    <div class="mt-6">
                        <label
                            for="description"
                            class="block text-sm font-medium text-gray-700"
                            >Description</label
                        >
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="4"
                            class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 focus:outline-none"
                        ></textarea>
                        <p
                            v-if="errors.description"
                            class="mt-1 text-sm text-red-600"
                        >
                            {{ errors.description }}
                        </p>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Pricing & Inventory
                    </h2>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label
                                for="price"
                                class="block text-sm font-medium text-gray-700"
                                >Price ($)</label
                            >
                            <input
                                id="price"
                                v-model="form.price"
                                type="number"
                                step="0.01"
                                min="0"
                                required
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 focus:outline-none"
                            />
                            <p
                                v-if="errors.price"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.price }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="stock_quantity"
                                class="block text-sm font-medium text-gray-700"
                                >Stock Quantity</label
                            >
                            <input
                                id="stock_quantity"
                                v-model="form.stock_quantity"
                                type="number"
                                min="0"
                                required
                                class="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 focus:outline-none"
                            />
                            <p
                                v-if="errors.stock_quantity"
                                class="mt-1 text-sm text-red-600"
                            >
                                {{ errors.stock_quantity }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow">
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Product Image
                    </h2>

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
                        v-if="product.id"
                        :href="route('admin.products.show', product.id)"
                        class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50"
                    >
                        Cancel
                    </a>
                    <a
                        v-else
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
                        {{ processing ? 'Updating...' : 'Update Product' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script lang="ts">
import { useNotifications } from '@/composables/useNotifications';
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';

export default {
    props: {
        product: {
            type: Object,
            required: true,
        },
        categories: {
            type: Array,
            default: () => [],
        },
        errors: {
            type: Object,
            default: () => ({}),
        },
    },
    setup(props) {
        const processing = ref(false);
        const { success, error } = useNotifications();

        const form = ref({
            name: props.product.name || '',
            description: props.product.description || '',
            price: props.product.price || 0,
            stock_quantity: props.product.stock_quantity || 0,
            is_active: props.product.is_active || true,
            category_id: props.product.category_id || '',
            image: props.product.image || '',
            remove_image: false,
        });

        const imageError = ref(false);

        const updateProduct = () => {
            processing.value = true;

            router.put(
                route('admin.products.update', props.product.id),
                form.value,
                {
                    onFinish: () => {
                        processing.value = false;
                    },
                    onSuccess: () => {
                        success(
                            'Product Updated',
                            'Product updated successfully!',
                        );
                    },
                    onError: () => {
                        error(
                            'Update Failed',
                            'Failed to update product. Please check the form and try again.',
                        );
                    },
                },
            );
        };

        return {
            form,
            processing,
            updateProduct,
            imageError,
        };
    },
};
</script>

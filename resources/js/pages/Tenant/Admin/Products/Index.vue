<template>
    <div class="min-h-screen bg-gray-50">
        <div class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between py-6">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">
                            Product Management
                        </h1>
                        <p class="mt-1 text-sm text-gray-500">
                            Manage your store's products
                        </p>
                    </div>
                    <div class="flex items-center gap-4">
                        <a
                            :href="route('tenant.dashboard')"
                            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50"
                        >
                            Back
                        </a>
                        <div class="flex space-x-3">
                            <a
                                :href="route('admin.products.create')"
                                class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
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
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                                    />
                                </svg>
                                Add Product
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                            >
                                Product
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                            >
                                Category
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                            >
                                Price
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                            >
                                Stock
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                            >
                                Status
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <tr
                            v-for="(product, index) in products?.data || []"
                            :key="product.id || `product-${index}`"
                            class="hover:bg-gray-50"
                        >
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-16 w-16 flex-shrink-0">
                                        <img
                                            v-if="product.image"
                                            :src="product.image"
                                            :alt="product.name"
                                            class="h-16 w-16 rounded-lg object-cover"
                                        />
                                        <div
                                            v-else
                                            class="flex h-16 w-16 items-center justify-center rounded-lg bg-gray-200"
                                        >
                                            <svg
                                                class="h-8 w-8 text-gray-400"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002-2v12a2 2 0 002 2z"
                                                />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <div
                                            class="text-sm font-medium text-gray-900"
                                        >
                                            {{ product.name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            ID: {{ product.id }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ product.category?.name || 'Uncategorized' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                ${{
                                    product.price
                                        ? Number(product.price).toFixed(2)
                                        : '0.00'
                                }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <span
                                    :class="
                                        product.stock_quantity <= 10
                                            ? 'text-red-600'
                                            : 'text-gray-900'
                                    "
                                >
                                    {{ product.stock_quantity }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                <Badge
                                    :variant="
                                        product.is_active
                                            ? 'secondary'
                                            : 'destructive'
                                    "
                                >
                                    {{
                                        product.is_active
                                            ? 'Active'
                                            : 'Inactive'
                                    }}
                                </Badge>
                            </td>
                            <td class="space-x-2 px-6 py-4 text-sm font-medium">
                                <a
                                    v-if="product.id"
                                    :href="
                                        route('admin.products.show', product.id)
                                    "
                                    class="text-indigo-600 hover:text-indigo-900"
                                >
                                    View
                                </a>
                                <a
                                    v-if="product.id"
                                    :href="
                                        route('admin.products.edit', product.id)
                                    "
                                    class="text-indigo-600 hover:text-indigo-900"
                                >
                                    Edit
                                </a>
                                <button
                                    v-if="product.id"
                                    @click="deleteProduct(product)"
                                    class="text-red-600 hover:text-red-900"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="!products?.data?.length" class="py-12 text-center">
                    <svg
                        class="mx-auto h-12 w-12 text-gray-400"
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
                    <h3 class="mt-2 text-sm font-medium text-gray-900">
                        No products found
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Get started by creating a new product.
                    </p>
                    <div class="mt-6">
                        <a
                            :href="route('admin.products.create')"
                            class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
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
                                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                                />
                            </svg>
                            Add Product
                        </a>
                    </div>
                </div>

                <div
                    v-if="products?.data?.length"
                    class="border-t border-gray-200 bg-white px-4 py-3 sm:px-6"
                >
                    <div class="flex flex-1 justify-between sm:hidden">
                        <a
                            v-if="products.prev_page_url"
                            :href="products.prev_page_url"
                            class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Previous
                        </a>
                        <a
                            v-if="products.next_page_url"
                            :href="products.next_page_url"
                            class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Next
                        </a>
                    </div>
                    <div
                        class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
                    >
                        <div>
                            <p class="text-sm text-gray-700">
                                Showing
                                <span class="font-medium">{{
                                    products.from
                                }}</span>
                                to
                                <span class="font-medium">{{
                                    products.to
                                }}</span>
                                of
                                <span class="font-medium">{{
                                    products.total
                                }}</span>
                                results
                            </p>
                        </div>
                        <div>
                            <nav
                                class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm"
                            >
                                <template
                                    v-for="link in products.links"
                                    :key="link.label"
                                >
                                    <a
                                        v-if="link.url"
                                        :href="link.url"
                                        :class="
                                            link.active
                                                ? 'border-indigo-500 bg-indigo-50 text-indigo-600'
                                                : 'border-gray-300 bg-white text-gray-500 hover:bg-gray-50'
                                        "
                                        class="relative inline-flex items-center border px-4 py-2 text-sm font-medium"
                                        v-html="link.label"
                                    ></a>
                                    <span
                                        v-else
                                        class="relative inline-flex items-center border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-500"
                                        v-html="link.label"
                                    ></span>
                                </template>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <NotificationContainer />
    </div>
</template>

<script lang="ts">
import NotificationContainer from '@/components/NotificationContainer.vue';
import Badge from '@/components/ui/badge/Badge.vue';
import { useNotifications } from '@/composables/useNotifications';
import { router } from '@inertiajs/vue3';

interface Category {
    id: number;
    name: string;
}

interface Product {
    id: number;
    name: string;
    price: number;
    stock_quantity: number;
    image?: string;
    category?: Category;
    is_active: boolean;
}

export default {
    components: {
        NotificationContainer,
        Badge,
    },
    props: {
        products: Object,
    },
    setup() {
        const { success, error } = useNotifications();

        const deleteProduct = (product: Product) => {
            if (!product.id) {
                error(
                    'Delete Failed',
                    'Cannot delete product: Invalid product ID',
                );
                return;
            }
            if (confirm(`Are you sure you want to delete "${product.name}"?`)) {
                router.delete(route('admin.products.destroy', product.id), {
                    preserveState: true,
                    preserveScroll: true,
                    onSuccess: () => {
                        success(
                            'Product Deleted',
                            `"${product.name}" has been deleted successfully.`,
                        );
                    },
                    onError: () => {
                        error(
                            'Delete Failed',
                            `Failed to delete "${product.name}". Please try again.`,
                        );
                    },
                });
            }
        };

        return {
            deleteProduct,
        };
    },
};
</script>

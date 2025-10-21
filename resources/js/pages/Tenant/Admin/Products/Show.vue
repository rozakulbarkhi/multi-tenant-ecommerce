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
                                        <span
                                            class="ml-4 text-sm font-medium text-gray-500"
                                            >{{ product.name }}</span
                                        >
                                    </div>
                                </li>
                            </ol>
                        </nav>
                        <h1 class="mt-2 text-3xl font-bold text-gray-900">
                            {{ product.name }}
                        </h1>
                    </div>
                    <div class="flex space-x-3">
                        <a
                            v-if="product.id"
                            :href="route('admin.products.edit', product.id)"
                            class="inline-flex items-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700"
                        >
                            Edit Product
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-lg bg-white p-6 shadow">
                    <h2 class="mb-4 text-lg font-medium text-gray-900">
                        Product Image
                    </h2>
                    <div
                        class="aspect-square w-full overflow-hidden rounded-lg"
                    >
                        <img
                            v-if="product.image"
                            :src="product.image"
                            :alt="product.name"
                            class="h-full w-full object-cover"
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

                <div class="space-y-6">
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h2 class="mb-4 text-lg font-medium text-gray-900">
                            Basic Information
                        </h2>
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">
                                    Name
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ product.name }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">
                                    Category
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{
                                        product.category?.name ||
                                        'Uncategorized'
                                    }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">
                                    Status
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900">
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
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-lg bg-white p-6 shadow">
                        <h2 class="mb-4 text-lg font-medium text-gray-900">
                            Pricing & Inventory
                        </h2>
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">
                                    Price
                                </dt>
                                <dd
                                    class="mt-1 text-lg font-semibold text-gray-900"
                                >
                                    ${{
                                        product.price
                                            ? Number(product.price).toFixed(2)
                                            : '0.00'
                                    }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">
                                    Stock Quantity
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <span
                                        :class="
                                            product.stock_quantity <= 10
                                                ? 'text-red-600'
                                                : 'text-gray-900'
                                        "
                                    >
                                        {{ product.stock_quantity }} units
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <div
                v-if="product.description"
                class="mt-6 rounded-lg bg-white p-6 shadow"
            >
                <h2 class="mb-4 text-lg font-medium text-gray-900">
                    Description
                </h2>
                <div class="prose max-w-none text-gray-700">
                    {{ product.description }}
                </div>
            </div>

            <div class="mt-6 rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-lg font-medium text-gray-900">Metadata</h2>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">
                            Created
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ formatDate(product.created_at) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">
                            Last Updated
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ formatDate(product.updated_at) }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">ID</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            {{ product.id }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</template>

<script lang="ts">
import Badge from '@/components/ui/badge/Badge.vue';

export default {
    components: {
        Badge,
    },
    props: {
        product: {
            type: Object,
            required: true,
        },
    },
    methods: {
        formatDate(dateString: string) {
            return new Date(dateString).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            });
        },
    },
};
</script>

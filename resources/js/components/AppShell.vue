<script setup lang="ts">
import NotificationContainer from '@/components/NotificationContainer.vue';
import { SidebarProvider } from '@/components/ui/sidebar';
import { usePage } from '@inertiajs/vue3';

interface Props {
    variant?: 'header' | 'sidebar';
}

defineProps<Props>();

const isOpen = usePage().props.sidebarOpen;
</script>

<template>
    <div v-if="variant === 'header'" class="flex min-h-screen w-full flex-col">
        <slot />
        <NotificationContainer />
    </div>
    <SidebarProvider v-else :default-open="isOpen">
        <slot />
        <NotificationContainer />
    </SidebarProvider>
</template>

<template>
    <div
        class="fixed top-4 left-1/2 z-50 w-full max-w-lg -translate-x-1/2 transform"
    >
        <TransitionGroup name="notification" tag="div" class="space-y-2 px-4">
            <div
                v-for="notification in notifications"
                :key="notification.id"
                class="relative"
            >
                <Alert
                    :variant="getAlertVariant(notification.type)"
                    class="w-full border shadow-lg"
                >
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <AlertTitle class="text-sm font-medium">
                                {{ notification.title }}
                            </AlertTitle>
                            <AlertDescription
                                v-if="notification.message"
                                class="mt-1 w-full text-sm"
                            >
                                {{ notification.message }}
                            </AlertDescription>
                        </div>
                        <button
                            @click="removeNotification(notification.id)"
                            class="ml-2 text-gray-400 transition-colors hover:text-gray-600"
                            aria-label="Close notification"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                </Alert>
            </div>
        </TransitionGroup>
    </div>
</template>

<script setup lang="ts">
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { useNotifications } from '@/composables/useNotifications';
import { X } from 'lucide-vue-next';

const { notifications, removeNotification } = useNotifications();

const getAlertVariant = (type: string) => {
    switch (type) {
        case 'error':
            return 'destructive';
        case 'success':
            return 'success';
        case 'info':
            return 'info';
        case 'warning':
            return 'warning';
        default:
            return 'default';
    }
};
</script>

<style scoped>
.notification-enter-active,
.notification-leave-active {
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.notification-enter-from {
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
}

.notification-leave-to {
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
}

.notification-move {
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>

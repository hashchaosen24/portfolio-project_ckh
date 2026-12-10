<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';

type ContactMessage = {
    id: number;
    name: string;
    email: string;
    message: string;
    is_read: boolean;
    created_at: string;
};

defineProps<{
    messages: ContactMessage[];
}>();

function markAsRead(id: number) {
    router.patch(`/inbox/${id}/read`);
}
</script>

<template>
    <Head title="Contact Inbox" />

    <main class="space-y-6 p-6">
        <h1 class="text-2xl font-semibold">Contact Inbox</h1>

        <p v-if="messages.length === 0">No messages yet.</p>

        <article
            v-for="item in messages"
            :key="item.id"
            class="space-y-3 rounded-lg bg-white p-6 text-gray-900"
        >
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-lg font-semibold">{{ item.name }}</h2>
                <span>{{ item.is_read ? 'Read' : 'Unread' }}</span>
            </div>

            <a :href="`mailto:${item.email}`" class="text-blue-700 underline">
                {{ item.email }}
            </a>

            <p class="whitespace-pre-wrap">{{ item.message }}</p>

            <p class="text-sm text-gray-600">
                {{ new Date(item.created_at).toLocaleString() }}
            </p>

            <button
                v-if="!item.is_read"
                type="button"
                class="rounded bg-gray-800 px-4 py-2 text-white"
                @click="markAsRead(item.id)"
            >
                Mark as read
            </button>
        </article>
    </main>
</template>

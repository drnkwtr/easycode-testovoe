<script setup lang="ts">
withDefaults(
    defineProps<{
        loading?: boolean;
        error?: string | null;
        empty?: boolean;
        emptyText?: string;
        loadingText?: string;
    }>(),
    {
        loading: false,
        error: null,
        empty: false,
        emptyText: 'Пусто',
        loadingText: 'Загружаем…',
    },
);

defineEmits<{ retry: [] }>();
</script>

<template>
    <div v-if="loading" class="flex items-center justify-center gap-3 p-8 text-sm text-neutral-500">
        <span class="size-4 animate-spin rounded-full border-2 border-neutral-300 border-t-neutral-600"></span>
        {{ loadingText }}
    </div>

    <div v-else-if="error" class="flex flex-col items-center gap-3 p-8 text-center">
        <p class="text-sm text-severity-high">{{ error }}</p>
        <button
            type="button"
            class="rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-sm font-medium text-neutral-700 hover:bg-neutral-50"
            @click="$emit('retry')"
        >
            Повторить
        </button>
    </div>

    <p v-else-if="empty" class="p-8 text-center text-sm text-neutral-500">{{ emptyText }}</p>

    <slot v-else />
</template>

<script setup lang="ts">
import OutcomeBadge from './OutcomeBadge.vue';
import SeverityBadge from './SeverityBadge.vue';
import StateBlock from './StateBlock.vue';
import { formatDateTime } from '../support/format';
import { maxSeverity } from '../support/events';
import type { Dialog, PaginationMeta } from '../types/api';

defineProps<{
    dialogs: Dialog[];
    meta: PaginationMeta | null;
    selectedId: number | null;
    loading: boolean;
    error: string | null;
    showManager: boolean;
}>();

defineEmits<{ select: [id: number]; page: [page: number]; retry: [] }>();
</script>

<template>
    <section class="flex min-h-0 flex-col rounded-xl border border-neutral-200 bg-white">
        <header class="flex items-baseline justify-between border-b border-neutral-200 px-4 py-3">
            <h2 class="text-sm font-semibold">Диалоги</h2>
            <span v-if="meta" class="text-xs text-neutral-500">всего {{ meta.total_count }}</span>
        </header>

        <StateBlock
            :loading="loading"
            :error="error"
            :empty="dialogs.length === 0"
            empty-text="Диалогов пока нет."
            @retry="$emit('retry')"
        >
            <ul class="min-h-0 flex-1 divide-y divide-neutral-100 overflow-y-auto">
                <li v-for="dialog in dialogs" :key="dialog.id">
                    <button
                        type="button"
                        class="w-full px-4 py-3 text-left transition-colors hover:bg-neutral-50"
                        :class="dialog.id === selectedId ? 'bg-neutral-50 ring-1 ring-inset ring-neutral-900/10' : ''"
                        @click="$emit('select', dialog.id)"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-sm font-medium">{{ dialog.client?.name ?? `Диалог №${dialog.id}` }}</span>
                            <OutcomeBadge :outcome="dialog.outcome" />
                        </div>

                        <p v-if="showManager && dialog.manager" class="mt-0.5 text-xs text-neutral-500">
                            Менеджер: {{ dialog.manager.firstname }} {{ dialog.manager.lastname }}
                        </p>

                        <div class="mt-2 flex items-center gap-2 text-xs text-neutral-500">
                            <span>{{ formatDateTime(dialog.last_message_at) }}</span>
                            <span>·</span>
                            <span>{{ dialog.messages_count }} сообщ.</span>
                            <SeverityBadge
                                v-if="maxSeverity(dialog.events)"
                                class="ml-auto"
                                :severity="maxSeverity(dialog.events)!"
                                :count="dialog.events?.length ?? null"
                            />
                            <span v-else-if="dialog.analyzed_at" class="ml-auto text-emerald-700">без замечаний</span>
                        </div>
                    </button>
                </li>
            </ul>

            <footer
                v-if="meta && meta.page_count > 1"
                class="flex items-center justify-between border-t border-neutral-200 px-4 py-2 text-xs"
            >
                <button
                    type="button"
                    class="rounded-lg px-2 py-1 font-medium text-neutral-700 hover:bg-neutral-100 disabled:opacity-40"
                    :disabled="meta.current_page <= 1"
                    @click="$emit('page', meta.current_page - 1)"
                >
                    ← Назад
                </button>
                <span class="text-neutral-500">Страница {{ meta.current_page }} из {{ meta.page_count }}</span>
                <button
                    type="button"
                    class="rounded-lg px-2 py-1 font-medium text-neutral-700 hover:bg-neutral-100 disabled:opacity-40"
                    :disabled="meta.current_page >= meta.page_count"
                    @click="$emit('page', meta.current_page + 1)"
                >
                    Вперёд →
                </button>
            </footer>
        </StateBlock>
    </section>
</template>

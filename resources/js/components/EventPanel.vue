<script setup lang="ts">
import { computed } from 'vue';
import EventCard from './EventCard.vue';
import { sortBySeverity } from '../support/events';
import { formatDateTime } from '../support/format';
import type { DialogEvent } from '../types/api';

const props = defineProps<{
    events: DialogEvent[];
    analyzedAt: string | null;
    activeEventId: number | null;
    canAnalyze: boolean;
    analyzing: boolean;
}>();

defineEmits<{ analyze: []; select: [event: DialogEvent] }>();

const sorted = computed(() => sortBySeverity(props.events));
</script>

<template>
    <aside class="flex min-h-0 flex-col rounded-xl border border-neutral-200 bg-neutral-50">
        <header class="flex items-center justify-between gap-2 border-b border-neutral-200 px-4 py-3">
            <div class="min-w-0">
                <h2 class="text-sm font-semibold whitespace-nowrap">
                    {{ events.length ? `События · ${events.length}` : 'Событий не найдено' }}
                </h2>
                <p class="text-xs text-neutral-500">
                    {{ analyzedAt ? `Анализ: ${formatDateTime(analyzedAt)}` : 'Диалог ещё не анализировали' }}
                </p>
            </div>

            <button
                v-if="canAnalyze"
                type="button"
                :disabled="analyzing"
                class="rounded-lg border border-neutral-300 bg-white px-3 py-1.5 text-xs font-medium text-neutral-700 hover:bg-neutral-100 disabled:opacity-60"
                @click="$emit('analyze')"
            >
                {{ analyzing ? 'Анализируем…' : 'Переанализировать' }}
            </button>
        </header>

        <div v-if="events.length" class="min-h-0 flex-1 space-y-2 overflow-y-auto p-3">
            <EventCard
                v-for="event in sorted"
                :key="event.id"
                :event="event"
                :active="event.id === activeEventId"
                @select="$emit('select', $event)"
            />
        </div>

        <p v-else class="p-6 text-center text-sm text-neutral-500">
            По этому диалогу замечаний нет — ни одно включённое правило не сработало.
        </p>
    </aside>
</template>

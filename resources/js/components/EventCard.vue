<script setup lang="ts">
import { computed } from 'vue';
import SeverityBadge from './SeverityBadge.vue';
import { describeDetail } from '../support/labels';
import type { DialogEvent } from '../types/api';

const props = defineProps<{ event: DialogEvent; active: boolean }>();

defineEmits<{ select: [event: DialogEvent] }>();

const details = computed(() =>
    Object.entries(props.event.details).map(([key, value]) => ({ key, ...describeDetail(key, value) })),
);

const evidenceCount = computed(() => props.event.message_ids?.length ?? 0);
</script>

<template>
    <article
        class="rounded-xl border bg-white p-3 transition-colors"
        :class="active ? 'border-neutral-900' : 'border-neutral-200'"
    >
        <div class="flex items-start justify-between gap-2">
            <SeverityBadge :severity="event.severity" />
            <code class="text-[11px] text-neutral-400">{{ event.rule_code }}</code>
        </div>

        <p class="mt-2 text-sm font-medium">{{ event.title }}</p>

        <dl v-if="details.length" class="mt-2 grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-xs">
            <template v-for="detail in details" :key="detail.key">
                <dt class="text-neutral-500">{{ detail.label }}</dt>
                <dd class="text-neutral-800">{{ detail.value }}</dd>
            </template>
        </dl>

        <button
            v-if="evidenceCount"
            type="button"
            class="mt-3 text-xs font-medium text-severity-low hover:underline"
            @click="$emit('select', event)"
        >
            {{ active ? 'Скрыть подсветку' : `Показать сообщения (${evidenceCount})` }}
        </button>
    </article>
</template>

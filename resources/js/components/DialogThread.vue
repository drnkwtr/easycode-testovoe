<script setup lang="ts">
import { nextTick, ref, watch } from 'vue';
import { formatDate, formatDuration, formatTime } from '../support/format';
import type { Message } from '../types/api';

const props = defineProps<{ messages: Message[]; highlighted: number[] }>();

const container = ref<HTMLElement | null>(null);

function isHighlighted(message: Message): boolean {
    return props.highlighted.includes(message.id);
}

function showDate(index: number): boolean {
    const current = props.messages[index];
    const previous = index > 0 ? props.messages[index - 1] : null;

    if (!current) {
        return false;
    }

    return !previous || new Date(current.sent_at).toDateString() !== new Date(previous.sent_at).toDateString();
}

watch(
    () => props.highlighted,
    async (ids) => {
        const first = ids[0];

        if (first === undefined) {
            return;
        }

        await nextTick();
        container.value
            ?.querySelector<HTMLElement>(`[data-message="${first}"]`)
            ?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    },
);
</script>

<template>
    <div ref="container" class="min-h-0 flex-1 space-y-3 overflow-y-auto p-4">
        <template v-for="(message, index) in messages" :key="message.id">
            <p v-if="showDate(index)" class="pt-2 text-center text-xs text-neutral-400">
                {{ formatDate(message.sent_at) }}
            </p>

            <p
                v-if="message.sender === 'system'"
                :data-message="message.id"
                class="text-center text-xs text-neutral-400"
            >
                {{ message.body }}
            </p>

            <div
                v-else
                :data-message="message.id"
                class="flex"
                :class="message.sender === 'manager' ? 'justify-end' : 'justify-start'"
            >
                <div class="max-w-[80%]">
                    <div
                        class="rounded-2xl px-3.5 py-2 text-sm whitespace-pre-line transition-shadow"
                        :class="[
                            message.sender === 'manager'
                                ? 'bg-neutral-900 text-white'
                                : 'border border-neutral-200 bg-white text-neutral-900',
                            isHighlighted(message) ? 'ring-2 ring-amber-400 ring-offset-2' : '',
                        ]"
                    >
                        {{ message.body }}
                    </div>

                    <p
                        class="mt-1 flex gap-2 px-1 text-[11px] text-neutral-400"
                        :class="message.sender === 'manager' ? 'justify-end' : ''"
                    >
                        <span>№{{ message.position }}</span>
                        <span>{{ formatTime(message.sent_at) }}</span>
                        <span v-if="message.response_time_seconds !== null">
                            ответ через {{ formatDuration(message.response_time_seconds) }}
                        </span>
                    </p>
                </div>
            </div>
        </template>
    </div>
</template>

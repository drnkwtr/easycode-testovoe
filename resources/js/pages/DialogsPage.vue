<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import DialogList from '../components/DialogList.vue';
import DialogThread from '../components/DialogThread.vue';
import EventPanel from '../components/EventPanel.vue';
import OutcomeBadge from '../components/OutcomeBadge.vue';
import StateBlock from '../components/StateBlock.vue';
import { useAcl } from '../composables/useAcl';
import { useDialogs } from '../composables/useDialogs';
import { formatDateTime } from '../support/format';
import type { DialogEvent } from '../types/api';

const route = useRoute();
const router = useRouter();
const { isAdmin, canAnalyze } = useAcl();

const {
    dialogs,
    meta,
    listLoading,
    listError,
    dialog,
    dialogLoading,
    dialogError,
    analyzing,
    loadList,
    loadDialog,
    analyze,
} = useDialogs();

const activeEvent = ref<DialogEvent | null>(null);

const selectedId = computed(() => {
    const id = route.params.id;

    return typeof id === 'string' && id !== '' ? Number(id) : null;
});

const highlighted = computed(() => activeEvent.value?.message_ids ?? []);

watch(
    selectedId,
    async (id) => {
        activeEvent.value = null;

        if (id === null) {
            dialog.value = null;

            return;
        }

        await loadDialog(id);
    },
    { immediate: true },
);

onMounted(() => loadList());

function select(id: number): void {
    if (id !== selectedId.value) {
        void router.push({ name: 'dialogs', params: { id } });
    }
}

function toggleEvent(event: DialogEvent): void {
    activeEvent.value = activeEvent.value?.id === event.id ? null : event;
}

async function runAnalyze(): Promise<void> {
    activeEvent.value = null;

    await analyze();
}
</script>

<template>
    <div class="grid min-h-0 flex-1 grid-cols-1 gap-4 lg:grid-cols-[22rem_minmax(0,1fr)]">
        <DialogList
            :dialogs="dialogs"
            :meta="meta"
            :selected-id="selectedId"
            :loading="listLoading"
            :error="listError"
            :show-manager="isAdmin"
            @select="select"
            @page="loadList"
            @retry="loadList(meta?.current_page ?? 1)"
        />

        <section class="flex min-h-0 flex-col">
            <div
                v-if="selectedId === null || dialogLoading || (dialogError && !dialog)"
                class="flex min-h-0 flex-1 items-center justify-center rounded-xl border border-neutral-200 bg-white"
            >
                <StateBlock
                    :loading="dialogLoading"
                    :error="dialogError"
                    :empty="selectedId === null"
                    empty-text="Выберите диалог слева, чтобы посмотреть переписку и замечания."
                    loading-text="Загружаем диалог…"
                    @retry="selectedId && loadDialog(selectedId)"
                />
            </div>

            <template v-else-if="dialog">
                <header class="rounded-xl border border-neutral-200 bg-white px-4 py-3">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <h1 class="text-base font-semibold">{{ dialog.client?.name ?? `Диалог №${dialog.id}` }}</h1>
                        <OutcomeBadge :outcome="dialog.outcome" />
                        <span class="text-xs text-neutral-500">
                            {{ formatDateTime(dialog.started_at) }} — {{ formatDateTime(dialog.last_message_at) }}
                        </span>
                    </div>

                    <p class="mt-1 text-xs text-neutral-500">
                        <template v-if="dialog.manager">
                            Менеджер: {{ dialog.manager.firstname }} {{ dialog.manager.lastname }} ·
                        </template>
                        {{ dialog.messages_count }} сообщений
                        <template v-if="dialog.client?.phone"> · {{ dialog.client.phone }}</template>
                        <template v-if="dialog.client?.email"> · {{ dialog.client.email }}</template>
                    </p>

                    <p v-if="dialogError" class="mt-2 text-xs text-severity-high">{{ dialogError }}</p>
                </header>

                <div class="mt-4 grid min-h-0 flex-1 grid-cols-1 gap-4 xl:grid-cols-[minmax(0,1fr)_24rem]">
                    <div class="flex min-h-0 flex-col rounded-xl border border-neutral-200 bg-white">
                        <DialogThread :messages="dialog.messages ?? []" :highlighted="highlighted" />
                    </div>

                    <EventPanel
                        :events="dialog.events ?? []"
                        :analyzed-at="dialog.analyzed_at"
                        :active-event-id="activeEvent?.id ?? null"
                        :can-analyze="canAnalyze"
                        :analyzing="analyzing"
                        @analyze="runAnalyze"
                        @select="toggleEvent"
                    />
                </div>
            </template>
        </section>
    </div>
</template>

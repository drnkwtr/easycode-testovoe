<script setup lang="ts">
import { onMounted, ref } from 'vue';
import RuleFormModal from '../components/RuleFormModal.vue';
import RuleTable from '../components/RuleTable.vue';
import StateBlock from '../components/StateBlock.vue';
import type { RulePayload } from '../api/rules';
import { useAcl } from '../composables/useAcl';
import { useRules } from '../composables/useRules';
import type { Rule } from '../types/api';

const { canEditRules } = useAcl();
const { rules, handlers, loading, error, pending, load, create, update, toggle, remove } = useRules();

const editing = ref<Rule | null>(null);
const modalOpen = ref(false);

onMounted(load);

function openCreate(): void {
    editing.value = null;
    modalOpen.value = true;
}

function openEdit(rule: Rule): void {
    editing.value = rule;
    modalOpen.value = true;
}

async function save(payload: RulePayload): Promise<void> {
    const rule = editing.value;

    if (rule) {
        await update(rule.id, {
            name: payload.name,
            description: payload.description,
            severity: payload.severity,
            is_enabled: payload.is_enabled,
            sort_order: payload.sort_order,
            config: payload.config,
        });

        return;
    }

    await create(payload);
}

async function confirmRemove(rule: Rule): Promise<void> {
    if (window.confirm(`Удалить правило «${rule.name}»? Найденные им события останутся в диалогах.`)) {
        await remove(rule);
    }
}
</script>

<template>
    <section class="flex min-h-0 flex-col rounded-xl border border-neutral-200 bg-white">
        <header class="flex items-center justify-between gap-4 border-b border-neutral-200 px-4 py-3">
            <div>
                <h1 class="text-sm font-semibold">Правила анализа</h1>
                <p class="text-xs text-neutral-500">
                    Правило — это строка в базе поверх обработчика в коде: параметры и критичность меняются без
                    деплоя.
                </p>
            </div>

            <button
                v-if="canEditRules"
                type="button"
                class="rounded-lg bg-neutral-900 px-3 py-2 text-sm font-medium text-white hover:bg-neutral-800"
                @click="openCreate"
            >
                Новое правило
            </button>
        </header>

        <StateBlock
            :loading="loading"
            :error="rules.length === 0 ? error : null"
            :empty="rules.length === 0"
            empty-text="Правил пока нет."
            loading-text="Загружаем правила…"
            @retry="load"
        >
            <div class="min-h-0 flex-1 overflow-y-auto">
                <p v-if="error" class="border-b border-red-100 bg-red-50 px-4 py-2 text-xs text-severity-high">
                    {{ error }}
                </p>

                <RuleTable
                    :rules="rules"
                    :handlers="handlers"
                    :pending="pending"
                    :can-edit="canEditRules"
                    @toggle="toggle"
                    @edit="openEdit"
                    @remove="confirmRemove"
                />
            </div>
        </StateBlock>

        <RuleFormModal
            v-if="modalOpen"
            :rule="editing"
            :handlers="handlers"
            :save="save"
            @close="modalOpen = false"
        />
    </section>
</template>

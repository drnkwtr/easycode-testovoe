<script setup lang="ts">
import SeverityBadge from './SeverityBadge.vue';
import ToggleSwitch from './ToggleSwitch.vue';
import type { Rule, RuleHandler } from '../types/api';

const props = defineProps<{
    rules: Rule[];
    handlers: RuleHandler[];
    pending: number[];
    canEdit: boolean;
}>();

defineEmits<{ toggle: [rule: Rule]; edit: [rule: Rule]; remove: [rule: Rule] }>();

function configSummary(rule: Rule): string {
    const schema = props.handlers.find((handler) => handler.handler === rule.handler)?.config_schema ?? [];

    return schema
        .map((field) => {
            const value = rule.config[field.key];

            return `${field.label}: ${Array.isArray(value) ? value.join(', ') || '—' : value}`;
        })
        .join(' · ');
}
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-neutral-200 text-xs text-neutral-500">
                <tr>
                    <th class="w-[26rem] px-4 py-2 font-medium">Правило</th>
                    <th class="px-4 py-2 font-medium">Обработчик</th>
                    <th class="px-4 py-2 font-medium">Критичность</th>
                    <th class="px-4 py-2 font-medium">Параметры</th>
                    <th class="px-4 py-2 font-medium">Включено</th>
                    <th v-if="canEdit" class="px-4 py-2"></th>
                </tr>
            </thead>

            <tbody class="divide-y divide-neutral-100">
                <tr v-for="rule in rules" :key="rule.id" :class="rule.is_enabled ? '' : 'opacity-60'">
                    <td class="px-4 py-3 align-top">
                        <p class="font-medium">{{ rule.name }}</p>
                        <code class="text-[11px] text-neutral-400">{{ rule.code }}</code>
                        <p v-if="rule.description" class="mt-1 text-xs text-neutral-500">
                            {{ rule.description }}
                        </p>
                    </td>

                    <td class="px-4 py-3 align-top">
                        <code class="text-xs text-neutral-600">{{ rule.handler }}</code>
                    </td>

                    <td class="px-4 py-3 align-top">
                        <SeverityBadge :severity="rule.severity" />
                    </td>

                    <td class="px-4 py-3 align-top text-xs text-neutral-600">
                        <p class="line-clamp-3" :title="configSummary(rule)">{{ configSummary(rule) || '—' }}</p>
                    </td>

                    <td class="px-4 py-3 align-top">
                        <ToggleSwitch
                            :model-value="rule.is_enabled"
                            :disabled="!canEdit || pending.includes(rule.id)"
                            :label="`Правило ${rule.name}`"
                            @update:model-value="$emit('toggle', rule)"
                        />
                    </td>

                    <td v-if="canEdit" class="px-4 py-3 text-right align-top whitespace-nowrap">
                        <button
                            type="button"
                            class="rounded-lg px-2 py-1 text-xs font-medium text-neutral-700 hover:bg-neutral-100"
                            @click="$emit('edit', rule)"
                        >
                            Изменить
                        </button>
                        <button
                            type="button"
                            :disabled="pending.includes(rule.id)"
                            class="rounded-lg px-2 py-1 text-xs font-medium text-severity-high hover:bg-red-50 disabled:opacity-50"
                            @click="$emit('remove', rule)"
                        >
                            Удалить
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

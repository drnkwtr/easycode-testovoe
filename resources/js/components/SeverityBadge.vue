<script setup lang="ts">
import { computed } from 'vue';
import type { Severity } from '../types/api';
import { SEVERITY_LABELS } from '../support/labels';

const props = withDefaults(defineProps<{ severity: Severity; count?: number | null }>(), {
    count: null,
});

const STYLES: Record<Severity, string> = {
    high: 'bg-red-50 text-severity-high ring-red-200',
    medium: 'bg-amber-50 text-severity-medium ring-amber-200',
    low: 'bg-blue-50 text-severity-low ring-blue-200',
};

const style = computed(() => STYLES[props.severity]);
const label = computed(() => SEVERITY_LABELS[props.severity]);
</script>

<template>
    <span
        :class="style"
        class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset"
    >
        <span class="size-1.5 rounded-full bg-current"></span>
        {{ label }}
        <template v-if="count !== null">· {{ count }}</template>
    </span>
</template>

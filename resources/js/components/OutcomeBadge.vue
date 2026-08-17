<script setup lang="ts">
import { computed } from 'vue';
import type { Outcome } from '../types/api';
import { OUTCOME_LABELS } from '../support/labels';

const props = defineProps<{ outcome: Outcome }>();

const STYLES: Record<Outcome, string> = {
    purchased: 'bg-emerald-50 text-emerald-700 ring-emerald-200',
    not_purchased: 'bg-neutral-100 text-neutral-600 ring-neutral-200',
    in_progress: 'bg-sky-50 text-sky-700 ring-sky-200',
};

const style = computed(() => STYLES[props.outcome]);
const label = computed(() => OUTCOME_LABELS[props.outcome]);
</script>

<template>
    <span :class="style" class="rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset">
        {{ label }}
    </span>
</template>

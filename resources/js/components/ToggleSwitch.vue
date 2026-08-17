<script setup lang="ts">
const props = withDefaults(defineProps<{ modelValue: boolean; disabled?: boolean; label?: string }>(), {
    disabled: false,
    label: '',
});

const emit = defineEmits<{ 'update:modelValue': [value: boolean] }>();

function toggle(): void {
    if (!props.disabled) {
        emit('update:modelValue', !props.modelValue);
    }
}
</script>

<template>
    <button
        type="button"
        role="switch"
        :aria-checked="modelValue"
        :aria-label="label || undefined"
        :disabled="disabled"
        class="relative inline-flex h-5 w-9 shrink-0 items-center rounded-full transition-colors disabled:opacity-50"
        :class="modelValue ? 'bg-emerald-600' : 'bg-neutral-300'"
        @click="toggle"
    >
        <span
            class="inline-block size-4 rounded-full bg-white transition-transform"
            :class="modelValue ? 'translate-x-4.5' : 'translate-x-0.5'"
        ></span>
    </button>
</template>

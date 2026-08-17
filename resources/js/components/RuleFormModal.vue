<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, reactive, ref, watch } from 'vue';
import ToggleSwitch from './ToggleSwitch.vue';
import { ApiError } from '../api/client';
import type { RulePayload } from '../api/rules';
import { SEVERITY_LABELS } from '../support/labels';
import type { ConfigField, Rule, RuleHandler, Severity } from '../types/api';

const props = defineProps<{
    rule: Rule | null;
    handlers: RuleHandler[];
    save: (payload: RulePayload) => Promise<void>;
}>();

const emit = defineEmits<{ close: [] }>();

const SEVERITIES: Severity[] = ['low', 'medium', 'high'];

const form = reactive({
    code: '',
    name: '',
    description: '',
    handler: '',
    severity: 'medium' as Severity,
    is_enabled: true,
    sort_order: 0,
});

const config = reactive<Record<string, string>>({});
const saving = ref(false);
const fieldErrors = ref<Record<string, string[]>>({});
const formError = ref<string | null>(null);

const isEdit = computed(() => props.rule !== null);

const schema = computed<ConfigField[]>(
    () => props.handlers.find((handler) => handler.handler === form.handler)?.config_schema ?? [],
);

function fillConfig(source: Record<string, unknown>): void {
    for (const key of Object.keys(config)) {
        delete config[key];
    }

    for (const field of schema.value) {
        const value = source[field.key] ?? field.default;

        config[field.key] = Array.isArray(value) ? value.join('\n') : String(value ?? '');
    }
}

function parseConfig(): Record<string, unknown> {
    const result: Record<string, unknown> = {};

    for (const field of schema.value) {
        const value = config[field.key] ?? '';

        result[field.key] =
            field.type === 'integer'
                ? Number(value)
                : field.type === 'list'
                  ? value
                        .split('\n')
                        .map((item) => item.trim())
                        .filter(Boolean)
                  : value;
    }

    return result;
}

function close(): void {
    emit('close');
}

function onKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape') {
        close();
    }
}

async function submit(): Promise<void> {
    saving.value = true;
    fieldErrors.value = {};
    formError.value = null;

    try {
        await props.save({
            code: form.code,
            name: form.name,
            description: form.description === '' ? null : form.description,
            handler: form.handler,
            severity: form.severity,
            is_enabled: form.is_enabled,
            sort_order: Number(form.sort_order),
            config: parseConfig(),
        });

        close();
    } catch (error) {
        if (error instanceof ApiError && error.payload.errors) {
            fieldErrors.value = error.payload.errors;
        } else {
            formError.value = error instanceof ApiError ? error.message : 'Не удалось сохранить правило.';
        }
    } finally {
        saving.value = false;
    }
}

watch(
    () => form.handler,
    () => {
        if (!isEdit.value) {
            fillConfig({});
        }
    },
);

onMounted(() => {
    const rule = props.rule;

    if (rule) {
        Object.assign(form, {
            code: rule.code,
            name: rule.name,
            description: rule.description ?? '',
            handler: rule.handler,
            severity: rule.severity,
            is_enabled: rule.is_enabled,
            sort_order: rule.sort_order,
        });
        fillConfig(rule.config);
    } else {
        form.handler = props.handlers[0]?.handler ?? '';
        fillConfig({});
    }

    window.addEventListener('keydown', onKeydown);
});

onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));
</script>

<template>
    <Teleport to="body">
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-neutral-900/40 p-4">
            <div class="absolute inset-0" @click="close"></div>

            <form
                class="relative my-8 w-full max-w-lg space-y-4 rounded-xl border border-neutral-200 bg-white p-6"
                @submit.prevent="submit"
            >
                <header class="flex items-start justify-between gap-4">
                    <h2 class="text-base font-semibold">{{ isEdit ? 'Редактирование правила' : 'Новое правило' }}</h2>
                    <button
                        type="button"
                        class="rounded-lg px-2 text-lg leading-none text-neutral-400 hover:text-neutral-700"
                        aria-label="Закрыть"
                        @click="close"
                    >
                        ×
                    </button>
                </header>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="rule-code" class="block text-sm font-medium text-neutral-700">Код</label>
                        <input
                            id="rule-code"
                            v-model="form.code"
                            :disabled="isEdit"
                            required
                            placeholder="delivery_questions"
                            class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 font-mono text-sm outline-none focus:border-neutral-900 disabled:bg-neutral-100 disabled:text-neutral-500"
                        />
                        <p v-for="error in fieldErrors.code" :key="error" class="mt-1 text-xs text-severity-high">
                            {{ error }}
                        </p>
                    </div>

                    <div>
                        <label for="rule-handler" class="block text-sm font-medium text-neutral-700">Обработчик</label>
                        <select
                            id="rule-handler"
                            v-model="form.handler"
                            :disabled="isEdit"
                            class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900 disabled:bg-neutral-100 disabled:text-neutral-500"
                        >
                            <option v-for="handler in handlers" :key="handler.handler" :value="handler.handler">
                                {{ handler.handler }}
                            </option>
                        </select>
                        <p v-for="error in fieldErrors.handler" :key="error" class="mt-1 text-xs text-severity-high">
                            {{ error }}
                        </p>
                    </div>
                </div>

                <div>
                    <label for="rule-name" class="block text-sm font-medium text-neutral-700">Название</label>
                    <input
                        id="rule-name"
                        v-model="form.name"
                        required
                        class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900"
                    />
                    <p v-for="error in fieldErrors.name" :key="error" class="mt-1 text-xs text-severity-high">
                        {{ error }}
                    </p>
                </div>

                <div>
                    <label for="rule-description" class="block text-sm font-medium text-neutral-700">Описание</label>
                    <textarea
                        id="rule-description"
                        v-model="form.description"
                        rows="3"
                        class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900"
                    ></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="rule-severity" class="block text-sm font-medium text-neutral-700">
                            Критичность
                        </label>
                        <select
                            id="rule-severity"
                            v-model="form.severity"
                            class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900"
                        >
                            <option v-for="severity in SEVERITIES" :key="severity" :value="severity">
                                {{ SEVERITY_LABELS[severity] }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="rule-sort" class="block text-sm font-medium text-neutral-700">Порядок</label>
                        <input
                            id="rule-sort"
                            v-model="form.sort_order"
                            type="number"
                            min="0"
                            class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900"
                        />
                    </div>
                </div>

                <div v-if="schema.length" class="space-y-3 rounded-lg bg-neutral-50 p-3">
                    <p class="text-xs font-medium tracking-wide text-neutral-500 uppercase">Параметры обработчика</p>

                    <div v-for="field in schema" :key="field.key">
                        <label :for="`config-${field.key}`" class="block text-sm font-medium text-neutral-700">
                            {{ field.label }}
                        </label>

                        <select
                            v-if="field.type === 'select'"
                            :id="`config-${field.key}`"
                            v-model="config[field.key]"
                            class="mt-1 w-full rounded-lg border border-neutral-300 bg-white px-3 py-2 text-sm outline-none focus:border-neutral-900"
                        >
                            <option v-for="option in field.options ?? []" :key="option" :value="option">
                                {{ option }}
                            </option>
                        </select>

                        <textarea
                            v-else-if="field.type === 'list'"
                            :id="`config-${field.key}`"
                            v-model="config[field.key]"
                            rows="3"
                            placeholder="По одному значению в строке"
                            class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900"
                        ></textarea>

                        <input
                            v-else
                            :id="`config-${field.key}`"
                            v-model="config[field.key]"
                            type="number"
                            :min="field.min ?? 0"
                            class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900"
                        />
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <ToggleSwitch v-model="form.is_enabled" label="Правило включено" />
                    <span class="text-sm text-neutral-700">Правило включено</span>
                </div>

                <p v-if="formError" class="text-sm text-severity-high">{{ formError }}</p>

                <footer class="flex justify-end gap-2 pt-2">
                    <button
                        type="button"
                        class="rounded-lg border border-neutral-300 px-3 py-2 text-sm font-medium text-neutral-700 hover:bg-neutral-50"
                        @click="close"
                    >
                        Отмена
                    </button>
                    <button
                        type="submit"
                        :disabled="saving"
                        class="rounded-lg bg-neutral-900 px-3 py-2 text-sm font-medium text-white hover:bg-neutral-800 disabled:opacity-60"
                    >
                        {{ saving ? 'Сохраняем…' : 'Сохранить' }}
                    </button>
                </footer>
            </form>
        </div>
    </Teleport>
</template>

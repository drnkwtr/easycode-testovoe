import { ref } from 'vue';
import { ApiError } from '../api/client';
import { rulesApi, type RulePatch, type RulePayload } from '../api/rules';
import type { Rule, RuleHandler } from '../types/api';

function message(error: unknown): string {
    return error instanceof ApiError ? error.message : 'Не удалось загрузить данные.';
}

export function useRules() {
    const rules = ref<Rule[]>([]);
    const handlers = ref<RuleHandler[]>([]);
    const loading = ref(false);
    const error = ref<string | null>(null);
    const pending = ref<number[]>([]);

    async function load(): Promise<void> {
        loading.value = true;
        error.value = null;

        try {
            const [list, registry] = await Promise.all([rulesApi.index(), rulesApi.handlers()]);

            rules.value = list.data;
            handlers.value = registry.data;
        } catch (cause) {
            error.value = message(cause);
        } finally {
            loading.value = false;
        }
    }

    function replace(saved: Rule): void {
        const index = rules.value.findIndex((rule) => rule.id === saved.id);

        if (index === -1) {
            rules.value = [...rules.value, saved];

            return;
        }

        rules.value[index] = saved;
    }

    async function update(id: number, patch: RulePatch): Promise<Rule> {
        pending.value = [...pending.value, id];

        try {
            const saved = await rulesApi.update(id, patch);
            replace(saved);

            return saved;
        } finally {
            pending.value = pending.value.filter((item) => item !== id);
        }
    }

    async function toggle(rule: Rule): Promise<void> {
        try {
            await update(rule.id, { is_enabled: !rule.is_enabled });
        } catch (cause) {
            error.value = message(cause);
        }
    }

    async function create(payload: RulePayload): Promise<Rule> {
        const saved = await rulesApi.store(payload);
        replace(saved);

        return saved;
    }

    async function remove(rule: Rule): Promise<void> {
        pending.value = [...pending.value, rule.id];

        try {
            await rulesApi.destroy(rule.id);
            rules.value = rules.value.filter((item) => item.id !== rule.id);
        } catch (cause) {
            error.value = message(cause);
        } finally {
            pending.value = pending.value.filter((item) => item !== rule.id);
        }
    }

    function handlerFor(handler: string): RuleHandler | null {
        return handlers.value.find((item) => item.handler === handler) ?? null;
    }

    return {
        rules,
        handlers,
        loading,
        error,
        pending,
        load,
        create,
        update,
        toggle,
        remove,
        handlerFor,
    };
}

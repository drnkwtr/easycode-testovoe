<script setup lang="ts">
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { ApiError } from '../api/client';
import { useAuth } from '../composables/useAuth';

const route = useRoute();
const router = useRouter();
const { login } = useAuth();

const email = ref('admin@easycode.test');
const password = ref('');
const submitting = ref(false);
const fieldErrors = ref<Record<string, string[]>>({});
const formError = ref<string | null>(null);

async function submit(): Promise<void> {
    submitting.value = true;
    fieldErrors.value = {};
    formError.value = null;

    try {
        await login({ email: email.value, password: password.value });

        const redirect = route.query.redirect;
        await router.replace(typeof redirect === 'string' ? redirect : { name: 'dialogs' });
    } catch (error) {
        if (error instanceof ApiError && error.payload.errors) {
            fieldErrors.value = error.payload.errors;
        } else {
            formError.value = error instanceof ApiError ? error.message : 'Не удалось войти.';
        }
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div class="flex h-full items-center justify-center p-4">
        <div class="w-full max-w-sm">
            <h1 class="text-xl font-semibold tracking-tight">Анализ диалогов</h1>
            <p class="mt-1 text-sm text-neutral-500">Войдите, чтобы посмотреть переписки и замечания.</p>

            <form class="mt-6 space-y-4 rounded-xl border border-neutral-200 bg-white p-6" @submit.prevent="submit">
                <div>
                    <label for="email" class="block text-sm font-medium text-neutral-700">E-mail</label>
                    <input
                        id="email"
                        v-model="email"
                        type="email"
                        autocomplete="username"
                        required
                        class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900"
                    />
                    <p v-for="error in fieldErrors.email" :key="error" class="mt-1 text-xs text-severity-high">
                        {{ error }}
                    </p>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-neutral-700">Пароль</label>
                    <input
                        id="password"
                        v-model="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="mt-1 w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:border-neutral-900"
                    />
                    <p v-for="error in fieldErrors.password" :key="error" class="mt-1 text-xs text-severity-high">
                        {{ error }}
                    </p>
                </div>

                <p v-if="formError" class="text-sm text-severity-high">{{ formError }}</p>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full rounded-lg bg-neutral-900 px-3 py-2 text-sm font-medium text-white hover:bg-neutral-800 disabled:opacity-60"
                >
                    {{ submitting ? 'Входим…' : 'Войти' }}
                </button>
            </form>

            <p class="mt-4 text-center text-xs text-neutral-500">
                Демо-доступы: <span class="font-mono">admin@easycode.test</span> ·
                <span class="font-mono">ivanov@easycode.test</span>, пароль <span class="font-mono">password</span>
            </p>
        </div>
    </div>
</template>

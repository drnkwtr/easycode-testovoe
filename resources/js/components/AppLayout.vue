<script setup lang="ts">
import { computed } from 'vue';
import { RouterLink, RouterView, useRouter } from 'vue-router';
import { useAuth } from '../composables/useAuth';

const router = useRouter();
const { user, fullName, logout } = useAuth();

const roleLabel = computed(() => (user.value?.role?.name === 'admin' ? 'Администратор' : 'Менеджер'));

function navClass(active: boolean): string {
    return active
        ? 'rounded-lg bg-neutral-900 px-3 py-1.5 text-sm font-medium text-white'
        : 'rounded-lg px-3 py-1.5 text-sm font-medium text-neutral-600 hover:bg-neutral-100';
}

async function signOut(): Promise<void> {
    await logout();
    await router.replace({ name: 'login' });
}
</script>

<template>
    <div class="flex h-full flex-col">
        <header class="border-b border-neutral-200 bg-white">
            <div class="mx-auto flex h-14 max-w-7xl items-center gap-6 px-4">
                <span class="text-sm font-semibold tracking-tight">Анализ диалогов</span>

                <nav class="flex items-center gap-1">
                    <RouterLink v-slot="{ href, isActive, navigate }" :to="{ name: 'dialogs' }" custom>
                        <a :href="href" :class="navClass(isActive)" @click="navigate">Диалоги</a>
                    </RouterLink>
                    <RouterLink v-slot="{ href, isActive, navigate }" :to="{ name: 'rules' }" custom>
                        <a :href="href" :class="navClass(isActive)" @click="navigate">Правила</a>
                    </RouterLink>
                </nav>

                <div class="ml-auto flex items-center gap-3">
                    <div class="text-right leading-tight">
                        <p class="text-sm font-medium">{{ fullName }}</p>
                        <p class="text-xs text-neutral-500">{{ roleLabel }}</p>
                    </div>
                    <button
                        type="button"
                        class="rounded-lg border border-neutral-300 px-3 py-1.5 text-sm font-medium text-neutral-700 hover:bg-neutral-50"
                        @click="signOut"
                    >
                        Выйти
                    </button>
                </div>
            </div>
        </header>

        <main class="mx-auto flex w-full min-h-0 max-w-7xl flex-1 flex-col p-4">
            <RouterView />
        </main>
    </div>
</template>

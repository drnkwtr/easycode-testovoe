import { computed, readonly, ref } from 'vue';
import { authApi, type Credentials } from '../api/auth';
import { ApiError } from '../api/client';
import type { User } from '../types/api';

const user = ref<User | null>(null);

let sessionCheck: Promise<User | null> | null = null;

async function loadSession(): Promise<User | null> {
    try {
        user.value = await authApi.me();
    } catch (error) {
        if (!(error instanceof ApiError) || error.status !== 401) {
            throw error;
        }

        user.value = null;
    }

    return user.value;
}

export function useAuth() {
    function ensureSession(): Promise<User | null> {
        sessionCheck ??= loadSession();

        return sessionCheck;
    }

    async function login(credentials: Credentials): Promise<User> {
        user.value = await authApi.login(credentials);
        sessionCheck = Promise.resolve(user.value);

        return user.value;
    }

    async function logout(): Promise<void> {
        try {
            await authApi.logout();
        } finally {
            forget();
        }
    }

    function forget(): void {
        user.value = null;
        sessionCheck = null;
    }

    return {
        user: readonly(user),
        fullName: computed(() => (user.value ? `${user.value.firstname} ${user.value.lastname}` : '')),
        ensureSession,
        login,
        logout,
        forget,
    };
}

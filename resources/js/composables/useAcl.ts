import { computed } from 'vue';
import { useAuth } from './useAuth';

export function useAcl() {
    const { user } = useAuth();

    const isAdmin = computed(() => user.value?.role?.name === 'admin');

    return {
        isAdmin,
        canEditRules: isAdmin,
        canAnalyze: isAdmin,
    };
}

import { ref } from 'vue';
import { dialogsApi } from '../api/dialogs';
import { ApiError } from '../api/client';
import type { Dialog, PaginationMeta } from '../types/api';

const PER_PAGE = 10;

function message(error: unknown): string {
    return error instanceof ApiError ? error.message : 'Не удалось загрузить данные.';
}

export function useDialogs() {
    const dialogs = ref<Dialog[]>([]);
    const meta = ref<PaginationMeta | null>(null);
    const listLoading = ref(false);
    const listError = ref<string | null>(null);

    const dialog = ref<Dialog | null>(null);
    const dialogLoading = ref(false);
    const dialogError = ref<string | null>(null);
    const analyzing = ref(false);

    async function loadList(page = 1): Promise<void> {
        listLoading.value = true;
        listError.value = null;

        try {
            const response = await dialogsApi.index(page, PER_PAGE);

            dialogs.value = response.data;
            meta.value = response.meta;
        } catch (error) {
            listError.value = message(error);
        } finally {
            listLoading.value = false;
        }
    }

    async function loadDialog(id: number): Promise<void> {
        dialogLoading.value = true;
        dialogError.value = null;

        try {
            dialog.value = await dialogsApi.show(id);
        } catch (error) {
            dialog.value = null;
            dialogError.value =
                error instanceof ApiError && error.status === 404
                    ? 'Диалог не найден или недоступен.'
                    : message(error);
        } finally {
            dialogLoading.value = false;
        }
    }

    async function analyze(): Promise<void> {
        const current = dialog.value;

        if (!current || analyzing.value) {
            return;
        }

        analyzing.value = true;
        dialogError.value = null;

        try {
            const response = await dialogsApi.analyze(current.id);

            current.events = response.data;
            current.analyzed_at = new Date().toISOString();

            const row = dialogs.value.find((item) => item.id === current.id);

            if (row) {
                row.events = response.data;
            }
        } catch (error) {
            dialogError.value = message(error);
        } finally {
            analyzing.value = false;
        }
    }

    return {
        dialogs,
        meta,
        listLoading,
        listError,
        dialog,
        dialogLoading,
        dialogError,
        analyzing,
        loadList,
        loadDialog,
        analyze,
    };
}

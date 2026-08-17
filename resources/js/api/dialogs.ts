import { api } from './client';
import type { Collection, Dialog, DialogEvent, Paginated } from '../types/api';

const LIST_RELATIONS = ['client', 'manager', 'events'];

const CARD_RELATIONS = ['client', 'manager', 'messages', 'events', 'events.messages'];

export const dialogsApi = {
    index: (page: number, perPage: number) =>
        api.get<Paginated<Dialog>>('/dialogs', { page, perPage, include: LIST_RELATIONS }),

    show: (id: number) => api.get<Dialog>(`/dialogs/${id}`, { include: CARD_RELATIONS }),

    analyze: (id: number) => api.post<Collection<DialogEvent>>(`/dialogs/${id}/analyze`),
};

import { api } from './client';
import type { Collection, Paginated, Rule, RuleHandler, Severity } from '../types/api';

const ALL_PER_PAGE = -1;

export interface RulePayload {
    code: string;
    name: string;
    description: string | null;
    handler: string;
    severity: Severity;
    is_enabled: boolean;
    config: Record<string, unknown>;
    sort_order: number;
}

export type RulePatch = Partial<Omit<RulePayload, 'code' | 'handler'>>;

export const rulesApi = {
    index: () => api.get<Paginated<Rule>>('/rules', { perPage: ALL_PER_PAGE }),
    handlers: () => api.get<Collection<RuleHandler>>('/rule-handlers'),
    store: (payload: RulePayload) => api.post<Rule>('/rules', payload),
    update: (id: number, patch: RulePatch) => api.patch<Rule>(`/rules/${id}`, patch),
    destroy: (id: number) => api.delete<null>(`/rules/${id}`),
};

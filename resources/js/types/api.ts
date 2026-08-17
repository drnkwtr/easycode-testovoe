export type Severity = 'low' | 'medium' | 'high';
export type Outcome = 'purchased' | 'not_purchased' | 'in_progress';
export type Sender = 'client' | 'manager' | 'system';

export interface Role {
    id: number;
    name: 'admin' | 'manager';
}

export interface User {
    id: number;
    username: string;
    email: string;
    firstname: string;
    lastname: string;
    role?: Role;
}

export interface Client {
    id: number;
    name: string;
    phone: string | null;
    email: string | null;
}

export interface Message {
    id: number;
    dialog_id: number;
    position: number;
    sender: Sender;
    body: string;
    sent_at: string;
    response_time_seconds: number | null;
}

export interface DialogEvent {
    id: number;
    dialog_id: number;
    analysis_rule_id: number | null;
    rule_code: string;
    type: string;
    severity: Severity;
    title: string;
    details: Record<string, unknown>;
    detected_at: string;
    message_ids?: number[];
}

export interface Dialog {
    id: number;
    manager_id: number;
    client_id: number;
    outcome: Outcome;
    started_at: string;
    last_message_at: string;
    messages_count: number;
    analyzed_at: string | null;
    manager?: User;
    client?: Client;
    messages?: Message[];
    events?: DialogEvent[];
}

export interface Rule {
    id: number;
    code: string;
    name: string;
    description: string | null;
    handler: string;
    severity: Severity;
    is_enabled: boolean;
    config: Record<string, unknown>;
    sort_order: number;
}

export type ConfigFieldType = 'integer' | 'list' | 'select';

export interface ConfigField {
    key: string;
    label: string;
    type: ConfigFieldType;
    min?: number;
    options?: string[];
    default: unknown;
}

export interface RuleHandler {
    handler: string;
    config_schema: ConfigField[];
    default_config: Record<string, unknown>;
}

export interface PaginationMeta {
    current_page: number;
    per_page: number;
    total_count: number;
    page_count: number;
}

export interface Paginated<T> {
    data: T[];
    meta: PaginationMeta;
}

export interface Collection<T> {
    data: T[];
}

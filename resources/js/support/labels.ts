import type { Outcome, Sender, Severity } from '../types/api';

export const SEVERITY_LABELS: Record<Severity, string> = {
    high: 'Высокая',
    medium: 'Средняя',
    low: 'Низкая',
};

export const SEVERITY_WEIGHT: Record<Severity, number> = {
    low: 1,
    medium: 2,
    high: 3,
};

export const OUTCOME_LABELS: Record<Outcome, string> = {
    purchased: 'Купил',
    not_purchased: 'Не купил',
    in_progress: 'В работе',
};

export const SENDER_LABELS: Record<Sender, string> = {
    client: 'Клиент',
    manager: 'Менеджер',
    system: 'Система',
};

type Unit = 'minutes' | 'hours' | 'position' | 'positions' | 'list' | 'sender' | 'outcome';

const DETAILS: Record<string, { label: string; unit?: Unit }> = {
    response_minutes: { label: 'Время ответа', unit: 'minutes' },
    threshold_minutes: { label: 'Порог', unit: 'minutes' },
    silence_hours: { label: 'Клиент молчит', unit: 'hours' },
    threshold_hours: { label: 'Порог', unit: 'hours' },
    client_message_position: { label: 'Сообщение клиента', unit: 'position' },
    manager_message_position: { label: 'Ответ менеджера', unit: 'position' },
    last_message_position: { label: 'Последнее сообщение', unit: 'position' },
    last_manager_message_position: { label: 'Последнее сообщение менеджера', unit: 'position' },
    from_position: { label: 'Серия с', unit: 'position' },
    to_position: { label: 'Серия по', unit: 'position' },
    positions: { label: 'Сообщения', unit: 'positions' },
    messages_in_row: { label: 'Сообщений подряд' },
    max_in_row: { label: 'Порог серии' },
    manager_messages_count: { label: 'Сообщений менеджера' },
    questions_count: { label: 'Вопросов без ответа' },
    question: { label: 'Вопрос' },
    keywords: { label: 'Совпавшие слова', unit: 'list' },
    hits: { label: 'Совпадений' },
    sender: { label: 'Чьи сообщения', unit: 'sender' },
    outcome: { label: 'Результат', unit: 'outcome' },
};

function render(value: unknown, unit?: Unit): string {
    switch (unit) {
        case 'minutes':
            return `${value} мин`;
        case 'hours':
            return `${value} ч`;
        case 'position':
            return `№${value}`;
        case 'positions':
            return (value as number[]).map((position) => `№${position}`).join(', ');
        case 'list':
            return (value as string[]).join(', ');
        case 'sender':
            return SENDER_LABELS[value as Sender] ?? String(value);
        case 'outcome':
            return OUTCOME_LABELS[value as Outcome] ?? String(value);
        default:
            return Array.isArray(value) ? value.join(', ') : String(value);
    }
}

export function describeDetail(key: string, value: unknown): { label: string; value: string } {
    const known = DETAILS[key];

    return {
        label: known?.label ?? key,
        value: render(value, known?.unit),
    };
}

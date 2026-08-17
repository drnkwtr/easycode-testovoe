const dateTime = new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'short',
    hour: '2-digit',
    minute: '2-digit',
});

const time = new Intl.DateTimeFormat('ru-RU', {
    hour: '2-digit',
    minute: '2-digit',
});

const date = new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
});

export function formatDateTime(value: string | null): string {
    return value ? dateTime.format(new Date(value)) : '—';
}

export function formatTime(value: string): string {
    return time.format(new Date(value));
}

export function formatDate(value: string): string {
    return date.format(new Date(value));
}

export function formatDuration(seconds: number): string {
    const minutes = Math.round(seconds / 60);

    if (minutes < 60) {
        return `${minutes} мин`;
    }

    const hours = Math.floor(minutes / 60);
    const rest = minutes % 60;

    if (hours < 24) {
        return rest === 0 ? `${hours} ч` : `${hours} ч ${rest} мин`;
    }

    return `${Math.floor(hours / 24)} дн ${hours % 24} ч`;
}

const BASE_URL = '/api/v1';

interface ErrorPayload {
    message?: string;
    errors?: Record<string, string[]>;
}

export class ApiError extends Error {
    constructor(
        public readonly status: number,
        public readonly payload: ErrorPayload,
    ) {
        super(payload.message ?? `Запрос завершился ошибкой ${status}`);
        this.name = 'ApiError';
    }

    errorsFor(field: string): string[] {
        return this.payload.errors?.[field] ?? [];
    }
}

type QueryValue = string | number | boolean | string[] | undefined;

interface RequestOptions {
    query?: Record<string, QueryValue>;
    body?: unknown;
}

let onUnauthorized: (() => void) | null = null;

export function setUnauthorizedHandler(handler: () => void): void {
    onUnauthorized = handler;
}

function csrfHeaders(): Record<string, string> {
    const cookie = document.cookie
        .split('; ')
        .find((part) => part.startsWith('XSRF-TOKEN='))
        ?.slice('XSRF-TOKEN='.length);

    if (cookie) {
        return { 'X-XSRF-TOKEN': decodeURIComponent(cookie) };
    }

    const meta = document.querySelector<HTMLMetaElement>('meta[name="csrf-token"]');

    return meta ? { 'X-CSRF-TOKEN': meta.content } : {};
}

function buildUrl(path: string, query?: Record<string, QueryValue>): string {
    const params = new URLSearchParams();

    for (const [key, value] of Object.entries(query ?? {})) {
        if (value === undefined) {
            continue;
        }

        if (Array.isArray(value)) {
            value.forEach((item) => params.append(`${key}[]`, item));

            continue;
        }

        params.append(key, String(value));
    }

    const queryString = params.toString();

    return BASE_URL + path + (queryString ? `?${queryString}` : '');
}

async function request<T>(method: string, path: string, options: RequestOptions = {}): Promise<T> {
    let response: Response;

    try {
        response = await fetch(buildUrl(path, options.query), {
            method,
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                ...(options.body === undefined ? {} : { 'Content-Type': 'application/json' }),
                ...csrfHeaders(),
            },
            body: options.body === undefined ? undefined : JSON.stringify(options.body),
        });
    } catch {
        throw new ApiError(0, { message: 'Сервер недоступен. Проверьте соединение.' });
    }

    const payload = response.status === 204 ? null : await response.json().catch(() => null);

    if (!response.ok) {
        if (response.status === 401) {
            onUnauthorized?.();
        }

        throw new ApiError(response.status, (payload as ErrorPayload | null) ?? {});
    }

    return payload as T;
}

export const api = {
    get: <T>(path: string, query?: Record<string, QueryValue>) => request<T>('GET', path, { query }),
    post: <T>(path: string, body?: unknown) => request<T>('POST', path, { body }),
    patch: <T>(path: string, body?: unknown) => request<T>('PATCH', path, { body }),
    delete: <T>(path: string) => request<T>('DELETE', path),
};

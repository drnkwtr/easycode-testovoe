import { api } from './client';
import type { User } from '../types/api';

export interface Credentials {
    email: string;
    password: string;
}

export const authApi = {
    login: (credentials: Credentials) => api.post<User>('/auth/login', credentials),
    logout: () => api.post<null>('/auth/logout'),
    me: () => api.get<User>('/auth/me'),
};

import { createRouter, createWebHistory } from 'vue-router';
import AppLayout from './components/AppLayout.vue';
import DialogsPage from './pages/DialogsPage.vue';
import LoginPage from './pages/LoginPage.vue';
import RulesPage from './pages/RulesPage.vue';
import { useAuth } from './composables/useAuth';

declare module 'vue-router' {
    interface RouteMeta {
        guest?: boolean;
    }
}

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/login',
            name: 'login',
            component: LoginPage,
            meta: { guest: true },
        },
        {
            path: '/',
            component: AppLayout,
            children: [
                { path: '', redirect: { name: 'dialogs' } },
                { path: 'dialogs/:id?', name: 'dialogs', component: DialogsPage },
                { path: 'rules', name: 'rules', component: RulesPage },
            ],
        },
        { path: '/:pathMatch(.*)*', redirect: { name: 'dialogs' } },
    ],
});

router.beforeEach(async (to) => {
    const { user, ensureSession } = useAuth();

    if (to.meta.guest) {
        return user.value ? { name: 'dialogs' } : true;
    }

    if (await ensureSession()) {
        return true;
    }

    return { name: 'login', query: to.fullPath === '/' ? {} : { redirect: to.fullPath } };
});

export default router;

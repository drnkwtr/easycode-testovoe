import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import { setUnauthorizedHandler } from './api/client';
import { useAuth } from './composables/useAuth';

setUnauthorizedHandler(() => {
    const route = router.currentRoute.value;

    useAuth().forget();

    if (route.name !== 'login') {
        void router.replace({ name: 'login', query: { redirect: route.fullPath } });
    }
});

createApp(App).use(router).mount('#app');

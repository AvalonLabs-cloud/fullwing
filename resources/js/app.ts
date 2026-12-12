import { createInertiaApp, router } from '@inertiajs/vue3';
import { createPinia } from 'pinia';
import { createNotivue } from 'notivue';
import { usePage } from '@inertiajs/vue3';
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate';
import { pushNotiVueNotifications } from '@/composables/pushNotiVueNotifications';
const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
import 'notivue/notification.css';
import 'notivue/animations.css';
const pinia = createPinia();
const notivue = createNotivue();
const page = usePage();
pinia.use(piniaPluginPersistedstate);

router.on('finish', () => {
    pushNotiVueNotifications(page.props);
});

router.on('navigate', () => {
    pushNotiVueNotifications(page.props);
});

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app) => {
        app.use(pinia);
        app.use(notivue);
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});

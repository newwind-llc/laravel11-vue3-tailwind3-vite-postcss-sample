import { createApp, h } from "vue";
import { createInertiaApp, Head, Link } from "@inertiajs/vue3";
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

import { route } from 'ziggy-js';
import { ZiggyVue } from "ziggy-js";
import { Ziggy } from "./ziggy";
import '../css/app.css';

// InertiaProgress は新しいバージョンでは別途設定が必要

createInertiaApp({
    title: (title) => title ? `${title}` : 'Laravel App',
    resolve: async (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, Ziggy)
            .component("Head", Head)
            .component("Link", Link)
            .mixin({ methods: { route } })
            .mount(el);
    },
});
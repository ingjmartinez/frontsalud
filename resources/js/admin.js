import { createApp, defineAsyncComponent, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import BootstrapVueNext from 'bootstrap-vue-next';
import * as bootstrap from 'bootstrap';
import VueFeather from 'vue-feather';
import { vMaska } from 'maska';
import AOS from 'aos';
import '../scss/config/default/app.scss';
import '@vueform/slider/themes/default.css';
import '@vueform/multiselect/themes/default.css';
import 'leaflet/dist/leaflet.css';
import 'aos/dist/aos.css';
import '../css/admin.css';

window.bootstrap = bootstrap;
AOS.init({ once: true, duration: 300 });

createInertiaApp({
    title: (title) => `${title} | Front Salud`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(BootstrapVueNext)
            .component('apexchart', defineAsyncComponent(() => import('vue3-apexcharts')))
            .component('VueFeather', VueFeather)
            .directive('maska', vMaska)
            .mount(el);
    },
    progress: { color: '#0b377d' },
});

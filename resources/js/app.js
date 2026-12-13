import '../css/app.css';
import { createApp } from 'vue';
import { createPinia } from 'pinia';
import App from './App.vue';

const root = document.getElementById('app');
createApp(App, { configurationUrl: root.dataset.configurationUrl })
    .use(createPinia())
    .mount(root);

window.Vue = require('vue').default;
import { createApp } from 'vue';
import { createPinia } from 'pinia';

const app = createApp({});

import App from './App.vue';

// Load the PDF chunk relative to this installation, including MAMP subdirectory URLs.
__webpack_public_path__ = new URL('../', document.currentScript.src).href;

app.use(createPinia());
app.component('app', App);
app.mount('#app');

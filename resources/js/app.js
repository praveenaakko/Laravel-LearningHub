import './bootstrap';
import { createApp } from 'vue';
import CounterWidget from './components/CounterWidget.vue';

const appRoot = document.getElementById('app-vue');

if (appRoot) {
    createApp(CounterWidget, {
        title: 'Vue Counter (App Entry)',
    }).mount(appRoot);
}

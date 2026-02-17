import { createApp } from 'vue';
import CounterWidget from './components/CounterWidget.vue';

const adminRoot = document.getElementById('admin-vue');

if (adminRoot) {
    createApp(CounterWidget, {
        title: 'Vue Counter (Admin Entry)',
    }).mount(adminRoot);
}

const loadChartButton = document.getElementById('load-chart');
const output = document.getElementById('chart-output');

if (loadChartButton && output) {
    loadChartButton.addEventListener('click', async () => {
        // Code splitting example: this chunk is loaded only when button is clicked.
        const { renderAsciiChart } = await import('./charts');
        output.textContent = renderAsciiChart([18, 27, 42, 33, 39]);
    });
}

<script setup>
import { ref } from 'vue';

const props = defineProps({
    title: {
        type: String,
        default: 'Vue Counter',
    },
});

const count = ref(0);
</script>

<template>
    <section style="margin-top: 1rem; padding: 12px; border: 1px solid #d1d5db; border-radius: 10px;">
        <h3 style="margin-top: 0;">{{ title }}</h3>
        <p>Count: {{ count }}</p>
        <button type="button" @click="count++">Increment</button>
    </section>
</template>

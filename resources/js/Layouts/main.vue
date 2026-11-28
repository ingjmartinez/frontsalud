<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import { ScrollSpy, Toast } from 'bootstrap';
import Vertical from './vertical.vue';

const content = ref(null);
const plugins = [];
onMounted(async () => {
    await nextTick();
    content.value?.querySelectorAll('[data-bs-spy="scroll"]').forEach(element => plugins.push(ScrollSpy.getOrCreateInstance(element)));
    content.value?.querySelectorAll('.toast').forEach(element => plugins.push(Toast.getOrCreateInstance(element, { autohide: false })));
});
onBeforeUnmount(() => plugins.forEach(plugin => plugin.dispose()));
</script>

<template>
    <Vertical><div ref="content" class="velzon-component-page" @submit.prevent><slot /></div></Vertical>
</template>

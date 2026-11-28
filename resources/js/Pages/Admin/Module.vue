<script setup>
import { Head } from '@inertiajs/vue3';
import Layout from '../../Layouts/vertical.vue';
import PageHeader from '../../Components/page-header.vue';

defineProps({ module: { type: Object, required: true } });
</script>

<template>
    <Head :title="module.title" />
    <Layout>
        <PageHeader :title="module.title" />
        <section class="bg-white rounded p-4" :aria-label="module.title">
            <p class="text-muted mb-0">Próximamente</p>
        </section>
    </Layout>
</template>

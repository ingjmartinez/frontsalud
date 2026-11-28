<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import Layout from '../../Layouts/vertical.vue';
import PageHeader from '../../Components/page-header.vue';

const page = usePage();
</script>

<template>
    <Head title="Administración" />
    <Layout>
        <PageHeader title="Inicio" />
        <div class="card admin-welcome mb-4"><div class="card-body p-4 p-lg-5">
            <p class="text-primary fw-semibold mb-2">FRONT SALUD</p>
            <h2 class="h3">Bienvenido, {{ page.props.auth.user.name }}</h2>
            <p class="text-muted mb-0">Este es tu espacio para la gestión del centro.</p>
        </div></div>
    </Layout>
</template>

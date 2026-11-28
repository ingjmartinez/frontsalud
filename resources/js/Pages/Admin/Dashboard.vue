<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import Layout from '../../Layouts/vertical.vue';
import PageHeader from '../../Components/page-header.vue';

const page = usePage();
const modules = [
    { title: 'Empleados', icon: 'ri-team-line', description: 'Expedientes, cargos y datos del personal.' },
    { title: 'Nómina', icon: 'ri-wallet-3-line', description: 'Períodos de pago, ingresos y descuentos.' },
    { title: 'Facturación', icon: 'ri-bill-line', description: 'Servicios, facturas, cobros y saldos.' },
    { title: 'Calendario médico', icon: 'ri-calendar-check-line', description: 'Agenda de consultas, horarios y disponibilidad de los médicos.' },
    { title: 'Laboratorio', icon: 'ri-test-tube-line', description: 'Solicitudes de análisis, seguimiento de muestras y resultados.' },
];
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
        <div class="row g-4">
            <div v-for="module in modules" :key="module.title" class="col-md-6 col-xl-4">
                <section class="card h-100"><div class="card-body p-4">
                    <div class="avatar-sm mb-4"><span class="avatar-title bg-brand-soft rounded fs-24"><i :class="module.icon" aria-hidden="true"></i></span></div>
                    <h2 class="h5">{{ module.title }}</h2>
                    <p class="text-muted">{{ module.description }}</p>
                    <span class="badge bg-light text-body">Próximamente</span>
                </div></section>
            </div>
        </div>
    </Layout>
</template>

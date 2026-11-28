<script setup>
import { computed, ref } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import Layout from '../../Layouts/vertical.vue';
import PageHeader from '../../Components/page-header.vue';

const page = usePage();
const search = ref('');
const groups = computed(() => page.props.componentCatalog.map(group => ({
    ...group,
    pages: group.pages.filter(item => `${group.title} ${item.title} ${item.component}`.toLocaleLowerCase().includes(search.value.toLocaleLowerCase().trim())),
})).filter(group => group.pages.length));
const total = computed(() => page.props.componentCatalog.reduce((sum, group) => sum + group.pages.length, 0));
</script>

<template>
    <Head title="Componentes de Velzon" />
    <Layout>
        <PageHeader title="Componentes de Velzon" />
        <div class="card"><div class="card-body p-4">
            <h2 class="h5">Biblioteca de componentes</h2>
            <p class="text-muted">{{ total }} ejemplos de formularios, tablas, interfaz y visualizaciones.</p>
            <label for="component-search" class="form-label">Buscar componente</label>
            <input id="component-search" v-model="search" class="form-control" type="search" placeholder="Botones, formularios, tablas…">
        </div></div>
        <p v-if="!groups.length" role="status" class="text-muted">No se encontraron componentes con esa búsqueda.</p>
        <section v-for="group in groups" :key="group.id" class="mb-4">
            <h2 class="h5 mb-3">{{ group.title }}</h2>
            <div class="row g-3">
                <div v-for="item in group.pages" :key="item.url" class="col-md-6 col-xl-4">
                    <Link :href="item.url" class="card card-body h-100 mb-0 admin-component-card"><span class="fw-semibold">{{ item.title }}</span><span class="mt-2 text-muted">Ver ejemplos <i class="ri-arrow-right-line" aria-hidden="true"></i></span></Link>
                </div>
            </div>
        </section>
    </Layout>
</template>

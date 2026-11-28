<script setup>
import { computed, ref, useId, watch } from 'vue';
import { buildTablePage } from '../common/table-data';

const props = defineProps({
    rows: { type: Array, required: true },
    columns: { type: Array, required: true },
    rowKey: { type: String, default: 'id' },
    caption: { type: String, default: 'Tabla de datos' },
});
const id = useId();
const search = ref('');
const perPage = ref(5);
const page = ref(1);
const sortKey = ref(null);
const direction = ref('asc');
const result = computed(() => buildTablePage(props.rows, props.columns, { search: search.value, perPage: perPage.value, page: page.value, sortKey: sortKey.value, direction: direction.value }));
watch([search, perPage], () => { page.value = 1; });
watch(() => result.value.currentPage, value => { page.value = value; });
function sort(column) {
    direction.value = sortKey.value === column.key && direction.value === 'asc' ? 'desc' : 'asc';
    sortKey.value = column.key;
}
</script>

<template>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div><label :for="`${id}-size`" class="form-label">Filas por página</label><select :id="`${id}-size`" v-model.number="perPage" class="form-select"><option v-for="size in [5, 10, 25, 50]" :key="size" :value="size">{{ size }}</option></select></div>
        <div><label :for="`${id}-search`" class="form-label">Buscar</label><input :id="`${id}-search`" v-model="search" type="search" class="form-control" placeholder="Buscar en todas las columnas"></div>
    </div>
    <div class="table-responsive table-card">
        <table class="table align-middle table-nowrap mb-0">
            <caption class="visually-hidden">{{ caption }}</caption>
            <thead class="table-light text-muted"><tr><th v-for="column in columns" :key="column.key" scope="col" :aria-sort="sortKey === column.key ? (direction === 'asc' ? 'ascending' : 'descending') : 'none'"><button class="btn btn-link p-0 text-body fw-semibold text-decoration-none" type="button" @click="sort(column)">{{ column.label }} <i :class="sortKey === column.key ? (direction === 'asc' ? 'ri-arrow-up-line' : 'ri-arrow-down-line') : 'ri-arrow-up-down-line'" aria-hidden="true"></i></button></th></tr></thead>
            <tbody><tr v-for="row in result.rows" :key="row[rowKey]"><td v-for="column in columns" :key="column.key"><slot :name="`cell-${column.key}`" :row="row" :value="row[column.key]">{{ row[column.key] }}</slot></td></tr><tr v-if="!result.total"><td :colspan="columns.length" class="text-center text-muted py-4">No se encontraron resultados.</td></tr></tbody>
        </table>
    </div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">
        <p class="text-muted mb-0" role="status">{{ result.from }}–{{ result.to }} de {{ result.total }} registros</p>
        <nav class="d-flex align-items-center gap-2" aria-label="Paginación de tabla"><button class="btn btn-light" type="button" :disabled="result.currentPage <= 1" @click="page = result.currentPage - 1">Anterior</button><span>{{ result.currentPage }} / {{ result.totalPages }}</span><button class="btn btn-light" type="button" :disabled="result.currentPage >= result.totalPages" @click="page = result.currentPage + 1">Siguiente</button></nav>
    </div>
</template>

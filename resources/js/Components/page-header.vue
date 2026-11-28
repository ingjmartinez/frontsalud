<script setup>
defineProps({ title: { type: String, required: true }, pageTitle: { type: String, default: 'Administración' } });
</script>

<template>
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h1 class="h4 mb-sm-0">{{ title }}</h1>
        <nav aria-label="Ruta de navegación">
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item">{{ pageTitle }}</li>
                <li class="breadcrumb-item active" aria-current="page">{{ title }}</li>
            </ol>
        </nav>
    </div>
</template>

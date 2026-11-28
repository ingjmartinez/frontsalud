<script setup>
import { ref } from 'vue';
import Layout from '@/Layouts/main.vue';
import PageHeader from '@/Components/page-header.vue';
import DataTable from '@/Components/DataTable.vue';
const rows = ref([{
        id: 1,
        name: "Janathan",
        email: "jonathan@example.com",
        position: "Senior Implementation Architect",
        company: "Koelpin - Goldner",
        country: "Vanuatu",
      },
      {
        id: 2,
        name: "Harold",
        email: "harold@example.com",
        position: "Forward Creative Coordinator",
        company: "Feeney, Langworth and Tremblay",
        country: "Niger",
      },
      {
        id: 3,
        name: "Shannan",
        email: "shannon@example.com",
        position: "Legacy Functionality Associate",
        company: "Streich Group",
        country: "Niue",
      },
      {
        id: 4,
        name: "Robert",
        email: "robert@example.com",
        position: "Product Accounts Technician",
        company: "Ebert, Schamberger and Johnston",
        country: "Mexico",
      },
      {
        id: 5,
        name: "Noel",
        email: "noel@example.com",
        position: "Customer Data Director",
        company: "Raynor, Rolfson and Daugherty",
        country: "Qatar",
      },
      {
        id: 6,
        name: "Tracl",
        email: "traci@example.com",
        position: "Corporate Identity Director",
        company: "Hauck Inc",
        country: "Holy See",
      },
      {
        id: 7,
        name: "Kerry",
        email: "kerry@example.com",
        position: "Lead Applications Associate",
        company: "Metz Inc",
        country: "Iran",
      },
      {
        id: 8,
        name: "Patsy",
        email: "patsy@example.com",
        position: "Dynamic Assurance Director",
        company: "Zemlak Group",
        country: "South Georgia",
      },
      {
        id: 9,

        name: "Cathy",
        email: "cathy@example.com",
        position: "Customer Data Director",
        company: "Hoeger",
        country: "San Marino",
      },
      {
        id: 10,
        name: "Tyrone",
        email: "yrone@example.com",
        position: "Senior Response Liaison",
        company: "Howell - Rippin",
        country: "Germany",
      },
      ]);
const columns = [
    { key: 'id', label: 'ID' }, { key: 'name', label: 'Nombre' },
    { key: 'email', label: 'Correo' }, { key: 'position', label: 'Cargo' },
    { key: 'company', label: 'Empresa' }, { key: 'country', label: 'País' },
];
</script>
<template>
    <Layout>
        <PageHeader title="Tabla interactiva" pageTitle="Tablas" />
        <BCard no-body><BCardBody><DataTable :rows="rows" :columns="columns" caption="Ejemplo de tabla de Velzon" /></BCardBody></BCard>
    </Layout>
</template>

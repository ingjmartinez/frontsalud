<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const menuOpen = ref(false);
</script>

<template>
    <div id="layout-wrapper" class="admin-layout" :class="{ 'admin-layout--menu-open': menuOpen }">
        <header id="page-topbar">
            <div class="layout-width">
                <div class="navbar-header">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-light admin-menu-toggle" type="button" aria-label="Abrir o cerrar menú" aria-controls="admin-sidebar" :aria-expanded="menuOpen" @click="menuOpen = !menuOpen"><i class="ri-menu-line" aria-hidden="true"></i></button>
                        <span class="fw-semibold text-primary">Administración</span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-none d-sm-inline">{{ page.props.auth.user.name }}</span>
                        <Link :href="page.props.urls.logout" method="post" as="button" class="btn btn-outline-primary">Cerrar sesión</Link>
                    </div>
                </div>
            </div>
        </header>
        <aside class="app-menu navbar-menu" id="admin-sidebar" aria-label="Menú administrativo">
            <div class="navbar-brand-box py-4">
                <Link :href="page.props.urls.dashboard" @click="menuOpen = false"><img class="admin-brand" src="/assets/images/landing/frontsalud/logo2.png" alt="Front Salud" width="88" height="88"></Link>
            </div>
            <nav class="p-3">
                <p class="text-white-50 text-uppercase fs-12 px-3">Gestión del centro</p>
                <Link :href="page.props.urls.dashboard" class="admin-nav-link" :aria-current="page.component === 'Admin/Dashboard' ? 'page' : undefined" @click="menuOpen = false"><i class="ri-dashboard-line" aria-hidden="true"></i> Inicio</Link>
                <Link v-for="module in page.props.adminModules" :key="module.slug" :href="module.url" class="admin-nav-link" :aria-current="page.component === 'Admin/Module' && page.props.module?.slug === module.slug ? 'page' : undefined" @click="menuOpen = false">
                    <i :class="module.icon" aria-hidden="true"></i>
                    <span>{{ module.title }}</span>
                </Link>
                <Link :href="page.props.urls.components" class="admin-nav-link" :aria-current="page.component === 'Admin/Components' || page.component.startsWith('Velzon/') ? 'page' : undefined" @click="menuOpen = false"><i class="ri-layout-grid-line" aria-hidden="true"></i> Componentes</Link>
                <a :href="page.props.urls.landing" class="admin-nav-link"><i class="ri-global-line" aria-hidden="true"></i> Ver sitio web</a>
            </nav>
        </aside>
        <button v-if="menuOpen" class="admin-sidebar-overlay" type="button" aria-label="Cerrar menú" @click="menuOpen = false"></button>
        <div class="main-content">
            <main class="page-content"><div class="container-fluid"><slot /></div></main>
            <footer class="footer"><div class="container-fluid">© {{ new Date().getFullYear() }} Front Salud · Fundación Valle de Hebrón</div></footer>
        </div>
    </div>
</template>

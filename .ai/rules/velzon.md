---
paths:
  - 'resources/js/Pages/Velzon/**'
---

# Velzon

## Reuse the Vue Inertia Velzon component catalog
The component library comes from Velzon Laravel+Vue/default, not the HTML-only template. Keep examples under Pages/Velzon and register their authenticated, allowlisted routes in config/velzon.php. Use Layouts/main.vue as the adapter to Front Salud's administration and register BootstrapVue components/directives in admin.js. Keep the current Vue/Inertia dependencies instead of copying the template's legacy Composer/authentication setup.

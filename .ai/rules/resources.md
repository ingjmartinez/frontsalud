---
paths:
  - 'resources/**'
---

# Resources

## Separate public Blade landing from Inertia administration
Keep the public Front Salud landing in Blade with its existing Bootstrap/Velzon assets and carousel. Administrative pages use Vue 3 and Inertia 3 through resources/js/admin.js and the admin Blade root; keep their CSS and initialization out of the public landing. Reuse/adapt Velzon Vue components while retaining Laravel 13 instead of copying the template's older framework and authentication scaffolding.

---
paths:
  - 'resources/js/Layouts/**'
---

# Layouts

## Keep the administration sidebar compact
The main sidebar contains Inicio, Componentes and Ver sitio web. Keep the Velzon categories and examples inside the Componentes catalog page rather than listing them individually in the sidebar. Componentes stays active while visiting any Velzon example.

## Keep the administration sidebar compact
Place the application modules Empleados, Nómina, Facturación, Calendario médico and Laboratorio directly below Inicio in the sidebar rather than displaying module cards on the dashboard. Keep the Velzon categories and examples inside the Componentes catalog page. Componentes stays active while visiting any Velzon example.

## Clinic modules in the sidebar
The current sidebar module list supersedes earlier module lists: below Inicio show Pacientes, Calendario médico, Consultas, Laboratorio, Catálogo de servicios, Facturación y caja, Seguros ARS, Reclamaciones ARS, Empleados and Nómina. Keep modules in the sidebar rather than dashboard cards; preserve Componentes as the entry to the Velzon catalog. Future modules remain marked Próximamente until their functionality exists.

## Compact sidebar without status subtitles
Sidebar module entries display only their icon and title, without Próximamente or other status subtitles. Use compact vertical spacing consistently for module entries and navigation links. This supersedes the earlier instruction to label future modules Próximamente; removing the label does not imply implementing their functionality.

## Module navigation opens placeholder pages
All ten clinic sidebar modules are functional Inertia links to authenticated, allowlisted module routes. The module catalog lives in config/admin_modules.php and is shared as adminModules with named-route URLs. Show the module title and Próximamente inside its white placeholder page, while keeping the compact sidebar free of status subtitles. These pages are navigation placeholders, not implemented clinical workflows.

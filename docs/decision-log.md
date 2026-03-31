# Decision Log - Las Canciones de un Papá

| ID      | Fecha      | Decisión                       | Candidatos                      | Razón                                                                                                               |
| ------- | ---------- | ------------------------------ | ------------------------------- | ------------------------------------------------------------------------------------------------------------------- |
| DEC-001 | 2026-03-10 | Implementación de Pre-releases | Landing Page propia vs Redirect | Se decidió por mostrar un botón de Pre-guardar en la propia ficha del release para una mejor UX y legibilidad, descartando el uso de iFrames por problemas estéticos. |
| DEC-002 | 2026-03-10 | Motor de Base de Datos         | SQLite vs PostgreSQL            | PostgreSQL por escalabilidad y compatibilidad con entornos de producción en VPS.                                    |
| DEC-003 | 2026-03-10 | Gestión de Assets (Portadas)   | Local Filesystem vs Cloud (S3)  | Local Filesystem inicial por simplicidad y bajo costo, con opción de mover a S3 en el futuro.                       |
| DEC-004 | 2026-03-10 | Arquitectura de Frontend       | SPA (Vue/React) vs SSR (Blade)  | Blade + Tailwind para maximizar SEO (indispensable para un proyecto musical) y simplicidad.                         |
| DEC-005 | 2026-03-31 | UI del Dashboard Administrativo| Filament PHP vs Livewire + Flux | Se eligió Livewire v4 y Flux UI nativo para lograr un diseño "premium", rápido y 100% hecho a la medida, evitando las rígidas limitaciones estructurales de Filament. |
| DEC-006 | 2026-03-31 | Estructura de Enlaces (Links) | JSON Array vs Polimorfismo      | Polimorfismo (`linkable_type`/`id`). Permite asignación de links tanto a Releases como a Tracks, aplicar un ordering (drag-and-drop) individual y mantener métricas aisladas. |

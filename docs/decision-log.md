# Decision Log - Las Canciones de un Papá

| ID      | Fecha      | Decisión                       | Candidatos                      | Razón                                                                                                               |
| ------- | ---------- | ------------------------------ | ------------------------------- | ------------------------------------------------------------------------------------------------------------------- |
| DEC-001 | 2026-03-10 | Implementación de Pre-releases | Landing Page propia vs Redirect | Se decidió por una landing propia con iFrame del Smart Link para mantener al usuario en nuestro dominio y branding. |
| DEC-002 | 2026-03-10 | Motor de Base de Datos         | SQLite vs PostgreSQL            | PostgreSQL por escalabilidad y compatibilidad con entornos de producción en VPS.                                    |
| DEC-003 | 2026-03-10 | Gestión de Assets (Portadas)   | Local Filesystem vs Cloud (S3)  | Local Filesystem inicial por simplicidad y bajo costo, con opción de mover a S3 en el futuro.                       |
| DEC-004 | 2026-03-10 | Arquitectura de Frontend       | SPA (Vue/React) vs SSR (Blade)  | Blade + Tailwind para maximizar SEO (indispensable para un proyecto musical) y simplicidad.                         |

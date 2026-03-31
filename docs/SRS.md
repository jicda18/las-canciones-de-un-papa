# Software Requirements Specification (SRS) - Las Canciones de un Papá

## 1. Introducción

Este documento define los requerimientos para la plataforma web del proyecto musical "Las Canciones de un Papá". La plataforma servirá como centro informativo y promocional para los lanzamientos musicales potenciados por IA.

## 2. Descripción General

La aplicación es un sistema de gestión de contenido (CMS) ligero y una plataforma de landing pages para lanzamientos musicales.

## 3. Requerimientos Funcionales

### 3.1. Área Pública

- **Home Informativa**: Presentación del proyecto, logo y misión.
- **Feed de Lanzamientos**: Listado de releases en orden cronológico descendente.
- **Detalle de Lanzamiento**:
  - Título, arte de portada, fecha de salida, descripción breve.
  - Tracklist (si es álbum o EP) con descripciones opcionales.
  - **Lógica de enlaces (SmartLinks vs Stores)**:
    - Si el release aún no cuenta con links directos a tiendas (estado inicial), se renderizará un botón de "Pre-guardar" que dirigirá al usuario al Smart Link oficial provisto por el distribuidor.
    - Una vez agregados los links directos (días después de la creación), la página mostrará el grid oficial de logos de tiendas con sus links directos.
- **SEO y Metadatos**:
  - Generación de meta tags dinámicos (OpenGraph/Twitter Cards) por release.
  - Implementación de JSON-LD (Schema.org) tipo `MusicRelease` para Google.
  - Generación automática de Sitemap.

### 3.2. Área administrativa (Admin)

- **Autenticación**: Login simple para el administrador.
- **Gestión de Releases**:
  - Crear, Editar, Eliminar lanzamientos.
  - Campos: Título, Tipo (Single/EP/Album) calculado automáticamente, Cover Image, Fecha, Smart Link URL.
- **Gestión de Canciones (Tracks)**:
  - Crear, Editar, Eliminar temas musicales dependientes de un lanzamiento.
  - Campos: Título, Duración, Número de pista (posición), Cover Image alternativo.
- **Gestión de Plataformas (Stores)**:
  - Manejar las tiendas de distribución de música con logotipo y nombre.
- **Gestión de Enlaces (Links Provider)**:
  - Administración polimórfica (tanto para álbumes como para canciones individuales).
  - Listado tipo drag-and-drop para priorizar qué link ve el usuario de manera interactiva.


## 4. Requerimientos No Funcionales

- **Rendimiento**: Carga rápida apoyada por caché en Redis.
- **Diseño**: Responsivo, estética "premium" usando Tailwind CSS.
- **Despliegue**: Contenerizado con Docker para consistencia en VPS.
- **Seguridad**: Protección de rutas administrativas y validación de inputs.

## 5. Requerimientos de Datos

- **Base de Datos**: PostgreSQL para persistencia.
- **Almacenamiento**: Almacenamiento local o S3-compatible para las imágenes de portada.

# Arquitectura del Sistema - Las Canciones de un Papá

## 1. Vista de Alto Nivel

El sistema sigue un patrón monolítico modular usando Laravel, lo que facilita el despliegue en un VPS sencillo manteniendo la potencia de desarrollo.

## 2. Componentes de la Infraestructura

- **Web Server/App**: Laravel 13 (PHP 8.5) corriendo en Nginx (vía Docker).
- **Database**: PostgreSQL 16 para datos relacionales.
- **Cache/Queue**: Redis para optimización de consultas y posibles tareas en segundo plano.
- **Storage**: Sistema de archivos persistente para imágenes de covers (optimizado).

## 3. Diagrama de Contenedores (Docker)

```mermaid
graph TD
    Client[Navegador/User] --> Nginx[Nginx Proxy]
    Nginx --> App[Laravel Service]
    App --> DB[(PostgreSQL)]
    App --> Redis[(Redis Cache)]
    App --> Storage[Local Volumes / Covers]
```

## 4. Stack Tecnológico

- **Backend**: Laravel 13.
- **Frontend Público**: Blade Templates + Tailwind CSS (Vite v6).
- **Frontend Administrativo**: Livewire v4 + Flux UI para un dashboard SPA y altamente reactivo.
- **Interactividad**: Alpine.js (Sortable.js) para drag-and-drop y modales dinámicos.
- **SEO Engines**: Spatie Sitemap & Spatie Schema.org music types.
- **Image Optimization**: Spatie Image Optimizer para covers.

## 5. Estrategia de Despliegue

- **Entorno**: Contenedores Docker.
- **Orquestación**: Docker Compose.
- **Hosting**: VPS (Ubuntu/Debian).
- **CI/CD**: (A definir, posiblemente GitHub Actions).

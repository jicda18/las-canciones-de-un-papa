# ADR 0001: Selección del Stack Tecnológico

## Estado

Aceptado

## Contexto

Se requiere construir una plataforma web para un proyecto musical que sea fácil de mantener, rápida de desplegar en un VPS y que soporte una gestión simple de contenidos.

## Decisión

Se ha seleccionado el siguiente stack:

- **Framework**: Laravel 11 (PHP 8.3).
- **Frontend**: Blade + Tailwind CSS.
- **Base de Datos**: PostgreSQL 16.
- **Cache**: Redis.
- **Infraestructura**: Docker + Docker Compose.

## Consecuencias

- **Pros**:
  - Laravel ofrece una gran velocidad de desarrollo y herramientas integradas para autenticación y base de datos.
  - Postgres es una base de datos robusta y estándar en la industria.
  - Redis asegura que el sitio sea rápido incluso con picos de tráfico.
  - Docker facilita el despliegue y la replicación del entorno de desarrollo.
- **Contras**:
  - Requiere un VPS con soporte para Docker (mínimo 1-2GB RAM recomendado).

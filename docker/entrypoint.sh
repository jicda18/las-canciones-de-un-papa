#!/bin/sh
set -e

# Instalar roadrunner solo si no existe
if [ ! -f "./rr" ]; then
    php artisan octane:install --server=roadrunner
fi

# Limpiar caches previos
php artisan optimize:clear

# Optimizaciones de producción (Cachear todo)
php artisan optimize

# Ejecutar migraciones automáticamente
php artisan migrate --force

# Crear enlace simbólico para almacenamiento (si no existe)
php artisan storage:link

# Start cron daemon (runs scheduler every minute) and continue with main command
if command -v crond > /dev/null 2>&1; then
    crond
fi

# Continuar con el comando principal (Inicia Octane)
exec "$@"

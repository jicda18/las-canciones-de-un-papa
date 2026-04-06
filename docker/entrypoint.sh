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

# Continuar con el comando principal (Inicia Octane)
exec "$@"

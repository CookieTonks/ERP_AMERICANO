#!/bin/sh
set -e

# Instala dependencias PHP si el volumen vendor/ está vacío
if [ ! -f /var/www/html/vendor/autoload.php ]; then
    echo "[entrypoint] Instalando dependencias de Composer..."
    composer install --no-interaction --no-progress --prefer-dist
fi

# Permisos de storage
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache 2>/dev/null || true

exec "$@"

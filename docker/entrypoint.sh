#!/bin/sh
set -e
cd /var/www/html

if [ -z "$APP_KEY" ]; then
  echo "ERROR: APP_KEY belum diisi. Buat dengan: php artisan key:generate --show" >&2
  exit 1
fi

# Run artisan as the web user so cache/log files are writable by Apache later.
as_app() { runuser -u www-data -- "$@"; }

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# NOTE: route:cache is intentionally skipped (routes/web.php has a closure route).
as_app php artisan config:cache
as_app php artisan view:cache
as_app php artisan event:cache || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
  as_app php artisan migrate --force
fi

# Seeds demo data only once (when there is no admin yet) and fills missing product images. Needs AUTO_SEED=true.
as_app php artisan stylemuse:bootstrap || echo "WARN: stylemuse:bootstrap gagal, aplikasi tetap dijalankan." >&2

# Scheduler (shipment simulation, order auto-complete, tracking sync). Only runs while the service is awake.
if [ "${RUN_SCHEDULER:-true}" = "true" ]; then
  ( as_app php artisan schedule:work --quiet & )
fi

exec apache2-foreground

#!/bin/sh
set -e

if [ "${DB_DRIVER:-mysql}" = "sqlite" ] && [ "${DB_INIT:-false}" = "true" ]; then
  DB_PATH="${DB_PATH:-/var/lib/textilia_ai/textilia_ai.sqlite}"
  DB_DIRECTORY="$(dirname "$DB_PATH")"
  mkdir -p "$DB_DIRECTORY"
  chown www-data:www-data "$DB_DIRECTORY"
  php /var/www/html/database/init_sqlite.php
  chown www-data:www-data "$DB_PATH"
  chmod 660 "$DB_PATH"
elif [ "${DB_INIT:-false}" = "true" ] && [ -n "${DB_HOST:-}" ]; then
  export MYSQL_PWD="${DB_PASS:-}"

  for i in $(seq 1 30); do
    if mysql -h "$DB_HOST" -u "${DB_USER:-root}" -e "SELECT 1" >/dev/null 2>&1; then
      break
    fi
    sleep 2
  done

  mysql -h "$DB_HOST" -u "${DB_USER:-root}" < /var/www/html/database/estructura.sql

  if [ "$(mysql -h "$DB_HOST" -u "${DB_USER:-root}" -N -e "SELECT COUNT(*) FROM textilia_ai.usuarios")" = "0" ]; then
    mysql -h "$DB_HOST" -u "${DB_USER:-root}" < /var/www/html/database/datos_prueba.sql
  fi

  unset MYSQL_PWD
fi

exec "$@"

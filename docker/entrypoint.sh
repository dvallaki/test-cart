#!/bin/sh
set -e

if [ "${SKIP_MIGRATIONS}" != "true" ]; then
    attempts=0
    until php artisan migrate --force; do
        attempts=$((attempts + 1))
        if [ "$attempts" -ge 30 ]; then
            echo "Database did not become ready in time." >&2
            exit 1
        fi
        echo "Database not ready yet, retrying in 2s... ($attempts/30)"
        sleep 2
    done
fi

exec "$@"

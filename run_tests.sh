#!/usr/bin/env bash
# ITCS333 A8 — local test runner (mirrors GitHub Actions).
set -euo pipefail
cd "$(dirname "$0")"
if [ ! -d vendor ]; then
  echo "Installing dependencies (first run only)..."
  composer install --no-interaction --quiet
fi
if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --quiet
fi
php artisan test

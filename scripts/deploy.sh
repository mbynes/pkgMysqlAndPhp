#!/usr/bin/env bash
set -euo pipefail

echo "==> Deploying application"

sudo systemctl restart httpd

if command -v mysql >/dev/null 2>&1; then
  if mysql -u root -e "SELECT 1" >/dev/null 2>&1; then
    mysql -u root < /vagrant/sql/schema.sql || true
  fi
fi

echo "==> Deployment complete"
#!/usr/bin/env bash
set -euo pipefail

URL="${1:-http://192.168.56.10/}"

echo "==> Smoke testing ${URL}"
curl -fsS "$URL" >/dev/null
echo "Smoke test passed"
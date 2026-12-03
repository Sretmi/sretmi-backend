#!/usr/bin/env bash
set -euo pipefail

TARGET_SHA="${1:-$(git -C /srv/sretmi/app rev-parse --short HEAD)}"
APP_DIR="/srv/sretmi/app"
CURRENT_SHA_FILE="/srv/sretmi/current_sha"
PREVIOUS_SHA_FILE="/srv/sretmi/previous_sha"
HEALTH_URL="http://127.0.0.1:8000/up"

cd "${APP_DIR}"

PREV_SHA=""
if [[ -f "${CURRENT_SHA_FILE}" ]]; then
    PREV_SHA="$(cat "${CURRENT_SHA_FILE}")"
fi

echo "==> Deploying commit: ${TARGET_SHA} (previous: ${PREV_SHA:-none})"

RELEASE_SHA="${TARGET_SHA}" docker compose -f compose.prod.yaml build app
RELEASE_SHA="${TARGET_SHA}" docker compose -f compose.prod.yaml up -d app

docker compose -f compose.prod.yaml exec -T app php artisan migrate --force
docker compose -f compose.prod.yaml exec -T app php artisan optimize

echo "==> Running health check against ${HEALTH_URL}..."
HEALTHY="false"
for i in $(seq 1 12); do
    if curl -fsS --max-time 3 "${HEALTH_URL}" >/dev/null 2>&1; then
        HEALTHY="true"
        break
    fi
    echo "    Waiting for health check (${i}/12)..."
    sleep 2
done

if [[ "${HEALTHY}" == "true" ]]; then
    if [[ -n "${PREV_SHA}" && "${PREV_SHA}" != "${TARGET_SHA}" ]]; then
        echo "${PREV_SHA}" > "${PREVIOUS_SHA_FILE}"
    fi
    echo "${TARGET_SHA}" > "${CURRENT_SHA_FILE}"
    echo "==> Deploy healthy for ${TARGET_SHA}!"
    exit 0
fi

echo "!! Health check failed for ${TARGET_SHA}!" >&2

if [[ -n "${PREV_SHA}" ]] && docker image inspect "sretmi-backend:${PREV_SHA}" >/dev/null 2>&1; then
    echo "==> Rolling back to previous image sretmi-backend:${PREV_SHA}..." >&2
    RELEASE_SHA="${PREV_SHA}" docker compose -f compose.prod.yaml up -d --no-build app
    sleep 3
    if curl -fsS --max-time 3 "${HEALTH_URL}" >/dev/null 2>&1; then
        echo "==> Rollback to ${PREV_SHA} succeeded and passed health check." >&2
    else
        echo "!! Rollback to ${PREV_SHA} also failed health check!" >&2
    fi
else
    echo "!! No previous image found for automatic rollback." >&2
fi

exit 1

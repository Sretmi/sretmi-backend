#!/usr/bin/env bash
set -euo pipefail

BACKUP_BUCKET="${BACKUP_BUCKET:-sretmi-backups-prod}"
AWS_REGION="${AWS_REGION:-eu-north-1}"
DB_PATH="/srv/sretmi/data/database.sqlite"
MEDIA_PATH="/srv/sretmi/storage/app/public"

TIMESTAMP="$(date -u +%Y%m%d-%H%M%S)"
WORK_DIR="$(mktemp -d /tmp/sretmi-backup-XXXXXX)"
ARCHIVE="/tmp/sretmi-backup-${TIMESTAMP}.tar.gz"

cleanup() {
    rm -rf "${WORK_DIR}" "${ARCHIVE}"
}
trap cleanup EXIT

if [[ ! -f "${DB_PATH}" ]]; then
    echo "Database file not found at ${DB_PATH}" >&2
    exit 1
fi

sqlite3 "${DB_PATH}" ".backup '${WORK_DIR}/database.sqlite'"

INTEGRITY="$(sqlite3 "${WORK_DIR}/database.sqlite" "PRAGMA integrity_check;")"
if [[ "${INTEGRITY}" != "ok" ]]; then
    echo "SQLite integrity check failed before upload: ${INTEGRITY}" >&2
    exit 1
fi

mkdir -p "${WORK_DIR}/public"
if [[ -d "${MEDIA_PATH}" ]]; then
    cp -a "${MEDIA_PATH}/." "${WORK_DIR}/public/"
fi

tar -czf "${ARCHIVE}" -C "${WORK_DIR}" database.sqlite public

aws s3 cp "${ARCHIVE}" "s3://${BACKUP_BUCKET}/daily/sretmi-backup-${TIMESTAMP}.tar.gz" --region "${AWS_REGION}" --only-show-errors

echo "Backup uploaded: s3://${BACKUP_BUCKET}/daily/sretmi-backup-${TIMESTAMP}.tar.gz"

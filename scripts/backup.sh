#!/usr/bin/env bash

# Script Otomatis Pencadangan Database & Berkas: Chitra Vidya
# Menghasilkan arsip terkompresi .sql.gz dan .tar.gz untuk berkas unggahan

set -euo pipefail

BACKUP_DIR="${BACKUP_DIR:-/var/backups/chitravidya}"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
DB_NAME="${DB_DATABASE:-chitravidya}"
DB_USER="${DB_USERNAME:-chitravidya_user}"
DB_PASS="${DB_PASSWORD:-chitravidya_password}"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-3306}"

mkdir -p "${BACKUP_DIR}"

echo "[$(date)] Memulai pencadangan database ${DB_NAME}..."
mysqldump -h "${DB_HOST}" -P "${DB_PORT}" -u "${DB_USER}" -p"${DB_PASS}" \
    --single-transaction \
    --quick \
    --lock-tables=false \
    "${DB_NAME}" | gzip > "${BACKUP_DIR}/db_${DB_NAME}_${TIMESTAMP}.sql.gz"

echo "[$(date)] Database berhasil dicadangkan ke: ${BACKUP_DIR}/db_${DB_NAME}_${TIMESTAMP}.sql.gz"

echo "[$(date)] Mencadangkan berkas unggahan media dan majalah..."
tar -czf "${BACKUP_DIR}/uploads_${TIMESTAMP}.tar.gz" \
    -C storage/app \
    public private

echo "[$(date)] Berkas unggahan berhasil dicadangkan ke: ${BACKUP_DIR}/uploads_${TIMESTAMP}.tar.gz"

# Rotasi backup: hapus arsip yang lebih tua dari 14 hari
echo "[$(date)] Membersihkan arsip lama (> 14 hari)..."
find "${BACKUP_DIR}" -type f -name "*.gz" -mtime +14 -delete

echo "[$(date)] Proses pencadangan Chitra Vidya selesai dengan aman."


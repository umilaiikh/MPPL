#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
FILE="${1:?Usage: scripts/restore.sh path/to/backup.sql.gz}"
: "${DB_DATABASE:?Set DB_DATABASE in .env}"
: "${DB_USERNAME:?Set DB_USERNAME in .env}"
[[ -f "$FILE" ]] || { echo "File backup tidak ditemukan." >&2; exit 1; }
echo "PERINGATAN: database tujuan akan ditimpa. Pastikan ini lingkungan yang benar."
read -r -p "Ketik RESTORE untuk melanjutkan: " CONFIRM
[[ "$CONFIRM" == "RESTORE" ]] || exit 1
gunzip -c "$FILE" | MYSQL_PWD="${DB_PASSWORD:-}" mysql -h "${DB_HOST:-127.0.0.1}" -P "${DB_PORT:-3306}" -u "$DB_USERNAME" "$DB_DATABASE"
echo "Restore selesai. Jalankan pemeriksaan aplikasi dan data."

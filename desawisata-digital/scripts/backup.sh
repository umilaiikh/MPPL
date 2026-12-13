#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
: "${DB_DATABASE:?Set DB_DATABASE in .env}"
: "${DB_USERNAME:?Set DB_USERNAME in .env}"
BACKUP_DIR="${BACKUP_DIR:-storage/backups}"
mkdir -p "$BACKUP_DIR"
STAMP="$(date +%Y%m%d_%H%M%S)"
if [[ "${DB_CONNECTION:-mysql}" != "mysql" ]]; then echo "Script ini khusus MySQL/MariaDB." >&2; exit 1; fi
MYSQL_PWD="${DB_PASSWORD:-}" mysqldump -h "${DB_HOST:-127.0.0.1}" -P "${DB_PORT:-3306}" -u "$DB_USERNAME" --single-transaction --routines --triggers "$DB_DATABASE" | gzip > "$BACKUP_DIR/${DB_DATABASE}_${STAMP}.sql.gz"
find "$BACKUP_DIR" -type f -name '*.sql.gz' -mtime +14 -delete
echo "Backup selesai: $BACKUP_DIR/${DB_DATABASE}_${STAMP}.sql.gz"

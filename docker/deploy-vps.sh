#!/usr/bin/env bash
# Skrip deploy di VPS, dipasang sebagai ~/bin/koperasi-kamenwagama-deploy dan dipanggil oleh
# GitHub Actions lewat SSH forced command (key deploy hanya boleh menjalankan skrip ini).
#   stdin                 : arsip tar dari commit yang di-deploy (git archive), opsional berisi
#                           .deploy-secrets.env (KEY=VALUE dari GitHub Secrets)
#   SSH_ORIGINAL_COMMAND  : SHA commit
set -Eeuo pipefail

APP_DIR=/home/jogjacreativepro/koperasi-kamenwagama
CONTAINER=koperasi-kamenwagama
IMAGE=koperasi-kamenwagama
# Hanya key ini yang boleh ditulis ke .env.docker dari GitHub Secrets
ALLOWED_SECRETS='^(XENDIT_SECRET_KEY|XENDIT_WEBHOOK_TOKEN)$'

# Ganti baris KEY=... di file env, atau tambahkan di akhir jika belum ada
upsert_env() {
    local file="$1" tmp
    tmp="$(mktemp)"
    KEY="$2" VALUE="$3" awk '
        BEGIN { k = ENVIRON["KEY"]; v = ENVIRON["VALUE"] }
        index($0, k "=") == 1 { print k "=" v; done = 1; next }
        { print }
        END { if (!done) print k "=" v }
    ' "$file" > "$tmp"
    cat "$tmp" > "$file" # tulis ulang isi tanpa mengubah permission file
    rm -f "$tmp"
}

SHA="${SSH_ORIGINAL_COMMAND:-}"
if [[ ! "$SHA" =~ ^[0-9a-f]{7,40}$ ]]; then
    echo "SHA commit tidak valid: '$SHA'" >&2
    exit 2
fi

# Satu deploy dalam satu waktu
exec 9>/tmp/koperasi-kamenwagama-deploy.lock
flock -w 600 9

STAGE="$(mktemp -d)"
trap 'rm -rf "$STAGE"' EXIT

echo "==> Menerima kode commit ${SHA:0:7}"
tar -x -C "$STAGE"

if [[ -f "$STAGE/.deploy-secrets.env" ]]; then
    while IFS='=' read -r key value; do
        if [[ "$key" =~ $ALLOWED_SECRETS ]]; then
            upsert_env "$APP_DIR/.env.docker" "$key" "$value"
            echo "==> $key diperbarui di .env.docker"
        fi
    done < "$STAGE/.deploy-secrets.env"
    rm -f "$STAGE/.deploy-secrets.env"
fi

# File konfigurasi server (.env, .env.docker) tidak ikut ditimpa/dihapus
rsync -a --delete --exclude=/.env --exclude=/.env.docker --exclude=/REVISION "$STAGE"/ "$APP_DIR"/
cd "$APP_DIR"

if docker image inspect "$IMAGE:latest" >/dev/null 2>&1; then
    docker tag "$IMAGE:latest" "$IMAGE:previous"
fi

echo "==> Build & restart container"
docker compose up -d --build 2>&1 | tail -n 5

echo "==> Health check"
for _ in $(seq 1 45); do
    if docker exec "$CONTAINER" wget -q -O /dev/null http://127.0.0.1/up 2>/dev/null; then
        echo "$SHA" > REVISION
        docker image prune -f >/dev/null
        echo "==> Deploy ${SHA:0:7} berhasil"
        exit 0
    fi
    sleep 2
done

echo "==> Health check GAGAL, log container:" >&2
docker logs --tail 40 "$CONTAINER" >&2 || true

if docker image inspect "$IMAGE:previous" >/dev/null 2>&1; then
    echo "==> Rollback ke versi sebelumnya" >&2
    docker tag "$IMAGE:previous" "$IMAGE:latest"
    docker compose up -d --no-build 2>&1 | tail -n 3 >&2
fi
exit 1

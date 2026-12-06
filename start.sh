#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
APP_DIR="${ROOT_DIR}/papiama"
PMA_DIR="/opt/homebrew/share/phpmyadmin"
LARAVEL_PORT="${LARAVEL_PORT:-8000}"
PMA_PORT="${PMA_PORT:-8080}"

PIDS=()
TUNNEL_LOG="$(mktemp -t papiama-tunnel.XXXXXX.log)"

cleanup() {
    echo ""
    echo "🛑 Menghentikan layanan yang dijalankan oleh start.sh..."
    for pid in "${PIDS[@]:-}"; do
        if [ -n "$pid" ] && kill -0 "$pid" 2>/dev/null; then
            kill "$pid" 2>/dev/null || true
        fi
    done
    rm -f "$TUNNEL_LOG"
    echo "✅ Selesai. (MySQL tetap berjalan di background via Homebrew)"
}
trap cleanup INT TERM EXIT

is_port_open() {
    local port="$1"
    lsof -iTCP:"$port" -sTCP:LISTEN -n -P >/dev/null 2>&1
}

echo "============================================================"
echo "🚀 Papiama Instagram Analytics — Auto Launcher"
echo "============================================================"

# 1. Pastikan Homebrew PATH tersedia (Apple Silicon & Intel Mac)
export PATH="/opt/homebrew/bin:/usr/local/bin:$PATH"

# 2. Pastikan MySQL menyala & database papiama ada
echo "1/5 Memeriksa MySQL..."
if ! is_port_open 3306; then
    echo "    → Menyalakan MySQL via Homebrew..."
    brew services start mysql >/dev/null
    for i in $(seq 1 15); do
        if is_port_open 3306; then
            break
        fi
        sleep 1
    done
fi

if ! is_port_open 3306; then
    echo "❌ MySQL gagal menyala di port 3306. Cek dengan: brew services list"
    exit 1
fi

mysql -h 127.0.0.1 -u root -e "CREATE DATABASE IF NOT EXISTS papiama CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" >/dev/null
echo "    ✅ MySQL aktif & database 'papiama' siap."

# 3. Pastikan migrasi & data dummy sudah terisi
echo "2/5 Memeriksa migrasi & data dummy Laravel..."
cd "$APP_DIR"

if [ ! -d "vendor" ]; then
    composer install --no-interaction
fi

php artisan migrate --force >/dev/null

USER_COUNT="$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo \App\Models\User::count();
')"

if [ "${USER_COUNT:-0}" = "0" ]; then
    echo "    → Database kosong, mengisi data dummy (@papiama)..."
    php artisan db:seed --force >/dev/null
    echo "    ✅ Database ter-migrasi & data dummy berhasil diisi."
else
    echo "    ✅ Database ter-migrasi & sudah berisi data (${USER_COUNT} pengguna)."
fi

# 4. Build aset produksi (Vite) & hapus public/hot agar CSS/JS lancar via Cloudflare Tunnel
echo "3/5 Build aset frontend (Vite)..."
rm -f public/hot
npm run build >/dev/null
echo "    ✅ Aset frontend siap."

# 5. Jalankan Laravel Server (port 8000)
echo "4/5 Menjalankan Laravel & phpMyAdmin..."
if is_port_open "$LARAVEL_PORT"; then
    echo "    ℹ️  Laravel sudah berjalan di http://127.0.0.1:${LARAVEL_PORT}"
else
    php artisan serve --host=127.0.0.1 --port="$LARAVEL_PORT" >/tmp/papiama-laravel.log 2>&1 &
    PIDS+=("$!")
    for i in $(seq 1 15); do
        if is_port_open "$LARAVEL_PORT"; then
            break
        fi
        sleep 0.5
    done
    echo "    ✅ Laravel aktif di http://127.0.0.1:${LARAVEL_PORT}"
fi

# Jalankan phpMyAdmin (lokal saja, port 8080)
if [ -d "$PMA_DIR" ]; then
    mkdir -p /tmp/phpmyadmin
    if is_port_open "$PMA_PORT"; then
        echo "    ℹ️  phpMyAdmin sudah berjalan di http://127.0.0.1:${PMA_PORT}"
    else
        php -d error_reporting="E_ALL & ~E_DEPRECATED" -S "127.0.0.1:${PMA_PORT}" -t "$PMA_DIR" >/tmp/papiama-pma.log 2>&1 &
        PIDS+=("$!")
        sleep 0.5
        echo "    ✅ phpMyAdmin aktif di http://127.0.0.1:${PMA_PORT}"
    fi
else
    echo "    ⚠️  phpMyAdmin tidak ditemukan di ${PMA_DIR} (lewati)."
fi

# 6. Jalankan Cloudflare Quick Tunnel
echo "5/5 Menjalankan Cloudflare Quick Tunnel..."
if ! command -v cloudflared >/dev/null 2>&1; then
    echo "❌ cloudflared tidak ditemukan. Install dengan: brew install cloudflared"
    exit 1
fi

cloudflared tunnel --url "http://127.0.0.1:${LARAVEL_PORT}" >"$TUNNEL_LOG" 2>&1 &
TUNNEL_PID="$!"
PIDS+=("$TUNNEL_PID")

PUBLIC_URL=""
for i in $(seq 1 30); do
    if ! kill -0 "$TUNNEL_PID" 2>/dev/null; then
        echo "❌ Cloudflare Tunnel berhenti tak terduga. Log:"
        cat "$TUNNEL_LOG"
        exit 1
    fi
    PUBLIC_URL="$(grep -oE 'https://[a-zA-Z0-9-]+\.trycloudflare\.com' "$TUNNEL_LOG" | head -n 1 || true)"
    if [ -n "$PUBLIC_URL" ]; then
        break
    fi
    sleep 1
done

echo ""
echo "============================================================"
echo "✅ SEMUA LAYANAN AKTIF!"
echo "============================================================"
if [ -n "$PUBLIC_URL" ]; then
    echo "🌐 Web Publik (Share) : ${PUBLIC_URL}"
    echo "   Halaman Rekomendasi: ${PUBLIC_URL}/rekomendasi"
else
    echo "🌐 Web Publik         : (menunggu URL di log...)"
fi
echo "💻 Web Lokal          : http://127.0.0.1:${LARAVEL_PORT}"
echo "🗄️  phpMyAdmin (lokal) : http://127.0.0.1:${PMA_PORT} (user: root, pass: kosong)"
echo "🔑 Login Demo         : admin@papiama.test / password"
echo "                        marketing@papiama.test / password"
echo "------------------------------------------------------------"
echo "Tekan Ctrl+C untuk menghentikan semua layanan."
echo "============================================================"

# Tahan proses sampai Ctrl+C
wait "$TUNNEL_PID"

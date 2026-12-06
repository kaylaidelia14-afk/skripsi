#!/usr/bin/env bash
set -euo pipefail

DOCS_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
HTML_FILE="${DOCS_DIR}/dokumentasi-skripsi.html"
PDF_FILE="${DOCS_DIR}/dokumentasi-skripsi-papiama.pdf"

if [ ! -f "$HTML_FILE" ]; then
    echo "❌ File HTML tidak ditemukan: ${HTML_FILE}"
    exit 1
fi

CHROME_BIN=""
for candidate in \
    "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome" \
    "/Applications/Chromium.app/Contents/MacOS/Chromium" \
    "/Applications/Microsoft Edge.app/Contents/MacOS/Microsoft Edge" \
    "/Applications/Brave Browser.app/Contents/MacOS/Brave Browser" \
    "$(command -v google-chrome 2>/dev/null || true)" \
    "$(command -v chromium 2>/dev/null || true)"; do
    if [ -n "$candidate" ] && [ -x "$candidate" ]; then
        CHROME_BIN="$candidate"
        break
    fi
done

if [ -z "$CHROME_BIN" ]; then
    echo "❌ Browser berbasis Chromium/Chrome tidak ditemukan."
    echo "   Silakan buka ${HTML_FILE} di browser lalu klik tombol 'Export PDF (A4)'."
    exit 1
fi

echo "📄 Mengonversi dokumentasi HTML ke PDF A4..."
"$CHROME_BIN" \
    --headless=new \
    --disable-gpu \
    --no-sandbox \
    --no-pdf-header-footer \
    --print-to-pdf="$PDF_FILE" \
    "file://${HTML_FILE}" 2>/dev/null

if [ -f "$PDF_FILE" ]; then
    SIZE="$(du -h "$PDF_FILE" | cut -f1)"
    echo "✅ PDF berhasil dibuat: ${PDF_FILE} (${SIZE})"
else
    echo "❌ Gagal membuat PDF."
    exit 1
fi

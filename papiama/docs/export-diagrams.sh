#!/usr/bin/env bash
set -euo pipefail

DOCS_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
HTML_FILE="${DOCS_DIR}/dokumentasi-skripsi.html"
OUT_DIR="${DOCS_DIR}/gambar-skripsi"
TMP_DIR="$(mktemp -d -t papiama-diagrams.XXXXXX)"

cleanup() { rm -rf "$TMP_DIR"; }
trap cleanup EXIT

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

mkdir -p "$OUT_DIR"

# Ekstrak semua <svg> dari .diagram-box menjadi file .svg mandiri + wrapper HTML berdimensi pas
php -r '
$htmlFile = $argv[1];
$outDir = $argv[2];
$tmpDir = $argv[3];
$html = file_get_contents($htmlFile);

// Ekstrak setiap blok diagram-box dengan regex akurat (mempertahankan camelCase viewBox SVG!)
preg_match_all("/<div class=\"diagram-box\"(?:\s+data-filename=\"([^\"]+)\")?[^>]*>.*?(<svg\b[^>]*>.*?<\/svg>)/s", $html, $matches, PREG_SET_ORDER);

$manifest = [];
foreach ($matches as $i => $m) {
    $name = $m[1] !== "" ? $m[1] : sprintf("%02d-diagram", $i + 1);
    $svg = $m[2];

    preg_match("/viewBox=\"([^\"]+)\"/", $svg, $vbMatch);
    $vb = isset($vbMatch[1]) ? preg_split("/\s+/", trim($vbMatch[1])) : [0, 0, 920, 400];
    $x = (int) ($vb[0] ?? 0);
    $y = (int) ($vb[1] ?? 0);
    $w = (int) ($vb[2] ?? 920);
    $h = (int) ($vb[3] ?? 400);

    // Tambah margin putih 20px di setiap sisi agar gambar terlihat rapi saat ditempel di Microsoft Word
    $pad = 20;
    $outW = $w + ($pad * 2);
    $outH = $h + ($pad * 2);

    // Pastikan SVG memiliki font-family standar & latar putih
    $styleAndBg = "<style>text { font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif; }</style>"
        . "<rect x=\"{$x}\" y=\"{$y}\" width=\"{$w}\" height=\"{$h}\" fill=\"#ffffff\"/>";

    $standaloneSvg = preg_replace("/<svg\b([^>]*)>/", "<svg$1 width=\"{$w}\" height=\"{$h}\">{$styleAndBg}", $svg, 1);
    file_put_contents("{$outDir}/{$name}.svg", "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n" . $standaloneSvg);

    // Wrapper HTML pas ukuran agar Chrome headless screenshot tepat tanpa cropping
    $wrapHtml = "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><style>"
        . "html,body{margin:0;padding:0;background:#fff;width:{$outW}px;height:{$outH}px;overflow:hidden;}"
        . "body{display:flex;align-items:center;justify-content:center;}"
        . "svg{display:block;width:{$w}px;height:{$h}px;}"
        . "</style></head><body>{$standaloneSvg}</body></html>";
    file_put_contents("{$tmpDir}/{$name}.html", $wrapHtml);

    $manifest[] = "{$name}|{$outW}|{$outH}";
}
file_put_contents("{$tmpDir}/manifest.txt", implode("\n", $manifest) . "\n");
echo "Diekstrak " . count($manifest) . " diagram SVG ke {$outDir}\n";
' "$HTML_FILE" "$OUT_DIR" "$TMP_DIR"

if [ -z "$CHROME_BIN" ]; then
    echo "⚠️  Chrome tidak ditemukan — file SVG sudah dibuat, tapi render PNG HD dilewati."
    exit 0
fi

echo "🖼️  Merender semua diagram ke PNG HD (3x ~300 DPI)..."
while IFS='|' read -r name w h || [ -n "${name:-}" ]; do
    [ -z "$name" ] && continue
    "$CHROME_BIN" \
        --headless=new \
        --disable-gpu \
        --no-sandbox \
        --hide-scrollbars \
        --force-device-scale-factor=3 \
        --window-size="${w},${h}" \
        --screenshot="${OUT_DIR}/${name}.png" \
        "file://${TMP_DIR}/${name}.html" 2>/dev/null
    size="$(du -h "${OUT_DIR}/${name}.png" | cut -f1)"
    echo "   ✅ ${name}.png (${w}x${h} @3x · ${size})"
done < "${TMP_DIR}/manifest.txt"

echo ""
echo "🎉 Selesai! Semua gambar siap pakai tersimpan di:"
echo "   ${OUT_DIR}"

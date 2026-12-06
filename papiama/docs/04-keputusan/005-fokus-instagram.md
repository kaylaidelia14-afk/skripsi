# 005. Fokus hanya pada Instagram
Tanggal: 2026-12-06 · Status: Diterima

## Konteks
Rencana awal mencakup website, Instagram, dan TikTok. Pemilik proyek memutuskan fokus ke Instagram.

## Keputusan
Sumber data hanya **Instagram Graph API** (akun Business/Creator). Tabel `sources` diganti
`instagram_accounts`; `contents` → `posts`; `tags` → `hashtags` (diambil dari caption);
ditambah `account_metrics` untuk insight akun (followers, reach).

## Konsekuensi
- Insight postingan berupa total kumulatif → disimpan sebagai snapshot harian, angka harian dihitung dari selisih.
- Kategori tidak tersedia dari Instagram → diklasifikasi dari hashtag/kata kunci caption.
- Koneksi asli butuh Meta App + akun Business/Creator + access token (diperbarui ±60 hari).
- Menambah platform lain nanti memerlukan perubahan skema (ADR baru).

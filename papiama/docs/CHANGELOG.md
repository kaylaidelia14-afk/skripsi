# Changelog

## [Belum Rilis]
### Ditambahkan
- Inisialisasi proyek Laravel 13
- Dokumentasi fase 1 (perencanaan): gambaran proyek, kebutuhan, tech stack, ERD, kontrak API,
  metode analisis & rekomendasi, rancangan UI, roadmap 3 fase, spesifikasi fitur 001–006
- Data dummy Instagram (@papiama: 46 postingan, 2.160 snapshot insight, 90 hari insight akun) + generator
- Halaman Kategori (kata kunci klasifikasi + pratinjau klasifikasi ulang) dan ubah kategori manual di detail postingan
- Tampilan grid ala Instagram di halaman Postingan

### Diubah
- Ruang lingkup difokuskan **hanya ke Instagram** ([ADR 005](04-keputusan/005-fokus-instagram.md)):
  `sources` → `instagram_accounts`, `contents` → `posts`, `tags` → `hashtags`,
  `content_metrics` → `post_metrics` (snapshot kumulatif), tambah `account_metrics`
- Fitur 002 menjadi "Akun Instagram", 005 menjadi "Analisis Postingan"
- **UI fase 2 disesuaikan ke Instagram**: Konten → Postingan (`/postingan`), Sumber Data → Akun Instagram (`/akun`),
  dashboard memakai insight akun (views, reach, followers) dan views per format; analisis per format/hashtag/panjang caption;
  skor popularitas memakai views 7 hari pertama; nama aplikasi "Papiama Instagram Analytics", locale `id`, zona waktu Asia/Jakarta

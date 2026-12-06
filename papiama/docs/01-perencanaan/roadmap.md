# Roadmap

Status: ⬜ Belum mulai · 🟡 Dikerjakan · ✅ Selesai
Estimasi durasi hanya perkiraan awal.

## Fase 1 — Perencanaan 🟡
| Pekerjaan | Dokumen | Status |
|---|---|---|
| Gambaran proyek & kebutuhan (fokus Instagram) | [gambaran-proyek](gambaran-proyek.md), [kebutuhan](kebutuhan.md) | ✅ |
| Tech stack & arsitektur | [arsitektur](arsitektur.md) | ✅ |
| Rancangan database & relasi | [database](../03-teknis/database.md) | ✅ |
| Data dummy Instagram | [05-data-dummy](../05-data-dummy/) | ✅ |
| Kontrak Instagram Graph API (mock) | [api](../03-teknis/api.md) | ✅ |
| Metode analisis & rekomendasi | [algoritma-analisis](../03-teknis/algoritma-analisis.md) | ✅ |
| Rancangan UI (wireframe) | [rancangan-ui](rancangan-ui.md) | ✅ |
| Spesifikasi fitur 001–006 | [02-fitur](../02-fitur/) | ✅ |
| Review & persetujuan seluruh dokumen | — | ⬜ |

## Fase 2 — Pengembangan UI 🟡
Prototipe UI memakai **data dummy JSON** (`App\Services\DummyAnalyticsService`) dan login demo berbasis session
(password semua akun demo: `password`). Perubahan di UI (akun, kategori, status rekomendasi) hanya tersimpan di session.

| Pekerjaan | Status |
|---|---|
| Setup Tailwind, Livewire, layout utama (sidebar + header) | ✅ |
| Halaman Login (+ login cepat demo admin/analis) | ✅ |
| Dashboard (5 kartu, tren views & reach, followers, kategori, format, top postingan, rekomendasi) | ✅ |
| Postingan (grid ala Instagram + tabel, filter, urutan) & Detail Postingan (ubah kategori manual) | ✅ |
| Analisis (format, kategori, hashtag, panjang caption, heatmap waktu posting) | ✅ |
| Rekomendasi (status diterima/ditolak/dibuat) | ✅ |
| Akun Instagram, Log Sinkronisasi, Kategori (kata kunci + pratinjau klasifikasi ulang) | ✅ |
| Pengguna (admin) | ✅ |
| Review UI bersama tim & perbaikan | ⬜ |

## Fase 3 — Backend & Database (estimasi ± 3 minggu)
| Pekerjaan | Status |
|---|---|
| Migrasi tabel + model + relasi Eloquent | ⬜ |
| Seeder dari data dummy | ⬜ |
| Autentikasi & peran (ganti login demo session dengan Fortify + tabel `users`) | ⬜ |
| API tiruan Instagram + `InstagramClient` | ⬜ |
| Sinkronisasi (postingan, snapshot insight, insight akun) + parser hashtag + kategori otomatis | ⬜ |
| `AnalyticsService` (selisih snapshot → angka harian, agregasi, cache) | ⬜ |
| `RecommendationEngine` + job harian | ⬜ |
| Ganti `DummyAnalyticsService` dengan query database (UI fase 2 tetap dipakai) | ⬜ |
| Feature test semua fitur | ⬜ |

## Fase Lanjutan (backlog)
- Koneksi ke Instagram Graph API asli (Meta App, login Facebook/Instagram, review izin)
- Insight Stories (disimpan sebelum 24 jam hilang)
- Demografi followers (usia, kota)
- Ide caption berbantuan AI dari rekomendasi
- Export laporan PDF/Excel bulanan

# Dokumentasi Papiama Instagram Analytics

Aplikasi untuk menganalisis akun **Instagram** Papiama (restoran) lewat Instagram Graph API,
menemukan postingan yang paling diminati, dan merekomendasikan postingan berikutnya.

**Mulai baca:** [Gambaran Proyek](01-perencanaan/gambaran-proyek.md) → [Roadmap](01-perencanaan/roadmap.md)

## Struktur

| Folder | Isi |
|---|---|
| [01-perencanaan](01-perencanaan/) | Gambaran proyek, kebutuhan, arsitektur & tech stack, rancangan UI, roadmap |
| [02-fitur](02-fitur/) | Spesifikasi tiap fitur (satu file per fitur) |
| [03-teknis](03-teknis/) | Database & relasi, kontrak Instagram API, metode analisis, konvensi kode, setup |
| [04-keputusan](04-keputusan/) | Catatan keputusan teknis (ADR) |
| [05-data-dummy](05-data-dummy/) | Data dummy Instagram (JSON) + skrip pembuatnya |
| [CHANGELOG.md](CHANGELOG.md) | Riwayat perubahan |

## Fase
1. **Perencanaan** — dokumen ini
2. **Pengembangan UI** — memakai data dummy JSON
3. **Backend & Database** — migrasi, seeder, sinkronisasi Instagram API, analitik, rekomendasi

## Alur Kerja Fitur Baru
1. Salin `02-fitur/_template-fitur.md` → `02-fitur/NNN-nama-fitur.md`
2. Isi tujuan, kebutuhan, desain teknis → **Draft** → review → **Disetujui**
3. Kerjakan → **Dikerjakan** → **Selesai**, catat di `CHANGELOG.md`

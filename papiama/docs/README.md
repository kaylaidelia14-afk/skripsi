# Dokumentasi Papiama Instagram Analytics

Aplikasi untuk menganalisis akun **Instagram** Papiama (restoran) lewat Instagram Graph API,
menemukan postingan yang paling diminati, dan merekomendasikan postingan berikutnya.

**Mulai baca:** [Dokumentasi Lengkap Skripsi (HTML + Export PDF)](dokumentasi-skripsi.html) · [Versi PDF](dokumentasi-skripsi-papiama.pdf) · [Gambaran Proyek](01-perencanaan/gambaran-proyek.md)

## Struktur

| Folder / File | Isi |
|---|---|
| [dokumentasi-skripsi.html](dokumentasi-skripsi.html) | **Dokumentasi lengkap FE, BE, ERD, Analisis Sistem (PIECES, UML: Use Case, Activity, Sequence, Class, DFD 0 & 1, Flowchart), Algoritma & Pengujian + Export PDF A4 & Download PNG HD per diagram** |
| [export-pdf.sh](export-pdf.sh) | Skrip CLI ekspor otomatis ke `dokumentasi-skripsi-papiama.pdf` (`composer run docs:pdf`) |
| [gambar-skripsi/](gambar-skripsi/) | **10 file gambar PNG HD (~300 DPI) + 10 SVG siap tempel ke Word/Skripsi** (`composer run docs:images`) |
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

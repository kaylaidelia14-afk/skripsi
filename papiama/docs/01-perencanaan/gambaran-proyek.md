# Gambaran Proyek — Papiama Instagram Analytics

## Latar Belakang
Papiama adalah restoran yang aktif mempublikasikan konten di **Instagram** (foto menu, carousel
promo, reels). Saat ini belum ada cara terpusat untuk melihat **postingan mana yang paling diminati**,
dan keputusan konten berikutnya masih berdasarkan perkiraan.

## Tujuan
1. Mengambil data postingan & insight akun Instagram Papiama secara otomatis lewat API.
2. Menganalisis postingan paling diminati berdasarkan **format (foto/carousel/reels), kategori,
   hashtag, dan waktu posting**.
3. Memberikan **rekomendasi postingan berikutnya** beserta alasannya (berbasis data).
4. Menyajikan semuanya dalam dashboard yang mudah dibaca tim marketing.

## Target Pengguna
| Peran | Deskripsi | Kebutuhan utama |
|---|---|---|
| Admin | Pengelola sistem | Kelola pengguna, hubungkan akun Instagram, jalankan sinkronisasi |
| Analis / Marketing | Tim konten restoran | Lihat dashboard, analisis performa, tindak lanjuti rekomendasi |

## Ruang Lingkup
**Termasuk:**
- Integrasi Instagram Graph API (tahap awal: API tiruan / mock dengan data dummy)
- Akun Instagram **Business/Creator** (syarat API insight dari Meta); mendukung lebih dari 1 akun
- Postingan feed (foto, carousel) dan reels
- Insight akun harian (followers, reach, kunjungan profil)
- Dashboard, analisis, dan rekomendasi berbasis aturan

**Tidak termasuk (untuk saat ini):**
- Platform lain (website, TikTok, dll.)
- Stories (insight hanya tersedia 24 jam — masuk backlog)
- Memposting langsung ke Instagram
- Analisis kompetitor / akun lain
- Rekomendasi berbasis AI (rencana fase lanjutan)

## Indikator Keberhasilan
- Data terbaru tersinkron otomatis tiap hari tanpa input manual
- Tim bisa melihat 10 postingan teratas & format terbaik dalam < 3 klik
- Setiap rekomendasi memiliki alasan yang bisa ditelusuri ke data

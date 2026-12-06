# Data Dummy Instagram

Data tiruan akun **@papiama** untuk **UI fase 2** (dibaca sebagai JSON) dan **seeder fase 3**.
Semua angka, caption, dan link fiktif.

Buat ulang (hasil selalu sama karena seed tetap):
```bash
php docs/05-data-dummy/generate.php
```

| File | Tabel | Jumlah |
|---|---|---|
| users.json | users | 2 (admin, analis) — password seeder: `password` |
| instagram_accounts.json | instagram_accounts | 1 (@papiama, token dummy) |
| account_metrics.json | account_metrics | 90 hari (followers 11.803 → 12.600) |
| categories.json | categories (+ `keywords`) | 6 |
| hashtags.json | hashtags | 28 |
| posts.json | posts + hashtag_post (`hashtag_ids`) | 46 (13 foto, 17 carousel, 16 reels) |
| post_metrics.json | post_metrics (snapshot **kumulatif** harian) | 2.160 |
| recommendations.json | recommendations + pivot (`hashtag_ids`, `post_ids`) | 3 contoh |
| sync_logs.json | sync_logs | 2 (1 gagal, 1 berhasil) |

Periode data: 7 Sep – 5 Des 2026.

## Pola yang Sengaja Dibentuk
- **Format**: reels views terbanyak (±2× foto); carousel engagement rate tertinggi
- **Kategori**: Menu Baru > Promo & Diskon > Resep & Tips > Behind The Scene > Testimoni ≈ Event
- **Save rate**: Resep & Tips tertinggi · **Share rate**: Promo & Event tertinggi
- **Hashtag**: #pedas, #viral, #diskon, #seafood, #dessert menaikkan views
- **Waktu posting**: 18.00–20.00 terbaik, 11.00–12.00 kedua; Sabtu–Minggu lebih tinggi
- Views postingan menurun cepat setelah 3–7 hari (wajar di Instagram)

## Ringkasan Saat Ini (total views per postingan)
| Format | Postingan | Rata-rata views | Rata-rata ER |
|---|---|---|---|
| Reels | 16 | 39.976 | 5,55% |
| Carousel | 17 | 20.543 | 6,54% |
| Foto | 13 | 15.814 | 5,59% |

| Kategori | Postingan | Rata-rata views | Rata-rata ER |
|---|---|---|---|
| Menu Baru | 13 | 37.530 | 6,18% |
| Promo & Diskon | 10 | 25.851 | 6,35% |
| Resep & Tips | 7 | 24.748 | 5,67% |
| Behind The Scene | 7 | 18.028 | 5,26% |
| Testimoni | 4 | 17.070 | 5,67% |
| Event | 5 | 16.065 | 5,93% |

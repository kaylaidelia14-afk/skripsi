# [006] Rekomendasi Konten

| | |
|---|---|
| Status | Draft |
| Dibuat | 2026-12-06 |
| Kebutuhan | F-11, F-12 |

## 1. Tujuan
Memberi saran postingan Instagram berikutnya yang paling berpeluang diminati, lengkap dengan alasannya.

## 2. User Story
- Sebagai **analis**, saya ingin ide postingan (kategori, format, hashtag, hari & jam) beserta alasannya.
- Sebagai **analis**, saya ingin menandai rekomendasi diterima, ditolak, atau sudah dibuat.

## 3. Kriteria Penerimaan
- [ ] Dibuat otomatis setelah sinkronisasi harian; bisa dipicu manual
- [ ] Isi: judul ide, kategori, format, hashtag, hari & jam, skor 0–100, alasan, 3 postingan referensi
- [ ] Tidak duplikat dengan rekomendasi `baru`/`diterima` dalam 14 hari
- [ ] Ubah status (tercatat siapa yang mengubah); filter berdasarkan status

## 4. Desain Teknis
- `RecommendationEngine` sesuai [algoritma-analisis.md §4](../03-teknis/algoritma-analisis.md)
- Tabel `recommendations`, `post_recommendation`, `hashtag_recommendation`

## 5. Pengujian
- [ ] Dengan data dummy: rekomendasi teratas → reels, Promo/Menu Baru, jam 18–20
- [ ] Dijalankan 2x tidak membuat duplikat

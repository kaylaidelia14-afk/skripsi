# [005] Analisis Postingan

| | |
|---|---|
| Status | Draft |
| Dibuat | 2026-12-06 |
| Kebutuhan | F-08, F-09, F-10 |

## 1. Tujuan
Mengetahui **postingan mana yang paling diminati** dan **kenapa** (format, kategori, hashtag, caption, waktu posting).

## 2. User Story
- Sebagai **analis**, saya ingin mengurutkan postingan berdasarkan views/engagement.
- Sebagai **analis**, saya ingin tahu format, hashtag, dan jam posting mana yang paling efektif.

## 3. Kriteria Penerimaan
**Daftar Postingan**
- [ ] Tampilan grid (ala Instagram) & tabel; ikon format; views & ER di tiap kartu
- [ ] Filter format, kategori, hashtag, periode; cari caption; urut views/reach/ER/skor/tanggal
**Detail Postingan**
- [ ] Thumbnail, caption, hashtag, kategori (bisa diubah), link ke Instagram
- [ ] Grafik pertumbuhan views/reach sejak diposting; save & share rate; avg watch time (reels)
**Halaman Analisis (tab)**
- [ ] Format / Kategori / Hashtag / Panjang Caption: rata-rata views 7 hari, ER, indeks performa
- [ ] Waktu Posting: heatmap hari × jam
- [ ] Label "data sedikit" untuk kelompok < 3 postingan

## 4. Desain Teknis
- Rumus: [algoritma-analisis.md](../03-teknis/algoritma-analisis.md)
- Livewire `Posts\Index`, `Posts\Show`, `Analysis`

## 5. Pengujian
- [ ] Dengan data dummy: format teratas = reels; kategori teratas = Promo & Diskon / Menu Baru

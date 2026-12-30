# Metode Analisis & Rekomendasi (Instagram)

## 1. Metrik Dasar
| Metrik | Rumus |
|---|---|
| Interaksi | likes + comments + shares + saves |
| **Engagement Rate by Reach (ERR)** | (likes + comments + shares + saves) ÷ **reach** × 100% (standar umum Instagram; 0 jika reach ≤ 0) |
| Views/reach harian postingan | selisih snapshot kumulatif hari ini − kemarin |
| Performa 7 hari | nilai snapshot pada hari ke-7 setelah posting — **dipakai untuk membandingkan postingan secara adil** (postingan baru vs lama) |
| Save rate | saves ÷ reach (konten "layak disimpan", mis. resep) |
| Share rate | shares ÷ reach (konten "layak dibagikan", mis. promo) |
| Pertumbuhan followers | followers akhir periode − awal periode |

## 2. Skor Popularitas Postingan (0–100)
Komponen dinormalisasi min–max dalam periode:
```
skor = 35% × views_7hari_norm
     + 30% × ERR_norm
     + 15% × reach_7hari_norm
     + 20% × (save_rate + share_rate)_norm
```
Postingan < 7 hari memakai nilai terakhirnya dan diberi label "baru".

## 3. Analisis Kelompok
Dihitung untuk **format** (foto/carousel/reels), **kategori**, **hashtag**, **panjang caption**
(pendek < 80, sedang 80–200, panjang > 200 karakter), dan **slot waktu** (hari × jam):
- rata-rata views 7 hari, rata-rata ERR
- **indeks performa** = rata-rata views kelompok ÷ rata-rata semua postingan
- kelompok < 3 postingan → label "data sedikit", bobot dikurangi

## 4. Mesin Rekomendasi (rule-based)
Dijalankan harian atas 90 hari terakhir, per akun:
1. Ambil **3 kategori** dengan indeks performa tertinggi.
2. Untuk tiap kategori pilih **format** dengan indeks tertinggi.
3. Pilih **2–3 hashtag** dengan ERR tertinggi dalam kategori tersebut.
4. Pilih **slot waktu** (hari + jam) dengan rata-rata views tertinggi.
5. Skor:
   ```
   skor = 35% indeks kategori + 25% indeks format + 20% ERR hashtag + 20% indeks slot
   ```
6. Tambah **1 rekomendasi "peluang"**: kategori jarang diposting tapi ERR/save rate di atas rata-rata.
7. Simpan 3 postingan terbaik sebagai **referensi**.
8. Lewati jika identik dengan rekomendasi `baru`/`diterima` dalam 14 hari terakhir.

Contoh alasan:
> **Reels** mendapat 2,1× views dibanding foto; kategori **Menu Baru** 34% di atas rata-rata;
> **#pedas** ERR 8,9%; posting **Sabtu 19.00** rata-rata views tertinggi.

## 5. Klasifikasi Kategori Otomatis
1. Ambil hashtag & kata dari caption (huruf kecil).
2. Cocokkan dengan `categories.keywords`; kategori dengan kecocokan terbanyak dipilih.
3. Tidak ada yang cocok → `category_id = null` ("Belum dikategorikan"), analis bisa mengisi manual.
4. Jika analis mengubah manual → `category_locked = true`.

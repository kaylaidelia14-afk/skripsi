# [003] Sinkronisasi Data Instagram

| | |
|---|---|
| Status | Draft |
| Dibuat | 2026-12-06 |
| Kebutuhan | F-04, F-05, F-06, NF-04 |

## 1. Tujuan
Postingan, insight postingan, dan insight akun masuk ke database setiap hari secara otomatis.

## 2. User Story
- Sebagai **admin**, saya ingin data tersinkron otomatis setiap hari dan bisa dijalankan manual.
- Sebagai **analis**, saya ingin postingan otomatis terkategori dan bisa saya koreksi.

## 3. Kriteria Penerimaan
- [ ] Scheduler 02.00: sinkron semua akun aktif
- [ ] Postingan baru disimpan; postingan lama diperbarui (upsert `ig_media_id`)
- [ ] Snapshot insight disimpan per postingan per hari (upsert `(post_id, date)`) untuk postingan ≤ 90 hari
- [ ] Insight akun harian disimpan (upsert `(account, date)`)
- [ ] Hashtag diambil dari caption; kategori otomatis dari `categories.keywords` kecuali `category_locked`
- [ ] Kolom cache `posts.views/reach/engagement_rate` diperbarui
- [ ] Log di `sync_logs`; gagal → retry 3x; token kedaluwarsa → akun ditandai
- [ ] Halaman Kategori: admin kelola kategori & kata kunci; tombol "klasifikasi ulang"

## 4. Desain Teknis
- `SyncInstagramAccountJob` → `InstagramClient` → `CaptionParser` (regex `#[\p{L}\p{N}_]+`) → `CategoryClassifier` → upsert
- Selesai → hapus cache analitik → dispatch `GenerateRecommendationsJob`

## 5. Pengujian
- [ ] Dijalankan 2x tidak membuat data dobel
- [ ] Caption "Promo #Diskon #akhirpekan" → hashtag `diskon`, `akhirpekan`; kategori Promo & Diskon
- [ ] Kategori yang dikunci tidak berubah setelah sinkron

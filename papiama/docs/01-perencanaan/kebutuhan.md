# Kebutuhan Sistem

## Kebutuhan Fungsional
| ID | Kebutuhan | Prioritas | Fitur |
|---|---|---|---|
| F-01 | Login/logout; akses dibatasi sesuai peran (admin, analis) | Tinggi | [001](../02-fitur/001-autentikasi.md) |
| F-02 | Admin dapat menghubungkan akun Instagram (Business/Creator) dengan access token | Tinggi | [002](../02-fitur/002-akun-instagram.md) |
| F-03 | Sistem mengingatkan admin sebelum access token kedaluwarsa | Sedang | [002](../02-fitur/002-akun-instagram.md) |
| F-04 | Sistem menyinkronkan postingan, insight postingan, dan insight akun setiap hari (otomatis & manual) | Tinggi | [003](../02-fitur/003-sinkronisasi-data.md) |
| F-05 | Hashtag diambil otomatis dari caption; kategori ditetapkan otomatis dari hashtag/kata kunci dan bisa diubah manual | Tinggi | [003](../02-fitur/003-sinkronisasi-data.md) |
| F-06 | Log setiap sinkronisasi (berhasil/gagal, jumlah data) | Sedang | [003](../02-fitur/003-sinkronisasi-data.md) |
| F-07 | Dashboard: views, reach, engagement rate, pertumbuhan followers, tren, postingan teratas | Tinggi | [004](../02-fitur/004-dashboard-analitik.md) |
| F-08 | Daftar postingan dengan filter (format, kategori, hashtag, periode) dan urutan | Tinggi | [005](../02-fitur/005-analisis-postingan.md) |
| F-09 | Detail postingan dengan grafik pertumbuhan insight | Sedang | [005](../02-fitur/005-analisis-postingan.md) |
| F-10 | Analisis per format, kategori, hashtag, panjang caption, dan waktu posting (hari × jam) | Tinggi | [005](../02-fitur/005-analisis-postingan.md) |
| F-11 | Rekomendasi postingan berikutnya + skor + alasan | Tinggi | [006](../02-fitur/006-rekomendasi-konten.md) |
| F-12 | Analis menandai rekomendasi: diterima / ditolak / sudah dibuat | Sedang | [006](../02-fitur/006-rekomendasi-konten.md) |

## Kebutuhan Non-Fungsional
| ID | Kategori | Kebutuhan |
|---|---|---|
| NF-01 | Keamanan | Access token Instagram disimpan terenkripsi (cast `encrypted`), tidak pernah tampil di UI |
| NF-02 | Keamanan | Semua halaman wajib login; menu admin hanya untuk peran admin |
| NF-03 | Performa | Dashboard tampil < 2 detik untuk data 1 tahun (agregasi + cache) |
| NF-04 | Keandalan | Sinkronisasi di queue; gagal → retry 3x; patuhi rate limit Instagram API |
| NF-05 | Pemeliharaan | Setiap fitur memiliki feature test |

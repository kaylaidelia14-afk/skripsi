# 002. SQLite untuk lokal, MySQL 8 untuk produksi
Tanggal: 2026-12-06 · Status: Diusulkan

## Konteks
Data metrik harian akan terus bertambah (konten × hari) dan diakses dengan query agregasi.

## Keputusan
SQLite untuk pengembangan lokal (tanpa setup), MySQL 8 untuk produksi karena umum tersedia
di hosting dan cukup untuk agregasi skala ini. Query ditulis memakai Query Builder/Eloquent
agar tetap kompatibel di keduanya.

## Konsekuensi
Hindari fungsi SQL khusus satu database (mis. fungsi tanggal) — gunakan helper yang kompatibel
atau hitung di PHP. PostgreSQL tetap opsi bila kebutuhan analitik membesar.

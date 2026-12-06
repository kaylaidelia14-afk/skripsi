# 004. Rekomendasi berbasis aturan (rule-based) lebih dulu
Tanggal: 2026-12-06 · Status: Diusulkan

## Konteks
Data masih sedikit (dummy, puluhan postingan Instagram) sehingga model machine learning tidak akan akurat.
Tim juga perlu memahami alasan setiap rekomendasi.

## Keputusan
Gunakan scoring berbobot yang transparan (lihat [algoritma-analisis](../03-teknis/algoritma-analisis.md)).

## Konsekuensi
Mudah dijelaskan dan diuji. Bobot perlu disetel berkala; AI/ML bisa ditambahkan di fase lanjutan.

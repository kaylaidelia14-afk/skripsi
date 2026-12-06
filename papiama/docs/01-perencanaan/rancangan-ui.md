# Rancangan UI (Fase 2)

## Peta Halaman
| Halaman | URL | Peran | Isi utama |
|---|---|---|---|
| Login | `/login` | semua | Form email & password |
| Dashboard | `/dashboard` | semua | Ringkasan, tren, followers, top postingan, rekomendasi terbaru |
| Postingan | `/postingan` | semua | Grid/tabel postingan + filter + urutan |
| Detail Postingan | `/postingan/{id}` | semua | Pratinjau, caption, hashtag, grafik pertumbuhan insight |
| Analisis | `/analisis` | semua | Tab: Format · Kategori · Hashtag · Caption · Waktu Posting |
| Rekomendasi | `/rekomendasi` | semua | Kartu rekomendasi + aksi |
| Akun Instagram | `/akun` | admin | Akun terhubung, status token, tombol sinkron |
| Log Sinkronisasi | `/akun/log` | admin | Riwayat sinkronisasi per akun |
| Kategori | `/kategori` | admin | Kategori + kata kunci/hashtag untuk klasifikasi otomatis |
| Pengguna | `/pengguna` | admin | Kelola akun pengguna |

## Layout Umum
```
┌──────────────┬───────────────────────────────────────────────────┐
│  PAPIAMA     │ Dashboard  [@papiama ▾] [30 hari ▾]       👤 Admin │
│  IG Analytics├───────────────────────────────────────────────────┤
│ ▣ Dashboard  │                                                   │
│ ▦ Postingan  │                 (konten halaman)                  │
│ ◔ Analisis   │                                                   │
│ ★ Rekomendasi│                                                   │
│ ── Admin ──  │                                                   │
│ ◎ Akun IG    │                                                   │
│ ▤ Kategori   │                                                   │
│ 👥 Pengguna  │                                                   │
└──────────────┴───────────────────────────────────────────────────┘
```

## Dashboard
```
┌──────────┬──────────┬──────────┬──────────┬──────────┐
│ Views    │ Reach    │ Engagem. │ Followers│ Postingan│
│ 412 rb ▲ │ 268 rb ▲ │ 7,8% ▲   │ 12.480 ▲ │ 14       │
│ +12%     │ +9%      │ +0,6     │ +312     │ periode  │
└──────────┴──────────┴──────────┴──────────┴──────────┘
┌──────────────────────────────────┬─────────────────┐
│ Tren Views & Reach harian (line) │ Views per Format│
│                                  │ (donut)         │
├──────────────────────────────────┼─────────────────┤
│ Pertumbuhan Followers (area)     │ Kategori (bar)  │
└──────────────────────────────────┴─────────────────┘
┌──────────────────────────────────┬─────────────────┐
│ Top 5 Postingan                  │ Rekomendasi     │
│ [▣] Reels Ayam Geprek  98rb 9,1% │ ★ Reels menu .. │
└──────────────────────────────────┴─────────────────┘
```

## Postingan (grid ala Instagram)
```
[Format ▾] [Kategori ▾] [#hashtag ▾] [Urut: Views ▾]   🔍 cari caption
┌──────┐ ┌──────┐ ┌──────┐ ┌──────┐
│ ▶ 98rb│ │ ❐ 41rb│ │ ▣ 22rb│ │ ▶ 74rb│   ▶ reels · ❐ carousel · ▣ foto
│ 9,1% │ │ 7,2% │ │ 5,0% │ │ 8,4% │   angka: views · engagement rate
└──────┘ └──────┘ └──────┘ └──────┘
```

## Analisis — Tab Waktu Posting
```
        06 09 12 15 18 21
Senin   ░  ▒  ▓  ▒  █  ▓
...                         (heatmap rata-rata views 7 hari pertama)
Minggu  ░  ▓  █  ▓  █  ▓
```

## Rekomendasi
```
┌──────────────────────────────────────────────────────────┐
│ ★ 88  Reels · Menu Baru                         [Baru]    │
│ "Reels menu baru bertema pedas"                           │
│ Posting: Sabtu 19.00 · Hashtag: #pedas #viral             │
│ Alasan: Reels 2,1× views foto; Menu Baru di atas rata-rata│
│ Dasar: 3 postingan referensi ▸                            │
│ [✓ Terima]  [✗ Tolak]  [✔ Sudah dibuat]                   │
└──────────────────────────────────────────────────────────┘
```

## Panduan Visual
- Warna utama hangat (oranye/merah bata) + aksen gradasi khas Instagram untuk ikon format
- Angka format Indonesia: `1,2 jt`, `98 rb`, `6,4%`; tanggal `6 Des 2026`

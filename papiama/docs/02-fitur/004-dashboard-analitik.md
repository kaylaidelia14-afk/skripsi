# [004] Dashboard Analitik

| | |
|---|---|
| Status | Draft |
| Dibuat | 2026-12-06 |
| Kebutuhan | F-07, NF-03 |

## 1. Tujuan
Gambaran cepat performa Instagram Papiama dalam satu halaman.

## 2. User Story
- Sebagai **analis**, saya ingin melihat views, reach, engagement, followers, dan postingan teratas pada periode tertentu.

## 3. Kriteria Penerimaan
- [ ] Pilih akun (jika > 1) dan periode 7 / 30 / 90 hari
- [ ] 5 kartu: Views, Reach, Engagement Rate, Followers (+pertumbuhan), Jumlah Postingan — dengan perbandingan periode sebelumnya
- [ ] Grafik tren views & reach harian (dari `account_metrics`)
- [ ] Grafik pertumbuhan followers
- [ ] Donut views per format; bar per kategori
- [ ] Top 5 postingan (thumbnail + skor); panel 3 rekomendasi terbaru
- [ ] Tampil < 2 detik (cache)

## 4. Desain Teknis
- Livewire `Dashboard` + `AnalyticsService`; grafik Tailwind + SVG
- Wireframe: [rancangan-ui.md](../01-perencanaan/rancangan-ui.md#dashboard)

## 5. Pengujian
- [ ] Angka ringkasan sesuai data seeder

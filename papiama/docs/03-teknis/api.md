# Kontrak API — Instagram Graph API

Aplikasi membaca data dari **Instagram Graph API** (akun Business/Creator).
Selama koneksi asli belum disiapkan, aplikasi menyediakan **API tiruan** di `/mock-instagram`
dengan bentuk respons yang meniru Graph API, sumber datanya `docs/05-data-dummy`.
Pindah ke API asli = ganti `GraphApiClient` base URL ke `https://graph.instagram.com` (atau
`graph.facebook.com`) dan memakai access token asli.

> ⚠ Nama field & metric Instagram cukup sering berubah (mis. `impressions` sudah diganti
> `views`). Cocokkan lagi dengan dokumentasi resmi Meta saat fase 3 / saat koneksi asli.

Parameter umum: `access_token={token}`

## 1. Profil akun
`GET /{ig-user-id}?fields=id,username,name,profile_picture_url,followers_count,media_count`
```json
{ "id": "17841400000000001", "username": "papiama", "name": "Papiama Restaurant",
  "followers_count": 12480, "media_count": 44 }
```

## 2. Daftar postingan
`GET /{ig-user-id}/media?fields=id,caption,media_type,media_product_type,permalink,thumbnail_url,media_url,timestamp,like_count,comments_count&limit=50`
```json
{
  "data": [
    { "id": "18000000000000007", "caption": "Ayam Geprek Level 5 🔥 Berani coba? #pedas #ayam #viral #menubaru",
      "media_type": "VIDEO", "media_product_type": "REELS",
      "permalink": "https://www.instagram.com/reel/DUMMY007/",
      "thumbnail_url": "https://picsum.photos/seed/ig7/400/400",
      "timestamp": "2026-11-14T11:30:00+0000", "like_count": 4120, "comments_count": 388 }
  ],
  "paging": { "cursors": { "after": "QVFIU..." }, "next": "…" }
}
```

## 3. Insight postingan (kumulatif sejak diposting)
`GET /{media-id}/insights?metric=views,reach,likes,comments,shares,saved,ig_reels_avg_watch_time`
```json
{ "data": [
  { "name": "views", "period": "lifetime", "values": [{ "value": 52130 }] },
  { "name": "reach", "period": "lifetime", "values": [{ "value": 31877 }] },
  { "name": "saved", "period": "lifetime", "values": [{ "value": 640 }] }
] }
```
`ig_reels_avg_watch_time` (ms) hanya untuk reels.

## 4. Insight akun harian
`GET /{ig-user-id}/insights?metric=reach,views,profile_views,website_clicks,follower_count&period=day&since=…&until=…`
```json
{ "data": [
  { "name": "reach", "period": "day",
    "values": [{ "value": 8120, "end_time": "2026-12-05T08:00:00+0000" }] }
] }
```

## Error & Batasan
| Kode | Arti | Penanganan |
|---|---|---|
| 190 (HTTP 400/401) | Token tidak valid/kedaluwarsa | Tandai akun, beri tahu admin |
| 4 / 17 / 32 (HTTP 429/403) | Rate limit | Hentikan sementara, retry dengan jeda |
| 100 | Parameter/metric tidak didukung | Catat di log, lewati metric tersebut |

Long-lived token berlaku ±60 hari → perpanjang lewat endpoint refresh token sebelum kedaluwarsa.

## Route API Tiruan (fase 3)
| Route mock | Meniru |
|---|---|
| `GET /mock-instagram/{ig-user-id}` | Profil akun |
| `GET /mock-instagram/{ig-user-id}/media` | Daftar postingan |
| `GET /mock-instagram/{media-id}/insights` | Insight postingan |
| `GET /mock-instagram/{ig-user-id}/insights` | Insight akun |

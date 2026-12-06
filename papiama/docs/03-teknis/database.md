# Rancangan Database (Fokus Instagram)

## Diagram Relasi (ERD)

```mermaid
erDiagram
    instagram_accounts ||--o{ posts : memiliki
    instagram_accounts ||--o{ account_metrics : "insight harian"
    instagram_accounts ||--o{ sync_logs : mencatat
    instagram_accounts ||--o{ recommendations : "untuk akun"
    categories ||--o{ posts : mengelompokkan
    categories ||--o{ recommendations : "disarankan"
    posts ||--o{ post_metrics : "snapshot insight harian"
    posts }o--o{ hashtags : "hashtag_post"
    recommendations }o--o{ posts : "post_recommendation (referensi)"
    recommendations }o--o{ hashtags : "hashtag_recommendation"
    users ||--o{ recommendations : "meninjau (reviewed_by)"

    instagram_accounts {
        bigint id PK
        string ig_user_id UK
        string username
        string name
        string profile_picture_url
        text access_token "terenkripsi"
        timestamp token_expires_at
        boolean is_active
        timestamp last_synced_at
    }
    account_metrics {
        bigint id PK
        bigint instagram_account_id FK
        date date
        int followers_count
        int new_followers
        int reach
        int views
        int profile_views
        int website_clicks
    }
    categories {
        bigint id PK
        string name
        string slug UK
        string color
        json keywords "hashtag/kata kunci klasifikasi"
    }
    hashtags {
        bigint id PK
        string name UK "tanpa #, huruf kecil"
    }
    posts {
        bigint id PK
        bigint instagram_account_id FK
        bigint category_id FK
        string ig_media_id UK
        enum media_type "IMAGE | VIDEO | CAROUSEL_ALBUM"
        enum media_product_type "FEED | REELS"
        enum format "foto | carousel | reels"
        text caption
        smallint caption_length
        string permalink
        string thumbnail_url
        timestamp posted_at
        boolean category_locked
        int views "cache"
        int reach "cache"
        decimal engagement_rate "cache"
    }
    hashtag_post {
        bigint hashtag_id FK
        bigint post_id FK
    }
    post_metrics {
        bigint id PK
        bigint post_id FK
        date date
        int views "kumulatif"
        int reach "kumulatif"
        int likes "kumulatif"
        int comments "kumulatif"
        int shares "kumulatif"
        int saves "kumulatif"
        int avg_watch_ms "reels"
    }
    sync_logs {
        bigint id PK
        bigint instagram_account_id FK
        enum status "berjalan | berhasil | gagal"
        int posts_synced
        int metrics_synced
        text message
        timestamp started_at
        timestamp finished_at
    }
    recommendations {
        bigint id PK
        bigint instagram_account_id FK
        bigint category_id FK
        enum format "foto | carousel | reels"
        string title
        text reason
        decimal score
        tinyint suggested_day "1=Senin..7=Minggu"
        tinyint suggested_hour
        enum status "baru | diterima | ditolak | dibuat"
        bigint reviewed_by FK
        date period_start
        date period_end
    }
```

## Catatan Penting: Snapshot Kumulatif
Instagram Graph API memberikan insight postingan sebagai **total sejak diposting** (lifetime),
bukan per hari. Karena itu `post_metrics` menyimpan **snapshot kumulatif** satu baris per postingan
per hari sinkron. Angka harian dihitung dari selisih:

```
views hari ini = snapshot(hari ini).views − snapshot(kemarin).views
```
`account_metrics` sebaliknya sudah berupa angka harian (insight akun `period=day`), kecuali
`followers_count` yang berupa total pada hari itu.

## Penjelasan Tabel

### `instagram_accounts` — akun IG yang dihubungkan
| Kolom | Tipe | Keterangan |
|---|---|---|
| ig_user_id | varchar(50), unik | ID akun dari Instagram |
| username | varchar(50) | mis. `papiama` |
| name, profile_picture_url | varchar | |
| access_token | text | terenkripsi (cast `encrypted`), long-lived token |
| token_expires_at | timestamp, null | untuk pengingat perpanjangan |
| is_active | boolean | |
| last_synced_at | timestamp, null | |

### `account_metrics` — insight akun harian
Unik `(instagram_account_id, date)`. Kolom: `followers_count` (total), `new_followers`, `reach`,
`views`, `profile_views`, `website_clicks` (klik link di bio).

### `categories` — kategori konten (ditentukan aplikasi, bukan dari Instagram)
`name`, `slug` (unik), `color`, `keywords` (JSON daftar hashtag/kata kunci).
Contoh: Menu Baru `["menubaru","new"]`, Promo & Diskon `["promo","diskon"]`.

### `hashtags`
`name` unik (huruf kecil, tanpa `#`). Diisi otomatis dari caption.

### `posts` — postingan Instagram
| Kolom | Tipe | Keterangan |
|---|---|---|
| instagram_account_id | FK | cascade |
| category_id | FK, null | hasil klasifikasi otomatis / manual |
| category_locked | boolean | true jika diubah manual → tidak ditimpa saat sinkron |
| ig_media_id | varchar(50), unik | |
| media_type | enum(`IMAGE`,`VIDEO`,`CAROUSEL_ALBUM`) | dari API |
| media_product_type | enum(`FEED`,`REELS`) | dari API |
| format | enum(`foto`,`carousel`,`reels`) | turunan untuk analisis |
| caption | text, null | |
| caption_length | smallint | untuk analisis panjang caption |
| permalink, thumbnail_url | varchar(255) | |
| posted_at | datetime | analisis hari & jam posting |
| views, reach, engagement_rate | **kolom cache** | dari snapshot terakhir |

Index: `posted_at`, `category_id`, `format`.

### `hashtag_post` — pivot postingan ↔ hashtag

### `post_metrics` — snapshot insight kumulatif
Unik `(post_id, date)`. `views`, `reach`, `likes`, `comments`, `shares`, `saves`,
`avg_watch_ms` (hanya reels, null untuk lainnya).

### `sync_logs`
`instagram_account_id`, `status`, `posts_synced`, `metrics_synced`, `message`, `started_at`, `finished_at`.

### `recommendations`
| Kolom | Tipe | Keterangan |
|---|---|---|
| instagram_account_id | FK | |
| category_id | FK, null | kategori disarankan |
| format | enum(`foto`,`carousel`,`reels`) | |
| title | varchar(255) | ringkasan ide |
| reason | text | alasan berbasis data |
| score | decimal(5,2) | 0–100 |
| suggested_day / suggested_hour | tinyint | 1=Senin…7=Minggu / 0–23 |
| status | enum(`baru`,`diterima`,`ditolak`,`dibuat`) | |
| reviewed_by | FK → users, null | |
| period_start, period_end | date | periode data |

Pivot: `post_recommendation` (postingan referensi), `hashtag_recommendation` (hashtag disarankan).

### `users` (bawaan Laravel) + kolom `role` enum(`admin`,`analis`)

## Relasi Eloquent (rencana)
| Model | Relasi |
|---|---|
| InstagramAccount | `hasMany(Post)`, `hasMany(AccountMetric)`, `hasMany(SyncLog)`, `hasMany(Recommendation)` |
| Category | `hasMany(Post)`, `hasMany(Recommendation)` |
| Hashtag | `belongsToMany(Post)` |
| Post | `belongsTo(InstagramAccount)`, `belongsTo(Category)`, `belongsToMany(Hashtag)`, `hasMany(PostMetric)`, `hasOne(PostMetric)->latestOfMany('date')` |
| PostMetric / AccountMetric | `belongsTo(...)` |
| Recommendation | `belongsTo(InstagramAccount)`, `belongsTo(Category)`, `belongsTo(User,'reviewed_by')`, `belongsToMany(Post)`, `belongsToMany(Hashtag)` |

## Data Dummy
Lihat [05-data-dummy](../05-data-dummy/).

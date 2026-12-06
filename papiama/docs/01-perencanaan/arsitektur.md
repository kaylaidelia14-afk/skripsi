# Arsitektur & Tech Stack

## Tech Stack
| Lapisan | Teknologi | Alasan |
|---|---|---|
| Bahasa / Framework | PHP 8.6, **Laravel 13** | Sudah terpasang, ekosistem lengkap (queue, scheduler, HTTP client) |
| Frontend | **Blade + Livewire** + Alpine.js | Dashboard interaktif tanpa SPA terpisah ([ADR 003](../04-keputusan/003-frontend-livewire-tailwind.md)) |
| Styling | **Tailwind CSS** (via Vite) | Cepat untuk membangun UI dashboard |
| Grafik | **Tailwind CSS + SVG** (tanpa library) | Ringan, tanpa dependensi JS; ApexCharts opsional bila butuh grafik interaktif lanjutan |
| Database | SQLite (lokal) → **MySQL 8** (produksi) | [ADR 002](../04-keputusan/002-database-mysql.md) |
| Sumber data | **Instagram Graph API** (mock dulu) | [ADR 005](../04-keputusan/005-fokus-instagram.md) |
| Integrasi API | Laravel HTTP Client | Retry, timeout, mudah di-mock saat testing |
| Proses latar | Laravel Queue (driver `database`) + Scheduler | Sinkronisasi & rekomendasi terjadwal |
| Cache | Laravel Cache (`database`, nanti Redis) | Cache hasil agregasi dashboard |
| Autentikasi | Laravel Livewire starter kit (Fortify) | Login, reset password |
| Testing | PHPUnit / Pest | Feature test per fitur |
| Kualitas kode | Laravel Pint | Format kode otomatis |

## Gambaran Komponen

```mermaid
flowchart LR
    IG["Instagram Graph API<br/>(mock → asli)"]
    subgraph App["Papiama Instagram Analytics (Laravel)"]
        C[InstagramClient] --> J[SyncInstagramAccountJob<br/>queue]
        J --> P[Parser caption → hashtag<br/>+ kategori otomatis]
        P --> DB[(Database)]
        DB --> AN[AnalyticsService<br/>agregasi & ranking]
        AN --> RE[RecommendationEngine]
        RE --> DB
        AN --> UI[Dashboard Livewire]
        S[Scheduler harian 02.00] --> J
        S --> RE
    end
    IG --> C
    UI --> U[Admin / Analis]
```

## Struktur Kode (rencana)
```
app/
├── Models/              InstagramAccount, AccountMetric, Post, PostMetric, Hashtag,
│                        Category, SyncLog, Recommendation
├── Services/
│   ├── Instagram/       InstagramClient (interface), GraphApiClient, MockInstagramClient,
│   │                    CaptionParser, CategoryClassifier
│   ├── AnalyticsService.php
│   └── RecommendationEngine.php
├── Jobs/                SyncInstagramAccountJob, GenerateRecommendationsJob
├── Livewire/            Dashboard, Posts\Index, Posts\Show, Analysis, Recommendations, Accounts
└── Http/Controllers/MockInstagram/   API tiruan berformat Graph API, membaca data dummy
```

Kontrak API: [03-teknis/api.md](../03-teknis/api.md).

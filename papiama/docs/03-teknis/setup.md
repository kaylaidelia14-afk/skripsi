# Setup & Deployment

## Lokal (MySQL + phpMyAdmin + Data Dummy)

### 1. Prasyarat
- PHP 8.3+, Composer, Node.js
- MySQL (via Homebrew: `brew install mysql && brew services start mysql`)
- phpMyAdmin (via Homebrew: `brew install phpmyadmin`)

### 2. Buat Database MySQL
```bash
mysql -h 127.0.0.1 -u root -e "CREATE DATABASE IF NOT EXISTS papiama CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 3. Setup Proyek & Seed Data Dummy
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
```

> Data dummy (`@papiama`: 46 postingan, 2.160 snapshot insight postingan, 90 hari insight akun,
> 6 kategori, 28 hashtag, 3 rekomendasi, 2 log sinkronisasi, dan 2 akun demo) akan otomatis terisi ke MySQL
> melalui `Database\Seeders\DummyDataSeeder`.

### 4. Jalankan Aplikasi & phpMyAdmin
```bash
# Terminal 1 — Aplikasi Laravel
composer run dev   # atau: php artisan serve + npm run dev

# Terminal 2 — phpMyAdmin (akses di http://127.0.0.1:8080)
composer run phpmyadmin
```

- Login phpMyAdmin: server `127.0.0.1`, username `root`, password kosong.
- Login aplikasi demo:
  - Admin: `admin@papiama.test` / `password`
  - Analis: `marketing@papiama.test` / `password`

## Produksi
_Isi langkah deployment setelah server ditentukan._

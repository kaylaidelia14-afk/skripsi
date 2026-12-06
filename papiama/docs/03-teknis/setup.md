# Setup & Deployment

## Lokal (MySQL + phpMyAdmin + Data Dummy)

### 1. Prasyarat
- PHP 8.4+, Composer, Node.js
- MySQL (via Homebrew: `brew install mysql && brew services start mysql`)
- phpMyAdmin (via Homebrew: `brew install phpmyadmin`)
- Cloudflare Tunnel (opsional untuk preview cepat: `brew install cloudflared`)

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

### 4. Jalankan Semua Sekaligus (1 Perintah)
Dari root repository (`web papiama/`):
```bash
./start.sh
```
Atau dari folder `papiama/`:
```bash
composer run start
```
Script ini otomatis menyalakan **MySQL**, memastikan migrasi & data dummy terisi, build aset Vite, menyalakan **Laravel** (`127.0.0.1:8000`), **phpMyAdmin** (`127.0.0.1:8080`), dan **Cloudflare Tunnel** sekaligus menampilkan link HTTPS publiknya. Tekan `Ctrl+C` untuk menghentikan semuanya.

*(Opsional jika ingin menjalankan terpisah: `php artisan serve --host=127.0.0.1 --port=8000`, `composer run phpmyadmin`, `composer run tunnel`.)*

- Login phpMyAdmin: server `127.0.0.1`, username `root`, password kosong.
- Login aplikasi demo:
  - Admin: `admin@papiama.test` / `password`
  - Analis: `marketing@papiama.test` / `password`

---

## Produksi 24/7 (Docker: Railway / Render / Fly.io)

Root repository sudah dilengkapi:
- `Dockerfile` (multi-stage: Node 22 build Vite + PHP 8.4 Apache, `DocumentRoot` ke `papiama/public`)
- `docker/entrypoint.sh` (otomatis atur `$PORT`, jalankan `php artisan migrate --force`, isi data dummy otomatis saat DB masih kosong, dan cache config/route/view)
- `railway.json`, `render.yaml`, `fly.toml`

### Opsi 1: Railway (Direkomendasikan — MySQL 1-klik)
1. Buka [railway.com](https://railway.com) → **New Project** → **Deploy from GitHub Repo** → pilih repo `skripsi`.
2. Di dalam project yang sama, klik **+ New** → **Database** → **Add MySQL**.
3. Pada service aplikasi web, buka tab **Variables** dan tambahkan:
   - `APP_KEY` = isi dengan hasil `php artisan key:generate --show` (mis. `base64:...`)
   - `APP_URL` = URL publik Railway setelah domain digenerate (mis. `https://xxx.up.railway.app`)
   - `DB_CONNECTION` = `mysql`
   - `DB_URL` = `${{MySQL.MYSQL_URL}}` *(referensi otomatis ke service MySQL)*
   - `SEED_DUMMY_DATA` = `true`
4. Di tab **Settings** → **Networking** → klik **Generate Domain**.
5. Railway otomatis build `Dockerfile`, menjalankan migrasi + seeder data dummy pada boot pertama, dan aplikasi langsung online 24/7.

### Opsi 2: Render (Blueprint `render.yaml`)
1. Buat database MySQL eksternal (mis. TiDB Cloud Serverless / Railway MySQL).
2. Di [render.com](https://render.com) → **New** → **Blueprint** → pilih repo `skripsi` (`render.yaml` otomatis terdeteksi).
3. Isi Environment Variables yang diminta: `APP_KEY`, `APP_URL`, dan `DB_URL` (`mysql://user:pass@host:port/dbname`).

### Opsi 3: Fly.io (`fly.toml`)
1. Install CLI Fly (`brew install flyctl`) dan login (`fly auth login`).
2. Dari root repo, jalankan:
   ```bash
   fly launch --no-deploy --copy-config
   fly secrets set APP_KEY="base64:..." APP_URL="https://papiama-analytics.fly.dev" DB_CONNECTION="mysql" DB_URL="mysql://user:pass@host:port/dbname"
   fly deploy
   ```

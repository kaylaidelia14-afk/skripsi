# Setup & Deployment

## Lokal
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
composer run dev   # atau: php artisan serve + npm run dev
```

## Produksi
_Isi langkah deployment setelah server ditentukan._

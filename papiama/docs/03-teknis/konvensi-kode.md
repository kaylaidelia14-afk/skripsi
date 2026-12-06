# Konvensi Kode

- Ikuti standar PSR-12; format dengan `./vendor/bin/pint`.
- Controller tipis — logika bisnis di Service/Action.
- Validasi lewat Form Request (`php artisan make:request`).
- Nama tabel jamak (`products`), model tunggal (`Product`).
- Setiap fitur wajib punya feature test di `tests/Feature`.

## Git
- Branch: `fitur/NNN-nama-fitur`, `perbaikan/deskripsi`
- Pesan commit: `feat: ...`, `fix: ...`, `docs: ...`

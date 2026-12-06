# [001] Autentikasi & Peran

| | |
|---|---|
| Status | Draft |
| Dibuat | 2026-12-06 |
| Kebutuhan | F-01, NF-02 |

## 1. Tujuan
Hanya tim Papiama yang bisa mengakses data analitik; menu pengelolaan hanya untuk admin.

## 2. User Story
- Sebagai **pengguna**, saya ingin login dengan email & password agar data aman.
- Sebagai **admin**, saya ingin menambah akun analis agar tim marketing bisa memakai sistem.

## 3. Kriteria Penerimaan
- [ ] Halaman selain login mengarahkan ke `/login` jika belum login
- [ ] Analis tidak bisa membuka `/akun`, `/kategori`, dan `/pengguna` (403)
- [ ] Admin bisa tambah/ubah/hapus pengguna dan menentukan peran
- [ ] Ada fitur lupa password

## 4. Desain Teknis
- Livewire starter kit (Fortify) untuk login/reset password
- Kolom `users.role` enum(`admin`,`analis`) + Gate `admin`
- Middleware `can:admin` untuk grup route admin

## 5. Pengujian
- [ ] Feature test: tamu diarahkan ke login, analis ditolak di route admin, admin bisa kelola pengguna

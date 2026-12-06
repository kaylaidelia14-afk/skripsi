# [002] Akun Instagram

| | |
|---|---|
| Status | Draft |
| Dibuat | 2026-12-06 |
| Kebutuhan | F-02, F-03, NF-01 |

## 1. Tujuan
Admin dapat menghubungkan akun Instagram Papiama (Business/Creator) sebagai sumber data.

## 2. User Story
- Sebagai **admin**, saya ingin menghubungkan akun @papiama dengan access token agar datanya bisa diambil.
- Sebagai **admin**, saya ingin diingatkan sebelum token kedaluwarsa.

## 3. Kriteria Penerimaan
- [ ] Tambah akun: masukkan IG user ID + access token → sistem memanggil endpoint profil, menyimpan username, nama, foto profil
- [ ] Token tidak pernah tampil di UI (`••••1234`) dan tersimpan terenkripsi
- [ ] Tampilkan status token (aktif / sisa X hari / kedaluwarsa); peringatan jika < 7 hari
- [ ] Tombol "Perpanjang token" (fase lanjutan untuk API asli) dan "Tes koneksi"
- [ ] Nonaktifkan akun tanpa menghapus data
- [ ] Mode awal: akun dummy @papiama terhubung ke API tiruan

## 4. Desain Teknis
- Tabel `instagram_accounts` ([database](../03-teknis/database.md))
- Interface `InstagramClient`: `profile()`, `media(?after)`, `mediaInsights($mediaId)`, `accountInsights($from, $to)`
- Implementasi `MockInstagramClient` (sekarang), `GraphApiClient` (nanti)
- Kontrak: [api.md](../03-teknis/api.md)

## 5. Pengujian
- [ ] `Http::fake()` untuk tes koneksi berhasil/gagal (token salah → error 190)
- [ ] Analis ditolak mengakses halaman akun

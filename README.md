# SIMBALANG (Laravel 11) – Paket Kode

Folder ini adalah **overlay** untuk proyek Laravel 11 baru. Dokumen use case dan ERD ada terpisah di folder `docs/`.

## Struktur dan lokasi file
| Bagian | File |
|---|---|
| Redesain (layout, CSS, komponen) | `resources/views/layouts/app.blade.php`, `resources/views/components/stat.blade.php`, `public/css/simbalang.css` |
| Halaman login | `resources/views/auth/login.blade.php`, `public/js/login.js`, `app/Http/Controllers/LoginController.php` |
| Use case | `docs/01-use-case-diagram.md`, `docs/use-case.puml` |
| ERD | `docs/02-erd.md` |
| Database | `database/migrations/*`, `app/Models/*`, `database/seeders/*` (+ `data/pegawai.csv` dari Excel) |
| Dashboard | `app/Http/Controllers/DashboardController.php`, `resources/views/dashboard/*` |
| Rekap bulanan | `app/Http/Controllers/RekapController.php`, `app/Services/RekapService.php`, `resources/views/rekap/index.blade.php` |
| Integrasi | `routes/web.php`, `app/Http/Middleware/PeranMiddleware.php`, `TugasController`, `PegawaiController` |

## Cara pasang
1. `composer create-project laravel/laravel simbalang` lalu salin seluruh isi folder ini ke dalamnya (timpa `routes/web.php`).
2. **Hapus** migration bawaan `0001_01_01_000000_create_users_table.php` (diganti migration kita, karena tabel `users` berbeda).
3. Atur `.env`: koneksi MySQL, `SESSION_DRIVER=file`, `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta` (di `config/app.php`), opsional `SEED_PASSWORD=...`.
4. `php artisan migrate --seed` lalu `php artisan serve`.
5. Ganti `public/images/logo-bakorwil.png` dan `logo-gbn.png` dengan logo resmi (saat ini placeholder).

## Akun
Username diambil dari nama depan (contoh: `widodo`, `agus`, `ria`, `ratna`) dengan kata sandi awal `simbalang123`. **Wajib diganti sebelum dipakai sungguhan.**

## Perubahan struktur yang perlu diketahui
- Tabel `users` memakai `username` + `peran`, terhubung ke `pegawai` (bukan `name`/`email` bawaan).
- Status "terlambat" dan beban kerja dihitung, tidak disimpan.
- Tidak ada data dummy: tugas awal berasal dari kolom *Tugas Tambahan* dan *Target Kerja Harian* pada Excel.

## Checklist pengujian
1. Login `widodo` → dashboard Sekretaris; `agus`/`ratna`/`ria` → dashboard Kepala Sub Bagian; `dano` → dashboard Staf.
2. Login salah → pesan kesalahan; 6x salah dalam semenit → diblokir (throttle).
3. Staf membuka `/pegawai`, `/beban-kerja`, atau POST `/tugas` → 403.
4. Kasubag mengubah progres tugas unit lain → 403.
5. Rekap: staf hanya melihat dirinya; kasubag hanya unitnya; sekretaris semua unit + filter unit. Coba mengubah `unit_id` di URL sebagai kasubag: tetap hanya unitnya.
6. Ubah progres tugas → muncul di riwayat dan rekap bulan terkait.
7. Unduh CSV dan Cetak berfungsi; tampilan di layar HP (sidebar menjadi menu ☰).
Catatan: kode ini belum saya jalankan di server Laravel sungguhan, jadi uji dulu dengan langkah di atas.

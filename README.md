# Mie Ayam dan Bakso Al Hasra

Tugas Praktikum Rekayasa Web: website company profile (Laravel + Blade + Bootstrap via NPM).

## Menu website
Home, Profile, Menu (daftar data dari tabel `menus`), About.

## Object
- Model: `Menu`
- Controller: `MenuController`
- Migration: `create_menus_table` (kolom: nama, kategori, deskripsi, harga, porsi, gambar, status)
- Seeder: `MenuSeeder` (10 data)
- Gambar: `public/images/menu/`

## Cara menjalankan
```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # Windows (PowerShell): New-Item database/database.sqlite
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

---

# Tugas Project Sebelum UAS: Backend Company Profile (Laravel)

Fitur backend ditambahkan di atas project sebelumnya tanpa mengubah halaman publik yang lama
(Home, Profile, Menu, About). Halaman publik baru: **Artikel** dan **Galeri**.

## Fitur
| Fitur | Keterangan |
|---|---|
| Authentication manual | `AuthController` (Session + `Hash::check`), tanpa Breeze/UI/Jetstream/Fortify |
| Proteksi halaman admin | Middleware `AdminLogin` (alias `admin`) di `bootstrap/app.php` |
| CRUD | Profil Perusahaan, Menu (Produk/Layanan), Artikel/Berita, Galeri |
| Report PDF | Laporan Menu via DomPDF (`/admin/menu/laporan`) |
| Dashboard | Ringkasan jumlah data + menu pengelolaan (`/admin`) |
| Validasi form | Semua form memakai `$request->validate()` dengan pesan Bahasa Indonesia |
| Upload gambar | Menu, Artikel, dan Galeri (disimpan di `public/images/...`, tanpa `storage:link`) |

## Akun admin
- URL login: `/login`
- Email: `admin@alhasra.com`
- Password: `admin12345` (disimpan sebagai hash bcrypt, ganti setelah deploy)

## Instalasi
```bash
composer install
composer require barryvdh/laravel-dompdf     # wajib sekali, untuk Report PDF
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Jika database lama (10 menu) ingin dipertahankan, jalankan saja:
```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=ProfilPerusahaanSeeder
php artisan db:seed --class=ArtikelSeeder
php artisan db:seed --class=GaleriSeeder
```

## File database (.sql)
`database/alhasra.sql` berisi struktur + data awal (SQLite):
```bash
sqlite3 database/database.sqlite < database/alhasra.sql
```

## Pengujian
```bash
php artisan test
```


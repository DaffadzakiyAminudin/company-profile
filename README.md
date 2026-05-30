# Website Laravel - CV Anugerah Sukses Sejahtera

Ini adalah versi Laravel dari website pengembangan CV Anugerah Sukses Sejahtera / Bengkel Seal Surabaya. Proyek ini berisi website pengunjung, katalog produk dinamis, form kontak, login admin, CRUD produk/kategori, manajemen profil perusahaan, dan pesan masuk.

## Fitur

- Beranda company profile
- Katalog produk dinamis dari database
- Halaman detail produk
- Form kontak tersimpan ke database
- Admin login
- CRUD produk
- CRUD kategori
- Edit profil perusahaan
- Kelola pesan masuk
- Seeder data awal berdasarkan website lama

## Kebutuhan

- PHP 8.2 atau lebih baru
- Composer
- MySQL/MariaDB atau SQLite

## Cara menjalankan lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka:

```text
http://127.0.0.1:8000
```

Login admin:

```text
URL      : http://127.0.0.1:8000/admin/login
Email    : admin@cvass.test
Password : password123
```

Segera ganti email dan password admin setelah berhasil login atau ubah nilai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder.

## Konfigurasi database MySQL

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=user_database
DB_PASSWORD=password_database
```

Lalu jalankan:

```bash
php artisan migrate --seed
```

## Konfigurasi kontak

Masuk ke admin panel, buka menu **Profil Perusahaan**, lalu ganti:

- Nomor telepon
- Nomor WhatsApp format 62, contoh `6281234567890`
- Email
- Alamat
- Link Google Maps
- Meta title dan meta description

## Struktur penting

```text
app/Http/Controllers      Controller public dan admin
app/Models                Model database
resources/views           Blade template
public/css                CSS website dan admin
public/images/products    Ilustrasi produk
routes/web.php            Routing aplikasi
database/migrations       Struktur tabel
database/seeders          Data awal
```
"# company-profile" 

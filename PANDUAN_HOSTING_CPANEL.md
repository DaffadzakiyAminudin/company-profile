# Panduan Hosting Laravel di cPanel

## Cara yang disarankan jika hosting punya SSH/Terminal

1. Upload seluruh folder proyek ke hosting, misalnya ke:

```text
/home/username/cvass-laravel
```

2. Pastikan document root domain/subdomain mengarah ke folder:

```text
/home/username/cvass-laravel/public
```

3. Masuk terminal cPanel dan jalankan:

```bash
cd /home/username/cvass-laravel
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

4. Edit `.env` sesuai database hosting.

## Jika hosting tidak punya SSH/Terminal

1. Jalankan proyek di laptop terlebih dahulu.
2. Jalankan:

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. Zip seluruh proyek yang sudah memiliki folder `vendor`.
4. Upload ke hosting.
5. Arahkan domain ke folder `public`.
6. Import database melalui phpMyAdmin. Anda bisa membuat database dengan menjalankan migrasi di lokal lalu export SQL-nya.

## Catatan penting

- Folder yang harus menjadi document root adalah `public`, bukan root proyek Laravel.
- Jangan menaruh `.env` di folder public.
- Setelah online, ganti password admin default.
- Jika upload gambar produk tidak tampil, jalankan `php artisan storage:link` atau buat symlink `public/storage` ke `storage/app/public`.

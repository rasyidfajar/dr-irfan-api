# API praktik dr. Irfan

Fondasi Laravel 13 menggunakan Sanctum dengan sesi web dan proteksi CSRF. Endpoint `GET /up` memeriksa kesehatan aplikasi. Endpoint `GET /api/user` memerlukan sesi dan mengembalikan profil pemanggil dengan `Cache-Control: private, no-store`. Portal Next.js menggunakan data mock selama tahap prototipe.

## Menjalankan lokal

Gunakan PHP 8.3+ dengan ekstensi SQLite, Composer, dan perintah berikut dari direktori `backend/`.

```sh
composer install
cp -n .env.example .env
php artisan key:generate --no-interaction
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Jalankan `key:generate` pada inisialisasi lingkungan baru. Di mesin pengembangan ini, PHP 8.5 tersedia sebagai `php8.5`. Untuk menggunakan Composer dengan interpreter tersebut, jalankan `php8.5 /usr/local/bin/composer install`.

## Pemeriksaan

```sh
./vendor/bin/pint --test
php artisan test
```

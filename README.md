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

## Deploy di Coolify

Tambahkan aplikasi dari repo `rasyidfajar/dr-irfan-api`, branch `main`. Pilih build pack **Dockerfile**, Base Directory `/`, Dockerfile Location `/Dockerfile`, dan Ports Exposes `80`. Pasang domain HTTPS. Image menjalankan Apache dengan document root `public/` dan memeriksa `GET /up`. Biarkan opsi Healthcheck di dashboard nonaktif untuk memakai pemeriksaan bawaan. [Panduan Dockerfile Coolify](https://coolify.io/docs/applications/builds/dockerfile)

Atur variabel berikut sebagai **runtime environment** di Coolify.

| Variabel | Nilai |
| --- | --- |
| `APP_URL` | URL HTTPS publik API. |
| `APP_KEY` | Untuk lingkungan baru, jalankan `php artisan key:generate --show` dari repo lokal. Simpan nilainya sebagai secret dan pertahankan kunci yang sama saat redeploy. |
| `DB_CONNECTION` | `mysql`, `mariadb`, atau `pgsql`, sesuai database yang sudah tersedia. |
| `DB_HOST`, `DB_PORT` | Host yang dapat dijangkau kontainer aplikasi dan port database. |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Nama database beserta kredensial aplikasi. |

Untuk menerapkan skema ke database yang dipilih, isi **Post-deployment Command** dengan `php artisan migrate --force --no-interaction`, atau jalankan perintah itu melalui terminal aplikasi. Build dan startup berjalan tanpa migrasi. Periksa hasil migrasi di log deployment. [Perintah deployment Coolify](https://coolify.io/docs/applications/builds/dockerfile#deployment-commands)

Jika aplikasi menyimpan berkas lokal, pasang volume persisten di `/var/www/html/storage/app`. Proses web menggunakan `www-data` (UID/GID `33:33`) untuk menulis berkas. [Penyimpanan persisten Coolify](https://coolify.io/docs/applications/configuration/persistent-storage)

## Pemeriksaan

```sh
./vendor/bin/pint --test
php artisan test
```

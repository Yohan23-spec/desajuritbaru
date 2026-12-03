# Panduan Deployment — Desa Jurit Baru

Dokumen ini menjelaskan cara men-deploy aplikasi Laravel Desa Jurit Baru ke **alwaysdata Free** menggunakan repo GitHub. alwaysdata dipilih karena mendukung PHP 8.2, MySQL/MariaDB, Apache, SSH, dan penyimpanan file permanen pada paket gratis.

> Status: panduan siap dipakai. Akun hosting belum dibuat, sehingga URL publik belum tersedia. Langkah pertama harus dilakukan pemilik akun.

## 1. Yang Dibutuhkan

- Akun GitHub: <https://github.com/Yohan23-spec/desajuritbaru>
- Akun alwaysdata Free: <https://www.alwaysdata.com/en/register/>
- PHP 8.2 (jangan memakai PHP 8.3+ untuk Laravel 9)
- Database MySQL/MariaDB dari panel alwaysdata
- Password admin yang kuat (minimal 12 karakter)

## 2. Membuat Akun dan Site alwaysdata

1. Daftar di alwaysdata, pilih paket **Free**.
2. Setelah masuk panel, buka **Web → Sites → Add a site**.
3. Isi:
   - **Address**: `<nama-akun>.alwaysdata.net`
   - **Type**: PHP
   - **PHP version**: 8.2
   - **Root directory**: `~/www/webjuritbaru/public`
   - **Web server**: Apache
4. Simpan. Jangan arahkan document root ke folder project (`webjuritbaru`), karena file `.env` dan kode aplikasi bisa terekspos.

## 3. Membuat Database

1. Buka **Databases → MySQL → Add a database**.
2. Catat:
   - Host: biasanya `mysql-<nama-akun>.alwaysdata.net`
   - Nama database
   - Nama user
   - Password
3. Pastikan user database punya akses penuh ke database tersebut.

Jangan menulis password database ke GitHub, chat, atau dokumen ini. Simpan hanya di `.env` server.

## 4. Clone dan Konfigurasi

Masuk lewat SSH:

```bash
ssh <nama-akun>@ssh-<nama-akun>.alwaysdata.net
```

Jika user SSH belum tersedia, buat dulu di **Remote access → SSH/SFTP** pada panel alwaysdata.

Lalu:

```bash
mkdir -p ~/www
cd ~/www
git clone https://github.com/Yohan23-spec/desajuritbaru.git webjuritbaru
cd webjuritbaru

cp .env.production.example .env
nano .env
```

Isi nilai berikut di `.env`:

```dotenv
APP_URL=https://<nama-akun>.alwaysdata.net
DB_HOST=mysql-<nama-akun>.alwaysdata.net
DB_DATABASE=<nama-database>
DB_USERNAME=<nama-user>
DB_PASSWORD=<password-database>
```

Biarkan `APP_ENV=production`, `APP_DEBUG=false`, dan `SESSION_SECURE_COOKIE=true`.

Buat application key:

```bash
php artisan key:generate
```

Jika `composer` belum tersedia:

```bash
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php --install-dir="$HOME/bin" --filename=composer
rm composer-setup.php
export PATH="$HOME/bin:$PATH"
```

Pasang dependensi produksi:

```bash
composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist
```

Jika memori Composer kurang:

```bash
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader --no-interaction
```

## 5. Migrasi dan Akun Admin Pertama

```bash
php artisan migrate --force
```

Tambahkan sementara di `.env`:

```dotenv
ADMIN_NAME="Administrator Desa"
ADMIN_EMAIL=admin@contoh.com
ADMIN_PASSWORD=password-kuat-minimal-12-karakter
```

Jalankan seeder:

```bash
php artisan config:clear
php artisan db:seed --class=AdminUserSeeder --force
```

Setelah berhasil, **hapus `ADMIN_PASSWORD` dari `.env`** (biarkan kosong), lalu:

```bash
php artisan config:cache
```

Jangan jalankan `config:cache` sebelum seeder, karena Laravel tidak lagi membaca `.env` saat konfigurasi sudah di-cache.

## 6. Storage dan Optimasi

```bash
php artisan storage:link
php artisan config:cache
php artisan view:cache
chmod -R u+rwX,go+rX storage bootstrap/cache
```

Catatan: jangan menjalankan `php artisan route:cache`, karena `routes/web.php` masih memakai closure dan route cache akan gagal.

## 7. HTTPS

1. Buka **Web → Sites → site Anda → SSL**.
2. Aktifkan **Let's Encrypt** dan opsi **Redirect HTTP to HTTPS**, lalu tunggu sampai sertifikat aktif.
3. Pastikan `APP_URL` memakai `https://` dan `SESSION_SECURE_COOKIE=true`.
4. Jika SSL belum aktif tetapi Anda ingin menguji login lewat HTTP, set `SESSION_SECURE_COOKIE=false` sementara, lalu kembalikan ke `true` setelah HTTPS aktif.

## 8. Uji Sebelum Diserahkan ke Klien

Lakukan pengujian langsung di URL publik:

- [ ] Beranda, profil, potensi, berita, transparansi, kontak terbuka tanpa error.
- [ ] URL tidak dikenal menampilkan halaman 404 kustom, bukan stack trace.
- [ ] `/admin/login` terbuka.
- [ ] Login admin berhasil dan masuk ke dashboard.
- [ ] Tambah berita dengan gambar berhasil.
- [ ] Gambar tampil di beranda, daftar berita, dan halaman detail.
- [ ] URL gambar berbentuk `https://<domain>/storage/berita/...`, bukan `127.0.0.1`.
- [ ] Edit berita dan ganti gambar berhasil.
- [ ] Hapus berita berhasil.
- [ ] Logout berhasil; membuka `/admin/dashboard` setelah logout kembali ke halaman login.
- [ ] `APP_DEBUG=false`; tidak ada detail error di halaman publik.
- [ ] File `.env` tidak bisa diakses lewat browser: `https://<domain>/.env` harus 403/404.

## 9. Update Aplikasi

Setelah ada perubahan yang di-push ke GitHub:

```bash
ssh <nama-akun>@ssh-<nama-akun>.alwaysdata.net
cd ~/www/webjuritbaru
bash deploy/alwaysdata-deploy.sh
```

Atau manual:

```bash
git pull --ff-only
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
php artisan view:cache
chmod -R u+rwX,go+rX storage bootstrap/cache
```

Script tidak menjalankan `route:cache` karena alasan di atas.

## 10. Backup

Simpan backup di luar folder `public`:

```bash
mkdir -p ~/backups
mysqldump -h mysql-<nama-akun>.alwaysdata.net -u <nama-user> -p <nama-database> \
  > ~/backups/database-$(date +%F).sql
tar -czf ~/backups/storage-$(date +%F).tar.gz storage/app/public
```

Unduh backup secara berkala. Jangan commit file backup ke GitHub.

## 11. Batasan Paket Free alwaysdata

- Kuota penyimpanan dan RAM terbatas (sekitar 1 GB / 256 MB; cek panel untuk ketentuan terbaru).
- Situs idle dapat dimatikan sementara dan bangun otomatis saat diakses, sehingga request pertama bisa lambat.
- Subdomain hanya `*.alwaysdata.net`; domain kustom memerlukan pengaturan DNS.
- Pengiriman email tidak dipakai (`MAIL_MAILER=log`).
- Tidak ada worker queue; aplikasi memakai `QUEUE_CONNECTION=sync`.
- Paket Free ditujukan untuk kebutuhan personal, tersedia seumur hidup (0 €/bulan), dengan backup 3 hari. Baca ketentuan alwaysdata sebelum dipakai jangka panjang.

## 12. Troubleshooting

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| 500 di semua halaman | `.env`/`APP_KEY`/permission salah | Cek `storage/logs/laravel.log`, jalankan `php artisan key:generate`, perbaiki permission |
| 403/404 semua halaman | Document root salah | Arahkan root site ke `~/www/webjuritbaru/public` |
| Gambar tidak tampil | Symlink storage belum ada | `php artisan storage:link`, cek `public/storage` |
| Login berhasil tetapi kembali ke login | Cookie secure + HTTPS belum aktif | Aktifkan SSL, atau set `SESSION_SECURE_COOKIE=false` sementara |
| Error setelah ubah `.env` | Config masih cache | `php artisan optimize:clear && php artisan config:cache` |
| Composer kehabisan memori | Batas memori PHP | `COMPOSER_MEMORY_LIMIT=-1 composer install ...` |

## 13. Alternatif: Railway

Railway dapat dipakai sebagai alternatif dengan deploy langsung dari GitHub, MySQL plugin, dan volume untuk `storage/app/public`. Namun paket gratisnya berupa kredit trial terbatas dan layanan bisa tidur, jadi tidak seideal alwaysdata untuk demo jangka panjang. Jika memakai Railway:

- Tambahkan volume permanen dan mount ke `storage/app/public`.
- Set environment variable yang sama seperti `.env.production.example`.
- Jalankan migrasi dan seeder admin melalui shell/one-off command.
- Jangan mengandalkan filesystem container tanpa volume, karena file upload akan hilang saat redeploy.

## 14. Catatan Keamanan

- `.env` tidak pernah masuk Git; `.gitignore` sudah mengabaikannya.
- `APP_DEBUG=false` wajib di produksi.
- Ganti password admin secara berkala.
- Jangan memakai password contoh dari dokumen ini.
- Laravel 9 sudah EOL. Untuk produksi jangka panjang, rencanakan upgrade ke Laravel 10/11 dan PHP yang masih didukung.

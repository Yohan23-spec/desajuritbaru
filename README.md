# Website Desa Jurit Baru

Situs profil dan publikasi Desa Jurit Baru: halaman profil, potensi desa, berita, transparansi, kontak, serta panel admin untuk mengelola berita dan mengunggah gambar.

## Teknologi

- Laravel 9 (PHP 8.1/8.2)
- MySQL/MariaDB
- Blade + Tailwind CSS (CDN, tanpa build frontend)
- Session dan cache berbasis file
- Penyimpanan gambar di `storage/app/public` melalui symlink `public/storage`

## Fitur

- Halaman publik: beranda, profil, struktur pemerintahan, wilayah geografis, data desa, potensi, berita, transparansi, kontak.
- Login admin dengan session Laravel.
- CRUD berita: tambah, lihat, edit, hapus.
- Upload gambar sampul berita (JPG/PNG/WebP, maks. 2 MB).
- Gambar disimpan dengan path relatif sehingga situs tetap berjalan setelah pindah domain/hosting.

## Menjalankan Secara Lokal

Prasyarat: PHP 8.1+, Composer, MySQL/MariaDB.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database `juritbaru`, sesuaikan `DB_*` di `.env`, lalu:

```bash
php artisan migrate
```

Buat akun admin pertama (password minimal 12 karakter):

```bash
# Tambahkan sementara di .env:
# ADMIN_EMAIL=admin@example.com
# ADMIN_PASSWORD=password-yang-kuat
php artisan db:seed --class=AdminUserSeeder
```

Setelah seeder berhasil, hapus `ADMIN_PASSWORD` dari `.env`.

Jalankan server lokal:

```bash
php artisan serve
```

- Situs: `http://127.0.0.1:8000`
- Admin: `http://127.0.0.1:8000/admin/login`

## Deployment

Panduan lengkap deploy ke hosting gratis tersedia di [DEPLOYMENT.md](DEPLOYMENT.md).

Ringkasan:

1. Push repo ke GitHub.
2. Buat akun alwaysdata Free dan site PHP 8.2 dengan document root ke folder `public`.
3. Clone repo, salin `.env.production.example` menjadi `.env`, isi kredensial database, lalu jalankan migrasi dan seeder admin.
4. Aktifkan HTTPS dan uji login, CRUD, serta upload gambar.

## Keamanan

- Jangan pernah commit `.env`, password database, atau kunci API. File tersebut sudah diabaikan oleh `.gitignore`.
- `APP_DEBUG` wajib `false` di produksi.
- Gunakan password admin yang kuat dan unik.
- Folder `public/storage` adalah symlink; file upload asli berada di `storage/app/public`.
- Laravel 9 sudah EOL. Untuk operasional jangka panjang, rencanakan upgrade ke Laravel 10/11.

## Lisensi

Kode aplikasi ini menggunakan lisensi MIT. Konten dan identitas Desa Jurit Baru tetap milik Pemerintah Desa Jurit Baru.

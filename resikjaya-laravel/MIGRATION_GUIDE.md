# Panduan Migrasi ResikJaya PHP Native ke Laravel

Project ini adalah hasil migrasi awal dari project PHP native `resikjaya` ke Laravel.

## Yang sudah dimigrasikan

- Landing page
- Halaman layanan skala kecil dan skala besar
- Login dan logout
- Register customer
- Form gabung pekerja
- Dashboard admin
- Data customer
- Data pekerja dan proses buat akun pekerja
- Order customer: tambah, edit, hapus
- Dashboard pekerja dan update profil pekerja
- Asset CSS/JS lama dipindah ke `public/css` dan `public/js`

## Cara menjalankan lewat Visual Studio Code

1. Extract folder project ini.
2. Buka folder `resikjaya-laravel` di VS Code.
3. Buka terminal VS Code.
4. Jalankan:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

5. Buat database MySQL baru, contoh:

```sql
CREATE DATABASE resikjaya_laravel;
```

6. Pastikan isi `.env` sesuai:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=resikjaya_laravel
DB_USERNAME=root
DB_PASSWORD=
```

7. Jalankan migration dan seeder admin:

```bash
php artisan migrate:fresh --seed
```

8. Jalankan server Laravel:

```bash
php artisan serve
```

9. Buka browser:

```text
http://127.0.0.1:8000
```

## Akun admin default

```text
Email: adminresikjaya@gmail.com
Password: Admin123
```

## Catatan penting

- `php artisan migrate:fresh --seed` akan menghapus ulang semua tabel di database yang dipakai. Pakai database baru agar data lama tidak hilang.
- Kalau ingin memakai database lama `resikjaya_db`, jangan langsung jalankan `migrate:fresh`. Backup dulu database lama.
- File PHP native seperti `proses-login.php`, `koneksi.php`, dan `order.php` sudah diganti menjadi route + controller Laravel.

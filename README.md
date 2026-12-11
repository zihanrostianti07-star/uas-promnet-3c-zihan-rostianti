# Sistem Reservasi Hotel Indigo Bandung

Proyek UAS Pemrograman Internet, Pendidikan Sistem dan Teknologi Informasi, UPI Kampus Purwakarta.

**Dibuat oleh:** Zihan Rostianti (NIM 2510312, kelas 3C)

## Tentang Proyek

Website reservasi kamar Hotel Indigo Bandung Dago Pakar. Dibangun dengan Laravel 12, Blade, Bootstrap 5, MySQL (XAMPP), dan Laravel Breeze untuk login dan register.

Tampilan memakai dua template dari modul praktikum:
- **Spark Admin** untuk halaman admin
- **Eduleb** untuk halaman pengunjung

Catatan: proyek ini hanya untuk tugas kuliah dan bukan situs resmi Hotel Indigo / IHG. Data kamar mengacu pada informasi publik, dan harga hanyalah perkiraan yang bisa diubah lewat halaman admin.

## Fitur

**Pengunjung**
- Melihat daftar kamar, mencari kamar, dan membuka detail kamar
- Register dan login
- Memasukkan kamar ke keranjang dan checkout (isi data tamu, tanggal check-in dan check-out)
- Melihat riwayat reservasi dan membatalkan reservasi yang masih berstatus menunggu
- Mengubah profil

**Admin**
- Dashboard
- CRUD Tipe Kamar (dengan pencarian)
- CRUD Kamar (pencarian, filter tipe, pagination, upload foto)
- Data Reservasi (filter, detail, ubah status)
- Data Pengguna (lihat dan cari)

## Kebutuhan

- XAMPP (Apache + MySQL)
- PHP 8.2 atau lebih baru
- Composer
- Git dan VS Code

## Cara Menjalankan

1. Taruh folder proyek di `C:\xampp\htdocs`, lalu masuk ke foldernya:

   ```bash
   cd C:\xampp\htdocs\hotel-indigo
   ```

2. Pasang dependency dan siapkan file `.env`:

   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

3. Nyalakan **MySQL** di XAMPP, lalu buat database `hotel_indigo` di phpMyAdmin.

4. Atur bagian ini di file `.env`:

   ```env
   APP_NAME="Hotel Indigo Bandung"
   APP_LOCALE=id
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hotel_indigo
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Di `config/app.php`, pastikan timezone `'timezone' => 'Asia/Jakarta'`.

5. Buat tabel, isi data contoh, dan jalankan server:

   ```bash
   php artisan config:clear
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```

6. Buka 

Halaman login, register, lupa password, dan profil sudah memakai Bootstrap, jadi tidak perlu menjalankan `npm run build`.

> Pengguna macOS/Linux: ganti `copy .env.example .env` dengan `cp .env.example .env`.

## Akun untuk Mencoba

| Peran | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | password |
| User | user@gmail.com | password |

Pendaftar baru lewat `/register` otomatis menjadi user. Untuk mencoba dua peran sekaligus, pakai jendela biasa untuk admin dan jendela Incognito untuk user.

## Foto Kamar

Kalau foto belum ada, yang tampil adalah gambar placeholder. Ada dua cara menambahkan foto:

1. **Lewat admin:** Data Kamar > Edit > pilih file foto > Simpan. Foto tersimpan di `storage/app/public/kamar`.
2. **Lewat folder:** taruh foto di `public/img/kamar/` dengan nama persis seperti berikut:
   `standard-king-city.jpg`, `standard-twin-city.jpg`, `standard-king-mountain.jpg`, `premium-king-city.jpg`, `premium-twin-mountain.jpg`, `suite-king-city.jpg`, `corner-suite-mountain.jpg`, `family-suite.jpg`.
   Foto banner beranda (opsional): `public/img/hero.jpg`.

## Login, Register, dan Hak Akses

**Login** diproses Breeze lewat `Auth::attempt()`. Password dicek dengan hash bcrypt, lalu session dibuat ulang.

**Register** hanya mengirim `name`, `email`, dan `password`. Kolom `role` tidak ikut, jadi nilainya otomatis `user` (default di database). Dengan begitu pendaftar tidak bisa menjadi admin, walaupun form diubah lewat Inspect Element. Akun admin hanya dibuat lewat `UserSeeder`.

**Hak akses** diperiksa oleh `RoleMiddleware`:

```
Request -> middleware "auth"     (belum login -> redirect ke /login)
        -> middleware "role:xxx" (role tidak cocok -> 403)
        -> controller
```

| Halaman | Tamu | User | Admin |
|---|---|---|---|
| `/`, `/kamar`, `/kamar/{id}` | Boleh | Boleh | Boleh |
| `/keranjang`, `/checkout`, `/reservasi-saya` | Ke /login | Boleh | 403 |
| `/profile` | Ke /login | Boleh | Boleh |
| `/admin/*` | Ke /login | 403 | Boleh |

Setelah login, route `/dashboard` mengarahkan admin ke `/admin/dashboard` dan user ke beranda.

## Alur Checkout dan Stok

1. User menambah kamar ke keranjang. Data disimpan di session dengan bentuk `[id_kamar => jumlah]`, dan jumlahnya dibatasi oleh stok.
2. Di halaman checkout, user mengisi data tamu dan tanggal menginap.
3. `ReservasiController@store` melakukan hal berikut:
   - memvalidasi form (check-out harus setelah check-in, check-in tidak boleh sebelum hari ini)
   - memakai `DB::transaction` dan `lockForUpdate()` supaya dua tamu tidak merebut stok yang sama
   - mengecek stok, lalu menghitung `total = harga x jumlah kamar x jumlah malam`
   - menyimpan data ke `reservasi` dan `reservasi_detail`, lalu mengurangi stok dengan `decrement('stok')`
   - mengosongkan keranjang
4. Status reservasi: `menunggu` > `dikonfirmasi` > `selesai`, atau `dibatalkan`. Status `selesai` dan `dibatalkan` mengembalikan stok dan tidak bisa diubah lagi.

Stok di sini berarti jumlah kamar yang sedang tersedia (stok berkurang saat checkout), bukan kalender ketersediaan per tanggal.

## Struktur Folder Penting

```
app/Http/Controllers/        HomeController, KeranjangController, ReservasiController
app/Http/Controllers/Admin/  Dashboard, Kamar, TipeKamar, Reservasi, Pengguna
app/Http/Middleware/         RoleMiddleware
app/Models/                  User, TipeKamar, Kamar, Reservasi, ReservasiDetail
database/migrations/         role di users, tipe_kamar, kamar, reservasi, reservasi_detail
database/seeders/            User, TipeKamar, Kamar, Reservasi
public/assetsAdmin/          aset Spark Admin
public/assetsUser/           aset Eduleb
resources/views/layout/      admin, sidebar-admin, user
resources/views/admin/       dashboard, tipe-kamar, kamar, reservasi, pengguna
resources/views/user/        home, katalog-kamar, detail-kamar, keranjang, checkout, reservasi
resources/views/auth/        login, register, forgot-password, reset-password
routes/web.php               semua route
```

## Kendala yang Sering Muncul

| Gejala | Solusi |
|---|---|
| `vendor/autoload.php` not found | Jalankan `composer install` |
| No application encryption key | Jalankan `php artisan key:generate` |
| Connection refused | Nyalakan MySQL di XAMPP |
| Tampilan polos / CSS tidak termuat | Cek folder `public/assetsAdmin` dan `public/assetsUser`, lalu `php artisan optimize:clear` |
| Vite manifest not found | Jalankan `npm install` lalu `npm run build` |
| Ikon atau font tidak muncul | Font Google dan Font Awesome dimuat dari internet, pastikan koneksi aktif |
| Unknown column 'role' | Jalankan `php artisan migrate:fresh --seed` |
| Foto upload tidak tampil | Jalankan `php artisan storage:link` |
| 419 Page Expired | Form POST/PUT/DELETE kurang `@csrf` |
| Peringatan `PDO::MYSQL_ATTR_SSL_CA` (PHP 8.5) | Perbaiki seperti di Modul Pertemuan 10 bagian C.3 |
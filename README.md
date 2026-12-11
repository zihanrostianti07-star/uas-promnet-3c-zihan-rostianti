# Sistem Reservasi Hotel Indigo Bandung

Proyek UAS Pemrograman Internet, PSTI UPI Kampus Purwakarta.
**Zihan Rostianti** (NIM 2510312, kelas 3C)

Website reservasi kamar Hotel Indigo Bandung Dago Pakar, dibuat dengan Laravel 12, Blade, Bootstrap 5, MySQL (XAMPP), dan Laravel Breeze. Tampilan admin memakai template Spark Admin, tampilan pengunjung memakai Eduleb.

> Hanya untuk tugas kuliah, bukan situs resmi Hotel Indigo / IHG. Harga kamar hanya perkiraan.

## Fitur

**Pengunjung:** lihat dan cari kamar, register dan login, keranjang, checkout, riwayat dan pembatalan reservasi, ubah profil.

**Admin:** dashboard, CRUD tipe kamar, CRUD kamar (cari, filter, pagination, upload foto), data reservasi (filter, ubah status), data pengguna.

## Cara Menjalankan

Kebutuhan: XAMPP (Apache + MySQL), PHP 8.2 atau lebih baru, dan Composer.

1. Nyalakan MySQL di XAMPP, lalu buat database `hotel_indigo` di phpMyAdmin.
2. Di folder proyek, jalankan:

   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```

3. Di `.env`, atur:

   ```env
   APP_NAME="Hotel Indigo Bandung"
   APP_LOCALE=id
   DB_CONNECTION=mysql
   DB_DATABASE=hotel_indigo
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Buat tabel dan data contoh, lalu jalankan server:

   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```

5. Buka http://127.0.0.1:8000

## Akun untuk Mencoba

| Peran | Email | Password |
|---|---|---|
| Admin | admin@indigo.test | password |
| User | user@indigo.test | password |

Pendaftar baru lewat `/register` otomatis menjadi user.

## Hak Akses

Login diproses Breeze. Kolom `role` tidak ikut dikirim saat register, jadi nilainya otomatis `user` (default database). Akun admin hanya dibuat lewat seeder. Hak akses diperiksa `RoleMiddleware`.

| Halaman | Tamu | User | Admin |
|---|---|---|---|
| Beranda, katalog, detail kamar | Boleh | Boleh | Boleh |
| Keranjang, checkout, reservasi saya | Ke /login | Boleh | 403 |
| Profil | Ke /login | Boleh | Boleh |
| Semua halaman `/admin` | Ke /login | 403 | Boleh |

## Alur Checkout dan Stok

1. Kamar masuk keranjang yang disimpan di session (`[id_kamar => jumlah]`), jumlahnya tidak boleh melebihi stok.
2. Saat checkout, `ReservasiController@store` memvalidasi tanggal, lalu memakai `DB::transaction` dan `lockForUpdate()` agar stok tidak diperebutkan.
3. Total dihitung dari harga x jumlah kamar x jumlah malam, data disimpan ke `reservasi` dan `reservasi_detail`, lalu stok dikurangi.
4. Status: `menunggu`, `dikonfirmasi`, `selesai`, atau `dibatalkan`. Status `selesai` dan `dibatalkan` mengembalikan stok.

## Foto Kamar

Foto bisa diunggah lewat admin (Data Kamar, Edit), atau ditaruh di `public/img/kamar/` dengan nama sesuai `KamarSeeder`. Banner beranda: `public/img/hero.jpg`.


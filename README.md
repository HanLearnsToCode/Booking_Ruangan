*Booking Ruangan*

Aplikasi web peminjaman ruangan kampus berbasis Laravel. Peminjam bisa mengajukan peminjaman, sistem mengecek bentrok jadwal otomatis, dan petugas menyetujui atau menolak pengajuan.

* Fitur
- Autentikasi dan otorisasi berbasis role (admin, petugas, peminjam) dengan Middleware
- CRUD Gedung, Fasilitas, Ruangan, dan User (admin)
- Pengajuan peminjaman ruangan dengan cek bentrok jadwal
- Persetujuan atau penolakan pengajuan oleh petugas
- Dua bahasa (Indonesia dan Inggris) dengan Laravel Localization
- Tampilan responsive

* Teknologi
Laravel 13, MySQL, Blade + Tailwind CSS (Laravel Breeze), Vite

* Instalasi
1. Clone repository ini, lalu masuk ke foldernya.
2. Install dependency:
   ```
   composer install
   npm install
   ```
3. Salin file environment dan generate key:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `ruang_booking`, lalu atur `DB_*` di `.env`.
5. Siapkan tabel dan data awal, pilih salah satu:
   - Jalankan `php artisan migrate --seed`, atau
   - Import file `database/sql/ruang_booking.sql` ke database.
6. Build tampilan dan jalankan aplikasi:
   ```
   npm run build
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`.

* Akun Contoh
| Role | Email | Password |
|---|---|---|
| Admin | admin@test.com | password |
| Petugas | petugas@test.com | password |
| Peminjam | peminjam@test.com | password |

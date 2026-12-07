### Ringkasan Fitur & Struktur File

1. **Data Karyawan & Lokasi Penempatan (Site)**
   - Tabel `employees` ([2026_12_07_000001_create_employees_table.php](file:///c:/Project/Tugas-praktik/database/migrations/2026_12_07_000001_create_employees_table.php)) dan model [Employee.php](file:///c:/Project/Tugas-praktik/app/Models/Employee.php) menyimpan `employee_code` (ID karyawan), `name` (nama lengkap), dan `site` (lokasi penempatan).
   - [EmployeeSeeder.php](file:///c:/Project/Tugas-praktik/database/seeders/EmployeeSeeder.php) mengisi 8 karyawan fiktif (`OS-001` s.d. `OS-008`) pada 2 site (`Site Jakarta Pusat - Gedung Graha` dan `Site Cikarang - Kawasan Jababeka`).
   - [AttendanceSeeder.php](file:///c:/Project/Tugas-praktik/database/seeders/AttendanceSeeder.php) mengisi contoh riwayat absensi untuk 1–2 hari sebelumnya agar halaman rekap langsung terisi saat dibuka, sementara status hari ini dibiarkan kosong untuk pengujian absen masuk/pulang.

2. **Absen Masuk & Pulang Otomatis**
   - Tabel `attendances` ([2026_12_07_000002_create_attendances_table.php](file:///c:/Project/Tugas-praktik/database/migrations/2026_12_07_000002_create_attendances_table.php)) dan model [Attendance.php](file:///c:/Project/Tugas-praktik/app/Models/Attendance.php) mencatat `attendance_date`, `check_in_at`, dan `check_out_at` secara otomatis dari waktu server dengan zona waktu `Asia/Jakarta` ([app.php](file:///c:/Project/Tugas-praktik/config/app.php), [.env](file:///c:/Project/Tugas-praktik/.env)).
   - Rute `GET /`, `POST /attendance/check-in`, dan `POST /attendance/check-out` didaftarkan pada [web.php](file:///c:/Project/Tugas-praktik/routes/web.php).

3. **Validasi Absensi**
   - Validasi input ditangani oleh [AttendanceActionRequest.php](file:///c:/Project/Tugas-praktik/app/Http/Requests/AttendanceActionRequest.php), dan aturan bisnis ditangani secara atomik dengan transaksi database serta constraint unik `(employee_id, attendance_date)` di [AttendanceController.php](file:///c:/Project/Tugas-praktik/app/Http/Controllers/AttendanceController.php):
     - Mencegah absen masuk lebih dari sekali pada hari yang sama.
     - Mencegah absen pulang sebelum melakukan absen masuk pada hari yang sama.
     - Mencegah absen pulang lebih dari sekali pada hari yang sama.

4. **Riwayat, Rekap, Filter, & Tampilan Responsif**
   - [app.blade.php](file:///c:/Project/Tugas-praktik/resources/views/layouts/app.blade.php) dan [index.blade.php](file:///c:/Project/Tugas-praktik/resources/views/attendance/index.blade.php) menggunakan Tailwind CSS (sudah di-build ke `public/build/`) dengan layout responsif: tabel lengkap pada layar desktop dan kartu ringkas pada layar ponsel.
   - Menyediakan dropdown pemilihan karyawan (beserta pratinjau status hari ini), tombol **Absen Masuk** dan **Absen Pulang**, daftar karyawan OS, serta filter **Tanggal** dan **Site** melalui `Attendance::scopeFilter`.

### Hasil Pengujian & Verifikasi
- **PHPUnit** (`tests/Feature/AttendanceTest.php` dan `tests/Feature/ExampleTest.php` via `php -d extension=pdo_sqlite -d extension=sqlite3 vendor\bin\phpunit`): **9 passed, 44 assertions**.
- **Laravel Pint** (`php vendor\bin\pint --test` pada file aplikasi, migrasi, seeder, rute, dan tes): **passed**.
- **Migrasi, Seeder, & HTTP Check**: `database/database.sqlite` telah dimigrasi dan di-seed; server lokal PHP mengembalikan **HTTP 200** dengan aset Vite termuat.

### Cara Menjalankan Aplikasi
Karena konfigurasi `php.ini` Laragon bawaan belum mengaktifkan ekstensi `pdo_sqlite`, jalankan server dengan salah satu cara berikut:
- **Menggunakan SQLite langsung** (database sudah terisi):
  ```bat
  php -d extension=pdo_sqlite -d extension=sqlite3 artisan serve
  ```
  (atau aktifkan `extension=pdo_sqlite` dan `extension=sqlite3` di `C:\laragon\bin\php\php-8.3.28\php.ini` lalu jalankan `php artisan serve`).
- **Menggunakan MySQL Laragon**: jalankan layanan MySQL di Laragon, buat database (misalnya `absensi_os`), sesuaikan `DB_CONNECTION=mysql` di [.env](file:///c:/Project/Tugas-praktik/.env), lalu jalankan `php artisan migrate --seed` dan `php artisan serve`.
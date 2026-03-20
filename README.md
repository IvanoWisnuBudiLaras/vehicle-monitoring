# Monitoring Kendaraan - PT Sekawan Media Informatika (Technical Test)

Sistem informasi berbasis web untuk manajemen pemesanan kendaraan operasional pada perusahaan pertambangan. Aplikasi ini dirancang untuk menangani alur persetujuan berjenjang (multi-level approval), pemantauan konsumsi BBM, serta jadwal servis rutin.

## 🚀 Fitur Utama
* **Autentikasi & Otorisasi**: Sistem login mandiri (Laravel Auth) dengan pemisahan hak akses antara **Admin** dan **Approver**.
* **Pemesanan Terpusat**: Admin mengelola input pesanan, pemilihan driver, serta penentuan pihak penyetuju (Manager & Direktur).
* **Persetujuan Berjenjang (Multi-level)**: Implementasi logika bisnis di mana persetujuan Level 2 hanya dapat dilakukan jika Level 1 telah disetujui.
* **Monitoring Dashboard**: Visualisasi tren pemakaian kendaraan menggunakan grafik (Chart.js) serta tabel status kendaraan.
* **Laporan Periodik**: Fitur ekspor data transaksi ke format Excel secara periodik.
* **Audit Trail (Logging)**: Pencatatan mendetail setiap aksi (Login, Create, Approve) ke dalam log sistem untuk keperluan audit.
* **Normalisasi Database (NF3)**: Arsitektur database yang efisien dan minim redundansi dengan memisahkan entitas Wilayah/Kantor, Kendaraan, dan Pengguna.

## 🛠️ Spesifikasi Teknologi
* **Framework**: Laravel 13.0.0
* **Bahasa Pemrograman**: PHP 8.5.3
* **Database**: MySQL
* **Frontend**: Bootstrap 5 & Blade Templating
* **Library**: Chart.js (Grafik), Laravel Excel / PHPExcel (Ekspor)

## 📦 Panduan Instalasi

1.  **Clone Repository**
    ```bash
    git clone [https://github.com/username/vehicle-monitoring.git](https://github.com/username/vehicle-monitoring.git)
    cd vehicle-monitoring
    ```

2.  **Instal Dependensi**
    ```bash
    composer install
    ```

3.  **Konfigurasi Environment**
    Salin file `.env.example` menjadi `.env` dan atur konfigurasi database Anda.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Migrasi & Seeder**
    Jalankan perintah ini untuk membuat tabel dan mengisi data dummy (Offices, Vehicles, Drivers, & Users).
    ```bash
    php artisan migrate:fresh --seed
    ```

5.  **Jalankan Aplikasi**
    ```bash
    ./vendor/bin/sail up
    # atau jika menggunakan local php
    php artisan serve
    ```

## 🔐 Kredensial Akun Demo

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@test.com` | `password` |
| **Manager (Approver Lvl 1)** | `manager@test.com` | `password` |
| **Direktur (Approver Lvl 2)** | `direktur@test.com` | `password` |

## 📊 Arsitektur Data (NF3)
Sesuai prinsip **Third Normal Form**, data didistribusikan ke dalam tabel-tabel berikut untuk menjaga integritas data:
* `offices`: Menyimpan data lokasi (Kantor Pusat, Cabang, dan 6 Wilayah Tambang).
* `vehicles`: Menyimpan detail teknis kendaraan (BBM, Servis) yang berelasi ke `offices`.
* `users`: Menyimpan data personil berdasarkan role.
* `bookings`: Tabel transaksi utama yang menghubungkan seluruh entitas.

## 📝 Catatan Tambahan
Setiap proses persetujuan telah dilengkapi dengan validasi di sisi server (Controller) untuk mencegah bypass otorisasi. Seluruh jejak aktivitas login dan transaksi dapat dipantau langsung melalui file `storage/logs/laravel.log`.

---
© 2026 PT SEKAWAN MEDIA INFORMATIKA - Vehicle Monitoring System
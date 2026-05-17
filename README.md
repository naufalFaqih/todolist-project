# Todolist Project

Proyek ini adalah aplikasi Manajemen Tugas (Todolist) sederhana yang dibangun menggunakan **Laravel**. Aplikasi ini memungkinkan pengguna untuk melakukan operasi dasar CRUD (Create, Read, Update, Delete) pada tugas-tugas mereka.

## Fitur Utama

- Menambahkan tugas baru
- Melihat daftar tugas
- Mengubah/memperbarui status atau detail tugas
- Menghapus tugas
- (Jika ada) Autentikasi Pengguna

## Panduan Instalasi (Development)

1. **Clone repositori ini** (Jika dari Git) atau buka folder di kode editor kesayangan Anda.
2. **Install dependensi PHP** menggunakan Composer:
    ```bash
    composer install
    ```
3. **Install dependensi NPM** (jika menggunakan frontend tooling seperti Tailwind/Vite):
    ```bash
    npm install
    ```
4. **Copy konfifgurasi Environment:**
    ```bash
    cp .env.example .env
    ```
5. **Generate Application Key:**
    ```bash
    php artisan key:generate
    ```
6. **Konfigurasi Database**
   Buka file `.env` dan sesuaikan pengaturan database Anda (DB_DATABASE, DB_USERNAME, DB_PASSWORD, dll sesuai environment lokal yang digunakan).
7. **Jalankan Migrasi Database:**
    ```bash
    php artisan migrate
    ```
8. **Jalankan Server Lokal:**
    ```bash
    php artisan serve
    ```
    Dan jalankan vite jika diperlukan:
    ```bash
    npm run dev
    ```

Aplikasi sekarang dapat diakses melalui `http://localhost:8000` (atau sesuai konfigurasi Laragon Anda jika menggunakan Laragon).

## Teknologi yang Digunakan

- [Laravel](https://laravel.com/)
- [Tailwind CSS / Vite] (opsional, untuk styling frontend)
- [MySQL/MariaDB] (sebagai database)

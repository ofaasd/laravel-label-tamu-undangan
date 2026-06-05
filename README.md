# Manajemen Tamu BKMI — Laravel

Aplikasi CRUD sederhana untuk mengelola daftar tamu BKMI,  
dilengkapi fitur **Export PDF** dengan format stiker/label seperti dokumen asli.

---

## Persyaratan

- PHP ≥ 8.2
- Laravel 11
- Composer
- MySQL / SQLite

---

## Instalasi

### 1. Buat proyek Laravel baru (jika belum ada)

```bash
composer create-project laravel/laravel bkmi-tamu
cd bkmi-tamu
```

### 2. Salin semua file dari repo ini ke folder proyek

Struktur file yang perlu disalin:

```
app/
  Http/Controllers/TamuController.php
  Models/Tamu.php
database/
  migrations/2024_01_01_000000_create_tamus_table.php
  seeders/TamuSeeder.php
  seeders/DatabaseSeeder.php
resources/views/
  layouts/app.blade.php
  tamu/index.blade.php
  tamu/create.blade.php
  tamu/edit.blade.php
  tamu/show.blade.php
  tamu/_form.blade.php
  tamu/pdf.blade.php
routes/
  web.php
```

### 3. Install package DomPDF

```bash
composer require barryvdh/laravel-dompdf
```

### 4. Konfigurasi database

Edit file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bkmi_tamu
DB_USERNAME=root
DB_PASSWORD=
```

Atau gunakan SQLite (lebih mudah untuk dev):

```env
DB_CONNECTION=sqlite
```

Lalu buat file database:
```bash
touch database/database.sqlite
```

### 5. Jalankan migrasi & seeder

```bash
php artisan migrate
php artisan db:seed          # isi data contoh dari PDF asli
```

### 6. Jalankan server

```bash
php artisan serve
```

Buka: http://localhost:8000

---

## Fitur

| Fitur | URL |
|-------|-----|
| Daftar tamu (+ pencarian) | `GET /tamu` |
| Tambah tamu | `GET /tamu/create` |
| Simpan tamu | `POST /tamu` |
| Detail tamu | `GET /tamu/{id}` |
| Edit tamu | `GET /tamu/{id}/edit` |
| Update tamu | `PUT /tamu/{id}` |
| Hapus tamu | `DELETE /tamu/{id}` |
| Export PDF | `GET /tamu-pdf` |

---

## Struktur Data

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | bigint (PK) | Auto increment |
| `nama` | string | **Wajib** |
| `no_induk` | string (nullable) | Opsional, unik |
| `alamat` | text (nullable) | Opsional |
| `created_at` | timestamp | Otomatis |
| `updated_at` | timestamp | Otomatis |

# Setup Backend — Sistem Monitoring Penyaluran Pembiayaan UMKM

**Stack:** Laravel 12 · PHP 8.4 · MySQL · Laravel Sanctum (Multi-Guard)

---

## Prasyarat

| Tools | Versi |
|---|---|
| PHP | >= 8.2 |
| Composer | >= 2.x |
| MySQL | >= 8.0 |
| Laravel Herd **atau** Laragon | terbaru |

---

## Langkah Setup

### 1. Clone / Salin Project

```bash
cd /path/to/folder-kamu
# project sudah ada di project-backend/
```

### 2. Install Dependency Composer

```bash
cd project-backend
composer install
```

### 3. Buat File `.env`

Salin dari contoh:

```bash
cp .env.example .env
```

Lalu edit bagian database:

```env
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_monitoring_umkm
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file

FRONTEND_URL=http://localhost:5173
```

> **Penting:** `SESSION_DRIVER` harus `file`, bukan `database`. Kalau pakai `database` akan error karena tabel `sessions` tidak dibuat.

### 4. Generate App Key

```bash
php artisan key:generate
```

### 5. Buat Database MySQL

Buka DBngin / TablePlus / MySQL CLI, buat database baru:

```sql
CREATE DATABASE sistem_monitoring_umkm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Jalankan Migrasi & Seeder

```bash
php artisan migrate --seed
```

> Perintah ini akan membuat semua tabel sekaligus mengisi data dummy (roles, users, customers, UMKM, bantuan, ticketings).

Kalau ingin reset dari awal:

```bash
php artisan migrate:fresh --seed
```

### 7. Jalankan Server

**Pakai Laragon** (direkomendasikan untuk Windows):
- Laragon otomatis serve semua project di folder `www/`
- Akses via `http://localhost:8000` (pastikan port 8000 tidak dipakai project lain)

**Pakai Herd** (macOS):
- Pindahkan folder ke `~/Herd/`
- Akses via `http://project-backend.test`

**Pakai artisan serve** (alternatif):

```bash
php artisan serve --port=8000
```

---

## Akun Demo (dari Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | admin@umkm.id | password |
| Survey | surveyor@umkm.id | password |
| Customer | budi@gmail.com | password |
| Customer | sari@gmail.com | password |

---

## Struktur Penting Backend

```
project-backend/
├── app/
│   ├── Helpers/
│   │   └── AmortisasiHelper.php       ← Hitung cicilan anuitas
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AdminAuthController.php   ← Login unified (cek users dulu, lalu customers)
│   │   │   │   └── CustomerAuthController.php
│   │   │   ├── Admin/                  ← Endpoint khusus role admin
│   │   │   ├── Survey/                 ← Endpoint khusus role survey
│   │   │   └── Customer/               ← Endpoint khusus role customer
│   │   └── Middleware/
│   │       └── RoleMiddleware.php      ← Cek role dari token
│   └── Models/
│       ├── User.php                    ← Guard: sanctum (admin & survey)
│       ├── Customer.php                ← Guard: customer
│       ├── Umkm.php
│       ├── Bantuan.php
│       ├── Ticketing.php
│       └── Role.php
├── config/
│   ├── auth.php                        ← Multi-guard: api + customer
│   └── cors.php                        ← Izinkan localhost:5173
├── database/
│   ├── migrations/                     ← UUID primary key, softDelete
│   └── seeders/
│       └── DatabaseSeeder.php
└── routes/
    └── api.php                         ← 38 endpoints
```

---

## Catatan Teknis Penting

### UUID di Personal Access Tokens
File `2026_03_16_142916_create_personal_access_tokens_table.php` menggunakan kolom `string(36)` bukan `morphs()` biasa. Ini wajib karena semua model pakai UUID, sedangkan `morphs()` default membuat `unsignedBigInteger` yang akan truncate UUID.

### Multi-Guard Sanctum
- Route `/api/admin/*` dan `/api/survey/*` → guard `auth:sanctum` → tabel `users`
- Route `/api/customer/*` → guard `auth:customer` → tabel `customers`
- Login tetap 1 endpoint: `POST /api/login` — backend cek tabel `users` dulu, kalau tidak ada baru cek `customers`

### CORS
Sudah dikonfigurasi di `config/cors.php` untuk mengizinkan request dari `localhost:5173` (Vue dev server).

---

## Troubleshooting

| Error | Solusi |
|---|---|
| `Table 'sessions' not found` | Ubah `SESSION_DRIVER=file` di `.env`, lalu `php artisan config:clear` |
| `Data truncated for column 'tokenable_id'` | Pastikan migrasi `personal_access_tokens` pakai `string(36)`, bukan `morphs()`. Jalankan `php artisan migrate:fresh --seed` |
| `Connection refused` di port 8000 | Pastikan Laragon / Herd sudah running, cek project yang serve di port tersebut |
| `CORS error` dari frontend | Cek `FRONTEND_URL` di `.env` sudah sesuai URL frontend, lalu `php artisan config:clear` |

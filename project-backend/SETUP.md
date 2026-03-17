# Panduan Pengerjaan Backend — Sistem Monitoring Pembiayaan UMKM

Ikuti urutan ini agar tidak ada dependency error saat menjalankan project.

---

## Urutan Pengerjaan

### 1. Konfigurasi Awal

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
DB_DATABASE=sistem_monitoring_umkm
SESSION_DRIVER=file
FRONTEND_URL=http://localhost:5173
```

---

### 2. Migrasi Database

Buat dalam urutan ini karena ada foreign key:

| Urutan | File Migrasi | Keterangan |
|---|---|---|
| 1 | `create_personal_access_tokens_table` | Ganti `morphs()` → `string(36)` untuk UUID |
| 2 | `create_roles_table` | id uuid, name varchar |
| 3 | `create_users_table` | FK → roles, softDeletes |
| 4 | `create_customers_table` | FK → roles, foto fields, status_verifikasi, softDeletes |
| 5 | `create_umkm_table` | FK → customers, foto fields, softDeletes |
| 6 | `create_bantuan_table` | bunga_persen float, max_tenor int |
| 7 | `create_ticketings_table` | FK → umkm, bantuan, users(surveyor), users(admin), softDeletes |

> **Penting:** Tabel `personal_access_tokens` harus pakai kolom eksplisit bukan `morphs()`:
> ```php
> $table->string('tokenable_type');
> $table->string('tokenable_id', 36);  // bukan unsignedBigInteger
> $table->index(['tokenable_type', 'tokenable_id']);
> ```

```bash
php artisan migrate
```

---

### 3. Model

Buat model sesuai tabel, semua pakai UUID di `boot()`:

```php
protected static function boot()
{
    parent::boot();
    static::creating(fn($m) => $m->id = (string) Str::uuid());
}
```

| Model | Hal Penting |
|---|---|
| `Role` | fillable: name |
| `User` | `HasApiTokens`, `Authenticatable`, relasi `role()`, helper `isAdmin()` / `isSurvey()` |
| `Customer` | `HasApiTokens`, `Authenticatable` terpisah dari User, relasi `role()`, `umkm()` |
| `Umkm` | relasi `customer()`, `ticketings()` |
| `Bantuan` | fillable semua field |
| `Ticketing` | relasi `umkm()`, `bantuan()`, `surveyor()`, `admin()` |

---

### 4. Konfigurasi Auth Multi-Guard

Edit `config/auth.php`:

```php
'guards' => [
    'api'      => ['driver' => 'sanctum', 'provider' => 'users'],
    'customer' => ['driver' => 'sanctum', 'provider' => 'customers'],
],
'providers' => [
    'users'     => ['driver' => 'eloquent', 'model' => App\Models\User::class],
    'customers' => ['driver' => 'eloquent', 'model' => App\Models\Customer::class],
],
```

Edit `config/cors.php`:
```php
'allowed_origins' => ['http://localhost:5173', 'http://127.0.0.1:5173'],
'supports_credentials' => true,
```

---

### 5. Middleware

**`app/Http/Middleware/RoleMiddleware.php`**
- Ambil user dari guard aktif
- Cek `$user->role->name` ada di list role yang diizinkan
- Return 403 jika tidak sesuai

Daftarkan di `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias(['role' => RoleMiddleware::class]);
    $middleware->statefulApi();
})
```

---

### 6. Helper

**`app/Helpers/AmortisasiHelper.php`** — hitung cicilan anuitas:

```
C = P × [i(1+i)^n] / [(1+i)^n - 1]
```

Method yang dibuat:
- `hitungCicilan(pokok, bungaPersen, tenor)` → float
- `hitungTotalBayar(cicilan, tenor)` → float
- `generateJadwal(pokok, bungaPersen, tenor)` → array per bulan

---

### 7. Controller

Buat dalam urutan ini:

#### Auth
| Controller | Method | Endpoint |
|---|---|---|
| `Auth/AdminAuthController` | `login` — cek tabel users dulu, lalu customers | `POST /api/login` |
| `Auth/AdminAuthController` | `logout`, `me` | `POST /api/logout`, `GET /api/me` |
| `Auth/CustomerAuthController` | `register`, `logout`, `me` | `POST /api/register`, dst |

> Login terpadu: satu endpoint `/api/login` → backend cek tabel `users` dulu, jika tidak ada cek `customers`. Response sertakan field `role`.

#### Admin (guard: `auth:sanctum` + middleware `role:admin`)
| Controller | Method |
|---|---|
| `Admin/UserController` | index, store, update, destroy |
| `Admin/BantuanController` | index, store, show, update, destroy |
| `Admin/CustomerController` | index, show, verifikasi |
| `Admin/TicketingController` | index, show, assignSurveyor, approve, reject, dashboard |

#### Survey (guard: `auth:sanctum` + middleware `role:survey`)
| Controller | Method |
|---|---|
| `Survey/TicketingController` | index, show, update (input hasil survey + upload foto) |

#### Customer (guard: `auth:customer`)
| Controller | Method |
|---|---|
| `Customer/ProfileController` | show, update (multipart/form-data) |
| `Customer/UmkmController` | index, store, update (multipart/form-data) |
| `Customer/TicketingController` | index, store, show, preview |
| `Customer/CicilanController` | jadwal amortisasi per ticket |

#### Public
| Controller | Method |
|---|---|
| `PublicController` | bantuan aktif (tanpa auth) |

---

### 8. Routes (`routes/api.php`)

```
POST   /api/login              ← unified, throttle 10/min
POST   /api/register           ← throttle 5/min
GET    /api/bantuan            ← public

auth:sanctum group:
  POST   /api/logout
  GET    /api/me
  admin/* (role:admin)
  survey/* (role:survey)

auth:customer group:
  customer/*
```

---

### 9. Seeder

`database/seeders/DatabaseSeeder.php` — isi data awal:

| Data | Detail |
|---|---|
| Roles | id 1=admin, id 2=survey, id 3=customer |
| Users | admin@umkm.id, surveyor@umkm.id (password: `password`) |
| Customers | budi@gmail.com, sari@gmail.com (password: `password`) |
| UMKM | 1 per customer |
| Bantuan | 2 program aktif |
| Ticketings | 2 ticket contoh (1 approved, 1 survey) |

```bash
php artisan db:seed
```

---

### 10. Storage Link

```bash
php artisan storage:link
```

Wajib agar foto yang diupload bisa diakses via URL `http://localhost:8000/storage/...`

---

## Checklist Sebelum Test

- [ ] `php artisan migrate` berhasil tanpa error
- [ ] `php artisan db:seed` mengisi data
- [ ] `php artisan storage:link` sudah dijalankan
- [ ] `config/auth.php` sudah ada guard `customer`
- [ ] `config/cors.php` sudah allow `localhost:5173`
- [ ] Kolom `tokenable_id` di `personal_access_tokens` bertipe `string(36)`
- [ ] Middleware `role` terdaftar di `bootstrap/app.php`

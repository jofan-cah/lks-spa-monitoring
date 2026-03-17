# Sistem Monitoring Penyaluran Pembiayaan UMKM

Aplikasi web full-stack untuk memantau proses pengajuan dan penyaluran pembiayaan UMKM melalui Lembaga Keuangan Syariah (LKS).

**Stack:** Laravel 12 (REST API) + Vue 3 SPA + MySQL
**Event:** LKS SMK Web Technologies DIY 2026

---

## Daftar Isi

- [Struktur Proyek](#struktur-proyek)
- [Desain Database (ERD)](#desain-database-erd)
- [Relasi Antar Tabel](#relasi-antar-tabel)
- [Alur Penggunaan Aplikasi](#alur-penggunaan-aplikasi)
- [Role & Hak Akses](#role--hak-akses)
- [Status Ticketing](#status-ticketing)
- [Setup Cepat](#setup-cepat)

---

## Struktur Proyek

```
sistem-monitoring/
├── project-backend/     ← Laravel 12 REST API
│   └── SETUP.md         ← Panduan setup backend
├── project-frontend/    ← Vue 3 SPA
│   └── SETUP.md         ← Panduan setup frontend
└── ERD.png              ← Diagram relasi database
```

---

## Desain Database (ERD)

![ERD](ERD.png)

### Tabel & Kolom Utama

#### `roles`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | uuid | Primary Key |
| name | varchar | `admin` / `survey` / `customer` |

#### `users`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | uuid | Primary Key |
| role_id | uuid | FK → roles.id |
| name | varchar | Nama lengkap |
| email | varchar | Login email |
| password | varchar | Bcrypt |
| phone | varchar | No. HP (opsional) |
| deleted_at | timestamp | Soft delete |

#### `customers`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | uuid | Primary Key |
| role_id | uuid | FK → roles.id (selalu role customer) |
| name | varchar | Nama lengkap |
| email | varchar | Login email |
| nik | varchar | Nomor KTP |
| alamat | text | Alamat lengkap |
| tgl_lahir | date | Tanggal lahir |
| foto_ktp | varchar | Path foto KTP |
| foto_rumah | varchar | Path foto rumah |
| foto_selfie | varchar | Path foto selfie |
| status_verifikasi | varchar | `pending` / `verified` / `rejected` |
| deleted_at | timestamp | Soft delete |

#### `umkm`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | uuid | Primary Key |
| customer_id | uuid | FK → customers.id |
| nama_usaha | varchar | Nama usaha |
| jenis_usaha | varchar | Contoh: Kuliner, Retail |
| sektor_usaha | varchar | Contoh: Makanan & Minuman |
| alamat_usaha | text | Lokasi usaha |
| omzet_perbulan | decimal | Omzet rata-rata per bulan |
| foto_usaha | varchar | Foto tampak luar |
| foto_ijin_usaha | varchar | Foto SIUP / NIB |
| foto_dalam_usaha | varchar | Foto dalam usaha |
| status | varchar | `active` / `inactive` |
| deleted_at | timestamp | Soft delete |

#### `bantuan`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | uuid | Primary Key |
| nama_bantuan | varchar | Nama program pembiayaan |
| deskripsi | text | Penjelasan program |
| min_pinjaman | decimal | Minimal pengajuan (Rp) |
| max_pinjaman | decimal | Maksimal pengajuan (Rp) |
| bunga_persen | float | Bunga per bulan (%) |
| max_tenor | int | Maksimal tenor (bulan) |
| syarat | text | Syarat pengajuan |
| status | varchar | `active` / `inactive` |

#### `ticketings`
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | uuid | Primary Key |
| umkm_id | uuid | FK → umkm.id |
| bantuan_id | uuid | FK → bantuan.id |
| surveyor_id | uuid | FK → users.id (role survey) |
| admin_id | uuid | FK → users.id (role admin) |
| nominal_diajukan | decimal | Jumlah pinjaman yang diajukan |
| tenor_bulan | int | Tenor cicilan (bulan) |
| cicilan_perbulan | decimal | Hasil hitung anuitas per bulan |
| total_bayar | decimal | Total pembayaran sampai lunas |
| status | varchar | Lihat [Status Ticketing](#status-ticketing) |
| kondisi_usaha | text | Hasil observasi surveyor |
| omzet_aktual | decimal | Omzet nyata saat survey |
| aset_usaha | decimal | Nilai aset usaha |
| rekomendasi | varchar | `layak` / `tidak_layak` |
| catatan_survey | text | Catatan tambahan surveyor |
| foto_survey_ktp | varchar | Foto KTP saat survey |
| foto_survey_rumah | varchar | Foto rumah saat survey |
| foto_survey_usaha | varchar | Foto usaha saat survey |
| tgl_survey | date | Tanggal pelaksanaan survey |
| catatan_admin | text | Catatan keputusan admin |
| tgl_approval | date | Tanggal disetujui/ditolak |
| tgl_pencairan | date | Tanggal dana dicairkan |
| deleted_at | timestamp | Soft delete |

---

## Relasi Antar Tabel

```
roles ──< users          (1 role punya banyak users)
roles ──< customers      (1 role punya banyak customers)

customers ──< umkm       (1 customer punya banyak UMKM)

umkm      ──< ticketings (1 UMKM bisa ajukan banyak ticket)
bantuan   ──< ticketings (1 program bantuan bisa diajukan banyak ticket)
users     ──< ticketings (1 surveyor / admin bisa handle banyak ticket)
```

**Catatan:** `users` dan `customers` adalah dua tabel terpisah karena menggunakan guard autentikasi berbeda (Multi-Guard Sanctum). Admin dan Surveyor ada di tabel `users`, sedangkan pemohon pembiayaan ada di tabel `customers`.

---

## Alur Penggunaan Aplikasi

### Gambaran Besar

```
[Customer]                [Admin]                 [Survey]
    |                        |                        |
    | 1. Register             |                        |
    | 2. Login                |                        |
    | 3. Lengkapi Profil      |                        |
    |    (KTP, foto, NIK)     |                        |
    | 4. Tambah Data UMKM     |                        |
    | 5. Ajukan Pembiayaan    |                        |
    |         |               |                        |
    |         └──────────────>| 6. Lihat Ticket Masuk  |
    |                         | 7. Verifikasi Customer |
    |                         | 8. Assign Surveyor ───>|
    |                         |                        | 9. Input Hasil Survey
    |                         |<───────────────────────|    (kondisi, omzet,
    |                         |                        |     aset, foto)
    |                         | 10. Review Survey      |
    |                         | 11. Approve / Reject   |
    |<────────────────────────|                        |
    | 12. Lihat Status Akhir  |                        |
```

---

### Detail Setiap Langkah

#### Langkah 1–5: Customer

**1. Register**
- Buka `/register`
- Isi nama, email, password, no. HP
- Akun dibuat dengan `status_verifikasi = pending`

**2. Login**
- Buka `/login`
- Masukkan email & password
- Sistem otomatis redirect ke `/customer/dashboard`

**3. Lengkapi Profil**
- Buka menu **Profil**
- Upload foto KTP, foto rumah, foto selfie
- Isi NIK, tanggal lahir, alamat lengkap
- Profil lengkap diperlukan agar pengajuan bisa diproses

**4. Tambah Data UMKM**
- Buka menu **UMKM**
- Klik **Tambah UMKM**
- Isi data: nama usaha, jenis, sektor, alamat, omzet per bulan
- Upload foto usaha, foto ijin usaha, foto dalam usaha
- Sistem otomatis hitung batas maksimal pinjaman = **3x omzet per bulan**

**5. Ajukan Pembiayaan**
- Buka menu **Ticketing**
- Klik **Ajukan Pembiayaan**
- Pilih UMKM dan program bantuan
- Isi nominal dan tenor
- Sistem tampilkan **preview cicilan anuitas** secara real-time sebelum submit
- Submit → status ticket: **`pending`**

---

#### Langkah 6–11: Admin

**6. Lihat Ticket Masuk**
- Login sebagai Admin → `/admin/ticketings`
- Semua ticket tampil dengan filter status

**7. Verifikasi Customer**
- Klik ticket → buka detail
- Bagian **Verifikasi Customer**: lihat foto KTP, rumah, selfie
- Klik **Verifikasi** → `status_verifikasi customer = verified`
- Klik **Tolak** → `status_verifikasi customer = rejected`

**8. Assign Surveyor**
- Setelah customer terverifikasi, bagian **Assign Surveyor** aktif
- Pilih surveyor dari daftar user role survey
- Klik **Assign** → status ticket: **`survey`**

---

#### Langkah 9: Survey

**9. Input Hasil Survey**
- Login sebagai Surveyor → `/survey/ticketings`
- Lihat daftar ticket yang di-assign ke akun ini
- Klik **Input Survey**
- Isi form:
  - Kondisi usaha (deskripsi)
  - Omzet aktual (Rp/bulan)
  - Aset usaha (Rp)
  - Rekomendasi: `layak` / `tidak_layak`
  - Catatan survey (opsional)
  - Upload foto crosscheck (KTP, rumah, usaha)
- Submit → status ticket: **`reviewed`**

---

#### Langkah 10–11: Admin (Keputusan Akhir)

**10. Review Hasil Survey**
- Buka detail ticket status `reviewed`
- Lihat bagian **Hasil Survey**: semua data dari surveyor

**11. Approve / Reject**
- Bagian **Keputusan Admin** aktif saat status `reviewed`
- Isi catatan admin
- Klik **Approve** → status: **`approved`**, `tgl_approval` terisi
- Klik **Reject** → status: **`rejected`**, `tgl_approval` terisi

---

#### Langkah 12: Customer (Lihat Hasil)

**12. Pantau Status**
- Customer buka menu **Ticketing**
- Status berubah mengikuti proses
- Bisa lihat jadwal cicilan amortisasi lengkap per bulan

---

## Role & Hak Akses

| Fitur | Admin | Survey | Customer |
|---|:---:|:---:|:---:|
| Dashboard statistik | ✓ | - | ✓ (milik sendiri) |
| Kelola Users (CRUD) | ✓ | - | - |
| Kelola Bantuan (CRUD) | ✓ | - | - |
| Lihat daftar Customer | ✓ | - | - |
| Verifikasi Customer | ✓ | - | - |
| Lihat semua Ticket | ✓ | - | - |
| Assign Surveyor | ✓ | - | - |
| Approve / Reject Ticket | ✓ | - | - |
| Lihat ticket yang di-assign | - | ✓ | - |
| Input hasil survey | - | ✓ | - |
| Edit profil sendiri | - | - | ✓ |
| Kelola UMKM sendiri | - | - | ✓ |
| Ajukan pembiayaan | - | - | ✓ |
| Lihat status & cicilan | - | - | ✓ |

---

## Status Ticketing

```
pending ──> survey ──> reviewed ──> approved
                   └──────────> rejected
```

| Status | Keterangan | Dipicu Oleh |
|---|---|---|
| `pending` | Ticket baru diajukan, menunggu verifikasi | Customer submit form |
| `survey` | Surveyor sudah di-assign, menunggu hasil survey | Admin assign surveyor |
| `reviewed` | Hasil survey sudah masuk, menunggu keputusan admin | Surveyor submit hasil |
| `approved` | Pembiayaan disetujui | Admin klik Approve |
| `rejected` | Pembiayaan ditolak | Admin klik Reject |

---

## Formula Cicilan (Anuitas)

Sistem menggunakan metode anuitas (flat per bulan):

```
C = P × [i(1+i)^n] / [(1+i)^n - 1]

C = Cicilan per bulan
P = Pokok pinjaman
i = Bunga per bulan (dalam desimal, contoh: 1.5% = 0.015)
n = Tenor (bulan)
```

---

## Setup Cepat

```bash
# 1. Clone / buka folder
cd sistem-monitoring

# 2. Setup Backend
cd project-backend
composer install
cp .env.example .env
# Edit .env: DB_DATABASE, SESSION_DRIVER=file
php artisan key:generate
php artisan migrate --seed
php artisan serve --port=8000

# 3. Setup Frontend (terminal baru)
cd ../project-frontend
npm install
# Edit .env: VITE_API_URL=http://localhost:8000
npm run dev
```

Buka browser: **http://localhost:5173**

Panduan lengkap ada di:
- [`project-backend/SETUP.md`](project-backend/SETUP.md)
- [`project-frontend/SETUP.md`](project-frontend/SETUP.md)

---

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@umkm.id | password |
| Survey | surveyor@umkm.id | password |
| Customer | budi@gmail.com | password |
| Customer | sari@gmail.com | password |

# Setup Frontend — Sistem Monitoring Penyaluran Pembiayaan UMKM

**Stack:** Vue 3 · Vite 7 · Pinia · Vue Router · Tailwind CSS v4 · Heroicons

---

## Prasyarat

| Tools | Versi |
|---|---|
| Node.js | >= 18.x (disarankan v22) |
| npm | >= 9.x |
| Backend | Sudah running (lihat `project-backend/SETUP.md`) |

---

## Langkah Setup

### 1. Install Dependency

```bash
cd project-frontend
npm install
```

### 2. Konfigurasi `.env`

File `.env` sudah ada. Sesuaikan `VITE_API_URL` dengan cara kamu menjalankan backend:

```env
# =============================================
# Pilih salah satu, comment yang tidak dipakai
# =============================================

# Laragon / php artisan serve (port 8000)
VITE_API_URL=http://localhost:8000

# Herd (uncomment baris ini, comment baris atas)
# VITE_API_URL=http://project-backend.test
```

> Setelah ubah `.env`, restart dev server (`Ctrl+C` lalu `npm run dev` lagi).

### 3. Jalankan Dev Server

```bash
npm run dev
```

Buka browser: [http://localhost:5173](http://localhost:5173)

### 4. Build untuk Production

```bash
npm run build
```

Output ada di folder `dist/`.

---

## Akun Login Demo

| Role | Email | Password | Redirect setelah login |
|---|---|---|---|
| Admin | admin@umkm.id | password | `/admin/dashboard` |
| Survey | surveyor@umkm.id | password | `/survey/ticketings` |
| Customer | budi@gmail.com | password | `/customer/dashboard` |
| Customer | sari@gmail.com | password | `/customer/dashboard` |

Login pakai 1 halaman `/login` — backend yang menentukan role dan frontend redirect otomatis.

---

## Struktur Penting Frontend

```
project-frontend/
├── src/
│   ├── assets/
│   │   └── main.css              ← Hanya @import 'tailwindcss'
│   ├── layouts/
│   │   ├── AdminLayout.vue       ← Sidebar indigo, menu admin
│   │   ├── SurveyLayout.vue      ← Sidebar teal, menu survey
│   │   └── CustomerLayout.vue    ← Sidebar green, menu customer
│   ├── router/
│   │   └── index.js              ← Route guard: cek auth + role
│   ├── stores/
│   │   └── auth.js               ← Pinia store: login, logout, token
│   ├── utils/
│   │   └── api.js                ← Axios instance + interceptor 401
│   └── views/
│       ├── auth/
│       │   ├── Login.vue         ← 1 form, backend tentukan role
│       │   └── Register.vue      ← Khusus customer
│       ├── admin/
│       │   ├── Dashboard.vue     ← Statistik & ticket terbaru
│       │   ├── Ticketings.vue    ← PUSAT AKSI: verifikasi, assign, approve
│       │   ├── Customers.vue     ← View only (verifikasi ada di Ticketing)
│       │   ├── Users.vue         ← CRUD user (admin & survey)
│       │   └── Bantuan.vue       ← CRUD program bantuan
│       ├── survey/
│       │   └── Ticketings.vue    ← Input hasil survey lapangan
│       └── customer/
│           ├── Dashboard.vue     ← Status & ringkasan
│           ├── Profile.vue       ← Edit profil + upload foto dokumen
│           ├── Umkm.vue          ← Kelola data UMKM
│           └── Ticketings.vue    ← Ajukan & lihat status pembiayaan
├── .env                          ← VITE_API_URL (ganti sesuai backend)
└── vite.config.js                ← Proxy /api → backend URL
```

---

## Cara Kerja Proxy

Semua request `axios` ke `/api/...` akan di-proxy Vite ke backend:

```
Frontend (localhost:5173) → /api/login
        ↓ Vite proxy
Backend (localhost:8000) → /api/login
```

Konfigurasi ada di `vite.config.js`:

```js
proxy: {
  '/api': {
    target: env.VITE_API_URL || 'http://localhost:8000',
    changeOrigin: true
  }
}
```

Karena pakai proxy, tidak ada masalah CORS selama dev server running.

---

## Alur Role & Aksi

```
Customer  → Register → Login → Profil → UMKM → Ajukan Pembiayaan
                                                      ↓
Admin     → Ticketings → Verifikasi Customer → Assign Surveyor
                                                      ↓
Survey    → Input Hasil Survey (kondisi, omzet, aset, foto)
                                                      ↓
Admin     → Ticketings → Approve / Reject Pembiayaan
```

---

## Catatan Teknis Penting

### Tailwind CSS v4 + Scoped Style
Setiap `<style scoped>` yang pakai `@apply` **wajib** ada baris pertama:

```css
@reference "tailwindcss";
.input-field {
  @apply w-full px-3 py-2 ...;
}
```

Tanpa `@reference`, Vite akan error: `Cannot apply unknown utility class`.

### Token Disimpan di localStorage
`src/stores/auth.js` menyimpan token di `localStorage.token`. Route guard di `src/router/index.js` cek token + role sebelum izinkan akses halaman.

### Upload File (Multipart)
Halaman yang upload foto (Profile, UMKM, Survey) menggunakan `FormData`:

```js
const fd = new FormData()
fd.append('foto_ktp', fileInput)
await api.post('/customer/profile', fd, {
  headers: { 'Content-Type': 'multipart/form-data' }
})
```

### Preview Amortisasi (Cicilan)
Di halaman pengajuan pembiayaan (`customer/Ticketings.vue`), preview cicilan dihitung real-time via `GET /api/customer/ticketings/preview` dengan debounce 500ms sebelum user submit form.

---

## Troubleshooting

| Error | Solusi |
|---|---|
| `Network Error` / `ECONNREFUSED` | Backend belum running, atau `VITE_API_URL` salah di `.env` |
| `Cannot apply unknown utility 'px-3'` | Tambahkan `@reference "tailwindcss";` di baris pertama `<style scoped>` |
| Redirect loop setelah login | Cek token di localStorage, atau clear localStorage lalu login ulang |
| Halaman blank / 404 setelah refresh | Normal di SPA, perlu config server untuk redirect ke `index.html` (saat production) |
| Upload foto tidak tersimpan | Pastikan backend storage link sudah dibuat: `php artisan storage:link` |

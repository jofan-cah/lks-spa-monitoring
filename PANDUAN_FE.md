# Panduan Step-by-Step Pengerjaan Frontend

> **Proyek:** Sistem Monitoring UMKM — LKS SMK Web Technologies DIY 2026
> **Stack:** Vue 3 + Pinia + Vue Router + Tailwind CSS v4 + Axios
> **Folder kerja:** `project-frontend/`

---

## Daftar Isi

1. [Setup Awal](#1-setup-awal)
2. [Struktur Folder](#2-struktur-folder)
3. [Cara Kerja Sistem (Wajib Dipahami)](#3-cara-kerja-sistem-wajib-dipahami)
4. [Pola Dasar Membuat Halaman Baru](#4-pola-dasar-membuat-halaman-baru)
5. [Menggunakan API](#5-menggunakan-api)
6. [Utility yang Sudah Ada](#6-utility-yang-sudah-ada)
7. [Menggunakan Icon](#7-menggunakan-icon)
8. [Pola Komponen yang Sering Dipakai](#8-pola-komponen-yang-sering-dipakai)
9. [Aturan Tailwind v4](#9-aturan-tailwind-v4)
10. [Checklist Sebelum Selesai](#10-checklist-sebelum-selesai)

---

## 1. Setup Awal

### Prasyarat

- [ ] **Node.js versi 20+** — cek dengan `node -v`, kalau belum install download di nodejs.org
- [ ] **Laravel Herd** sudah jalan → backend aktif di `http://localhost:8000`
- [ ] **DBngin** sudah aktif → MySQL jalan
- [ ] Sudah `cd` ke folder yang benar sebelum menjalankan perintah

### Urutan Setup (Lakukan Sekali Saja)

```bash
# 1. Masuk ke folder frontend
cd project-frontend

# 2. Install semua package yang dibutuhkan
npm install

# 3. Cek apakah backend sudah jalan (buka di browser)
#    → http://localhost:8000/api/health  (harusnya muncul response JSON)
```

### Jalankan Frontend

```bash
cd project-frontend
npm run dev
```

Buka browser → `http://localhost:5173`

> **Kenapa tidak buka `index.html` langsung?**
> Karena Vue butuh dev server untuk routing dan proxy ke backend. Buka selalu lewat `localhost:5173`.

### Penjelasan Proxy (Penting!)

Saat kamu panggil `api.get('/admin/dashboard')`, secara otomatis diteruskan ke:
```
http://localhost:8000/api/admin/dashboard
```
Ini diatur di `vite.config.js`. Kamu tidak perlu ubah apapun — asalkan backend jalan di port 8000.

### Akun untuk Testing

| Role     | Email               | Password  |
|----------|---------------------|-----------|
| Admin    | admin@umkm.id       | password  |
| Surveyor | surveyor@umkm.id    | password  |
| Customer | budi@gmail.com      | password  |

### Cara Debug Masalah Umum

| Gejala | Penyebab | Solusi |
|--------|----------|--------|
| Halaman putih kosong | Error JS | Buka DevTools → tab Console |
| Data tidak muncul | API gagal | Buka DevTools → tab Network, lihat response |
| 401 Unauthorized | Token tidak ada / expired | Logout lalu login ulang |
| 404 Not Found | Route API salah | Cek URL di Network tab, sesuaikan dengan backend |
| CORS error | Backend tidak jalan | Pastikan Laravel Herd aktif |

---

## 2. Struktur Folder

```
project-frontend/
└── src/
    ├── assets/
    │   └── main.css          ← hanya ada @import 'tailwindcss'
    ├── components/           ← komponen reusable (jika diperlukan)
    ├── layouts/              ← layout per role
    │   ├── AdminLayout.vue
    │   ├── SurveyLayout.vue
    │   └── CustomerLayout.vue
    ├── router/
    │   └── index.js          ← semua route terdaftar di sini
    ├── stores/
    │   └── auth.js           ← state autentikasi (Pinia)
    ├── utils/
    │   └── api.js            ← axios instance + helper functions
    └── views/
        ├── auth/
        │   ├── Login.vue
        │   └── Register.vue
        ├── admin/            ← halaman khusus admin
        ├── survey/           ← halaman khusus surveyor
        └── customer/         ← halaman khusus customer
```

**Aturan folder:**
- Halaman baru untuk admin → taruh di `views/admin/`
- Halaman baru untuk customer → taruh di `views/customer/`
- Halaman baru untuk surveyor → taruh di `views/survey/`

---

## 3. Cara Kerja Sistem (Wajib Dipahami)

### Alur Login

```
User isi form Login
  → auth.login(email, password)        [stores/auth.js]
  → POST /api/login ke backend
  → Backend kembalikan { token, user }
  → Token disimpan di localStorage
  → Redirect berdasarkan user.role:
      admin    → /admin/dashboard
      survey   → /survey/ticketings
      customer → /customer/dashboard
```

### Route Guard (Proteksi Halaman)

Semua route sudah dilindungi di `router/index.js`:
- `meta: { auth: true }` → harus sudah login
- `meta: { guest: true }` → hanya bisa diakses saat belum login
- `meta: { role: 'admin' }` → hanya bisa diakses oleh role tersebut

**Jika belum login dan akses halaman protected → otomatis redirect ke `/login`**

### Cara Token Dikirim ke Backend

Sudah otomatis! Di `utils/api.js`, setiap request akan attach header:
```
Authorization: Bearer <token>
```
Tidak perlu set header manual di setiap halaman.

---

## 4. Urutan Koding Membuat Halaman Baru

> Ikuti urutan ini setiap kali membuat halaman. **Jangan loncat-loncat.**

---

### STEP 1 — Buat file `.vue` kosong dulu

Ini yang pertama dibuat. Tujuannya supaya route bisa langsung nunjuk ke file ini.

Contoh kasus: membuat halaman **Laporan** untuk admin.

Buat file baru: `src/views/admin/Laporan.vue`

Isi dulu dengan template minimal agar tidak error saat route dipanggil:

```vue
<template>
  <div class="p-6">
    <h2 class="text-xl font-bold text-gray-800">Laporan</h2>
  </div>
</template>

<script setup>
</script>
```

---

### STEP 2 — Daftarkan route di `router/index.js`

Buka `src/router/index.js`. Cari blok role yang sesuai (`// Admin`, `// Survey`, atau `// Customer`), lalu tambahkan satu baris di dalam `children`:

```js
// Untuk admin → cari bagian ini:
{
  path: '/admin',
  component: () => import('@/layouts/AdminLayout.vue'),
  meta: { auth: true, role: 'admin' },
  children: [
    { path: 'dashboard', name: 'AdminDashboard', component: () => import('@/views/admin/Dashboard.vue') },
    { path: 'laporan',   name: 'AdminLaporan',   component: () => import('@/views/admin/Laporan.vue') }, // ← tambahkan ini
  ],
},
```

**Tes sekarang:** buka `http://localhost:5173/admin/laporan` — halaman harus muncul (walaupun masih kosong). Kalau error, berarti ada typo di path file.

---

### STEP 3 — Tambahkan menu di Layout (jika perlu muncul di sidebar)

Buka `src/layouts/AdminLayout.vue`.

**Bagian 1:** Import icon yang akan dipakai di bagian `import`:
```js
import { DocumentChartBarIcon } from '@heroicons/vue/24/outline'
```

**Bagian 2:** Tambahkan item di array `menuAdmin`:
```js
const menuAdmin = [
  { to: '/admin/dashboard',  icon: ChartBarIcon,         label: 'Dashboard' },
  { to: '/admin/laporan',    icon: DocumentChartBarIcon, label: 'Laporan' }, // ← tambahkan
]
```

---

### STEP 4 — Kembali ke file `.vue`, isi konten halaman

Sekarang baru isi halaman dengan fetch data dan tampilan. Kembali ke `src/views/admin/Laporan.vue`:

```vue
<template>
  <div class="p-6">
    <!-- Judul -->
    <div class="flex items-center gap-2 mb-6">
      <DocumentChartBarIcon class="w-5 h-5 text-gray-500" />
      <h2 class="text-xl font-bold text-gray-800">Laporan</h2>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex justify-center py-16">
      <ArrowPathIcon class="w-6 h-6 animate-spin text-indigo-400" />
    </div>

    <!-- Konten -->
    <template v-else>
      <!-- tampilkan data di sini -->
    </template>
  </div>
</template>

<script setup>
import { DocumentChartBarIcon, ArrowPathIcon } from '@heroicons/vue/24/outline'
import { ref, onMounted } from 'vue'
import api from '@/utils/api'

const loading = ref(true)
const items   = ref([])

onMounted(async () => {
  try {
    const { data } = await api.get('/admin/laporan')
    items.value = data.data
  } finally {
    loading.value = false
  }
})
</script>
```

---

### Ringkasan Urutan

```
STEP 1  →  Buat file .vue (isi minimal dulu)
STEP 2  →  Daftar route di router/index.js
             → Tes di browser, pastikan halaman terbuka
STEP 3  →  Tambah menu di Layout (jika perlu)
STEP 4  →  Isi halaman dengan fetch data + tampilan
```

> **Kenapa file dulu baru route?**
> Kalau route dibuat duluan tapi file belum ada, Vite akan error dan semua halaman bisa ikut rusak.

---

## 5. Menggunakan API

### Import

```js
import api from '@/utils/api'
```

### GET data

```js
const { data } = await api.get('/admin/customers')
// data.data berisi array/object dari backend
const customers = data.data
```

### POST data (form biasa)

```js
const { data } = await api.post('/admin/users', {
  name: 'John',
  email: 'john@example.com',
  password: 'password',
  role: 'survey',
})
```

### POST data (dengan file/foto — FormData)

```js
const formData = new FormData()
formData.append('name', form.value.name)
formData.append('foto_ktp', fileInput.value.files[0])

const { data } = await api.post('/customer/profile', formData)
// Content-Type otomatis di-handle, tidak perlu set manual
```

### PUT / PATCH (update data)

```js
const { data } = await api.put(`/admin/users/${id}`, payload)
```

### DELETE data

```js
await api.delete(`/admin/users/${id}`)
```

### Menangani Error

```js
try {
  const { data } = await api.post('/admin/users', payload)
  // sukses
} catch (err) {
  const pesan = err.response?.data?.message
    || Object.values(err.response?.data?.errors || {})[0]?.[0]
    || 'Terjadi kesalahan'
  alert(pesan)
}
```

---

## 6. Utility yang Sudah Ada

Semua utility ada di `src/utils/api.js`, tinggal import:

```js
import api, { formatRupiah, formatTanggal, statusColor, storageUrl } from '@/utils/api'
```

### `formatRupiah(value)`
Mengubah angka menjadi format Rupiah.
```js
formatRupiah(5000000)  // → "Rp 5.000.000"
```

### `formatTanggal(value)`
Mengubah tanggal ISO menjadi format Indonesia.
```js
formatTanggal('2024-01-15')  // → "15 Januari 2024"
```

### `statusColor(status)`
Mengembalikan class Tailwind untuk badge status.
```js
statusColor('approved')   // → "bg-green-100 text-green-800"
statusColor('pending')    // → "bg-yellow-100 text-yellow-800"
statusColor('rejected')   // → "bg-red-100 text-red-800"
statusColor('disbursed')  // → "bg-emerald-100 text-emerald-800"
statusColor('survey')     // → "bg-blue-100 text-blue-800"
statusColor('reviewed')   // → "bg-purple-100 text-purple-800"
```

Cara pakai di template:
```html
<span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(item.status)">
  {{ item.status }}
</span>
```

### `storageUrl(path)`
Mengubah path relatif file storage menjadi URL lengkap.
```js
storageUrl('foto_ktp/abc.jpg')  // → "http://localhost:8000/storage/foto_ktp/abc.jpg"
```

Cara pakai untuk gambar:
```html
<img v-if="customer.foto_ktp" :src="storageUrl(customer.foto_ktp)" class="h-24 rounded-lg" />
```

---

## 7. Menggunakan Icon

Proyek ini menggunakan **Heroicons v2**. Semua icon dari `@heroicons/vue/24/outline`.

### Cara Import

```js
import {
  UserIcon,
  TrashIcon,
  PencilIcon,
  PlusIcon,
  XMarkIcon,
  EyeIcon,
  ArrowPathIcon,
  CheckIcon,
} from '@heroicons/vue/24/outline'
```

### Cara Pakai di Template

```html
<UserIcon class="w-5 h-5 text-gray-500" />
<TrashIcon class="w-4 h-4 text-red-500" />
```

### Ukuran Icon yang Dipakai di Proyek Ini

| Penggunaan                    | Class         |
|-------------------------------|---------------|
| Icon di judul halaman         | `w-5 h-5`     |
| Icon di sidebar menu          | `w-5 h-5`     |
| Icon di tombol kecil          | `w-4 h-4`     |
| Icon di stat card             | `w-5 h-5`     |
| Icon besar di tengah halaman  | `w-8 h-8`     |
| Loading spinner               | `w-6 h-6 animate-spin` |

### Cari Icon yang Tersedia

Buka: https://heroicons.com — pilih yang sesuai, gunakan versi **Outline**.

---

## 8. Pola Komponen yang Sering Dipakai

### Tabel Data dengan Loading

```html
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
  <div v-if="loading" class="p-8 flex justify-center">
    <ArrowPathIcon class="w-5 h-5 animate-spin text-gray-300" />
  </div>
  <table v-else class="w-full text-sm">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kolom 1</th>
        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Kolom 2</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
      <tr v-for="item in items" :key="item.id">
        <td class="px-4 py-3">{{ item.kolom1 }}</td>
        <td class="px-4 py-3">{{ item.kolom2 }}</td>
      </tr>
      <!-- State kosong -->
      <tr v-if="!items.length">
        <td colspan="2" class="px-4 py-10 text-center">
          <InboxIcon class="w-8 h-8 text-gray-200 mx-auto mb-2" />
          <p class="text-gray-400 text-sm">Belum ada data</p>
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

### Modal

```html
<!-- Trigger -->
<button @click="showModal = true">Buka Modal</button>

<!-- Modal -->
<div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
  <div class="bg-white rounded-xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-4">
      <h3 class="font-bold text-gray-800">Judul Modal</h3>
      <button @click="showModal = false">
        <XMarkIcon class="w-5 h-5 text-gray-400 hover:text-gray-600" />
      </button>
    </div>

    <!-- Konten modal -->
    <p>Isi modal...</p>

    <!-- Footer -->
    <div class="flex gap-2 mt-4">
      <button @click="showModal = false"
        class="flex-1 py-2 border border-gray-300 rounded-lg text-sm">
        Batal
      </button>
      <button @click="simpan"
        class="flex-1 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">
        Simpan
      </button>
    </div>
  </div>
</div>
```

### Form Input

```html
<div>
  <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
  <input
    v-model="form.name"
    type="text"
    required
    placeholder="Masukkan nama"
    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition text-sm"
  />
</div>
```

### Tombol Aksi

```html
<!-- Tombol Utama (Primary) -->
<button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 transition-colors flex items-center gap-2">
  <PlusIcon class="w-4 h-4" />
  Tambah
</button>

<!-- Tombol Bahaya (Danger) -->
<button class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 transition-colors flex items-center gap-2">
  <TrashIcon class="w-4 h-4" />
  Hapus
</button>

<!-- Tombol Link (Ghost) -->
<button class="flex items-center gap-1 text-indigo-600 hover:underline text-xs">
  <EyeIcon class="w-3.5 h-3.5" /> Lihat
</button>
```

### Stat Card (seperti di Dashboard)

```html
<div class="bg-white rounded-xl p-4 shadow-sm flex items-center gap-3">
  <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
    <TicketIcon class="w-5 h-5 text-indigo-600" />
  </div>
  <div>
    <p class="text-xs text-gray-500">Label</p>
    <p class="text-2xl font-bold text-gray-800">{{ nilai }}</p>
  </div>
</div>
```

---

## 9. Aturan Tailwind v4

Proyek ini pakai Tailwind CSS v4. Ada satu aturan penting:

### Jika menggunakan `@apply` di dalam `<style>`, wajib tambahkan `@reference`:

```vue
<style scoped>
@reference "tailwindcss";   /* ← WAJIB ada ini */

.tombol-aktif {
  @apply bg-indigo-600 text-white px-4 py-2 rounded-lg;
}
</style>
```

**Tanpa `@reference`, `@apply` akan error.**

### Solusi lebih mudah: langsung tulis class di template, hindari `@apply`

Tailwind v4 lebih nyaman dipakai langsung di class attribute. Hindari `@apply` kalau tidak perlu.

---

## 10. Checklist Sebelum Selesai

Sebelum menyerahkan pekerjaan, pastikan:

- [ ] Halaman tampil tanpa error di console browser
- [ ] Data berhasil diambil dari API (cek Network tab di DevTools)
- [ ] Loading spinner tampil saat data sedang dimuat
- [ ] State kosong ditangani (tampilkan pesan kalau data kosong)
- [ ] Error dari API ditangani (tidak blank/putih saat request gagal)
- [ ] Halaman sudah didaftarkan di `router/index.js`
- [ ] Role yang sesuai sudah diset di route (`meta: { role: 'admin' }`)
- [ ] Tidak ada `console.log` yang tertinggal
- [ ] Tampilan responsif di layar laptop (minimal 1280px)

---

## Referensi Cepat

| Kebutuhan              | File yang Dibuka                          |
|------------------------|-------------------------------------------|
| Tambah halaman baru    | `src/views/{role}/NamaHalaman.vue`        |
| Tambah route           | `src/router/index.js`                     |
| Tambah menu sidebar    | `src/layouts/{Role}Layout.vue`            |
| Panggil API            | `import api from '@/utils/api'`           |
| Cek siapa yang login   | `import { useAuthStore } from '@/stores/auth'` |
| Format Rupiah          | `import { formatRupiah } from '@/utils/api'` |
| Format Tanggal         | `import { formatTanggal } from '@/utils/api'` |
| Warna badge status     | `import { statusColor } from '@/utils/api'` |
| URL foto dari storage  | `import { storageUrl } from '@/utils/api'` |

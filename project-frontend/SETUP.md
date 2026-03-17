# Panduan Pengerjaan Frontend — Sistem Monitoring Pembiayaan UMKM

Ikuti urutan ini agar tidak ada import error saat mengerjakan komponen.

---

## Urutan Pengerjaan

### 1. Inisialisasi Project

```bash
npm create vue@latest project-frontend -- --router --pinia
cd project-frontend
npm install
npm install axios @heroicons/vue
npm install -D tailwindcss @tailwindcss/vite
```

Hapus file scaffold bawaan yang tidak dipakai:
- `src/views/HomeView.vue`
- `src/views/AboutView.vue`
- `src/components/HelloWorld.vue`
- `src/assets/base.css`, `logo.svg`

---

### 2. Konfigurasi

**`vite.config.js`** — tambah proxy ke backend dan plugin Tailwind:
```js
import tailwindcss from '@tailwindcss/vite'

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd())
  return {
    plugins: [vue(), tailwindcss()],
    server: {
      proxy: {
        '/api': {
          target: env.VITE_API_URL || 'http://localhost:8000',
          changeOrigin: true,
        }
      }
    }
  }
})
```

**`src/assets/main.css`**:
```css
@import 'tailwindcss';
```

**`.env`**:
```env
# Laragon / artisan serve
VITE_API_URL=http://localhost:8000

# Herd (uncomment jika pakai Herd)
# VITE_API_URL=http://project-backend.test
```

> Ganti `VITE_API_URL` sesuai cara menjalankan backend. Nilai ini juga dipakai untuk membangun URL foto storage.

---

### 3. Utility: `src/utils/api.js`

Buat lebih dulu sebelum apapun karena semua view import dari sini.

Yang harus ada:
- Instance axios dengan `baseURL: '/api'`
- Request interceptor: attach Bearer token dari `localStorage`
- Request interceptor: hapus `Content-Type` jika data adalah `FormData` (biar browser auto-set boundary multipart)
- Response interceptor: jika 401 → hapus token & redirect ke `/login`
- Export helper: `formatRupiah`, `formatTanggal`, `statusColor`, `storageUrl`

```js
// storageUrl: bangun URL lengkap ke file storage backend
export const storageUrl = (path) => {
  if (!path) return null
  const base = import.meta.env.VITE_API_URL || 'http://localhost:8000'
  return `${base}/storage/${path}`
}
```

---

### 4. Pinia Store: `src/stores/auth.js`

State yang disimpan: `token`, `user` (dari localStorage).

Method:
- `login(email, password)` → POST `/api/login` → simpan token & user ke localStorage → return `role`
- `register(data)` → POST `/api/register`
- `logout()` → POST ke endpoint sesuai role (`/api/logout` atau `/api/customer/logout`) → hapus localStorage

---

### 5. Router: `src/router/index.js`

Buat semua route dengan `meta: { requiresAuth, role }`:

| Path | Komponen | Meta |
|---|---|---|
| `/login` | `Login.vue` | public |
| `/register` | `Register.vue` | public |
| `/admin/*` | layout Admin + views | requiresAuth, role: admin |
| `/survey/*` | layout Survey + views | requiresAuth, role: survey |
| `/customer/*` | layout Customer + views | requiresAuth, role: customer |

Navigation guard `beforeEach`:
1. Tidak ada token → redirect ke `/login`
2. Ada token tapi role tidak sesuai → redirect ke dashboard role yang benar
3. Sudah login buka `/login` → redirect ke dashboard

---

### 6. Layout

Buat layout per role, masing-masing punya sidebar + `<RouterView />`:

| File | Warna Sidebar | Menu |
|---|---|---|
| `src/layouts/AdminLayout.vue` | Indigo | Dashboard, Ticketing, Users, Bantuan, Customers |
| `src/layouts/SurveyLayout.vue` | Teal | Ticketing |
| `src/layouts/CustomerLayout.vue` | Green | Dashboard, Profil, UMKM, Ticketing |

Semua icon dari `@heroicons/vue/24/outline`.

---

### 7. Halaman Auth

#### `src/views/auth/Login.vue`
- Satu form email + password, tidak ada tab role
- Panggil `auth.login()` → backend yang menentukan role
- Redirect berdasarkan role: `admin → /admin/dashboard`, `survey → /survey/ticketings`, `customer → /customer/dashboard`

#### `src/views/auth/Register.vue`
- Khusus customer
- Field: nama, email, password, no. HP

---

### 8. Views Admin

Kerjakan dalam urutan ini:

#### `src/views/admin/Dashboard.vue`
- Fetch `GET /api/admin/dashboard`
- Tampilkan statistik: total ticket, pending, survey, reviewed, approved, rejected
- Tabel ticket terbaru

#### `src/views/admin/Bantuan.vue`
- Tabel list bantuan
- Modal tambah / edit (CRUD)
- Field: nama, deskripsi, min/max pinjaman, bunga, tenor, syarat, status

#### `src/views/admin/Users.vue`
- Tabel list user (admin & survey saja, bukan customer)
- Modal tambah / edit / hapus
- Role hardcode: `[{id:'1', name:'admin'}, {id:'2', name:'survey'}]`

#### `src/views/admin/Customers.vue`
- **View only** — tidak ada aksi verifikasi di sini
- Tabel list customer
- Modal detail: info pribadi + foto KTP/rumah/selfie (tampil sebagai `<img>`) + daftar UMKM
- Verifikasi dilakukan di halaman Ticketing

#### `src/views/admin/Ticketings.vue`
- Filter status (Semua / Pending / Survey / Reviewed / Approved / Rejected)
- Modal detail ticket berisi 7 bagian:

| Bagian | Konten |
|---|---|
| ① Info Pengajuan | nominal, tenor, cicilan, total bayar |
| ② Verifikasi Customer | foto KTP/rumah/selfie sebagai `<img>`, tombol Verifikasi/Tolak |
| ③ Tracking Progress | step indicator visual (Pengajuan → Survey → Reviewed → Approved) |
| ④ Assign Surveyor | hanya muncul jika customer `verified`, select + tombol Assign |
| ⑤ Hasil Survey | data dari surveyor: kondisi, omzet, aset, rekomendasi, foto survey |
| ⑥ Keputusan Admin | textarea catatan + tombol Approve/Reject (hanya saat status `reviewed`) |
| ⑦ Catatan Admin | tampil jika sudah approved/rejected |

**Aturan tombol Verifikasi:**
- Aktif hanya jika semua 6 dokumen lengkap: NIK, Tgl Lahir, Alamat, Foto KTP, Foto Rumah, Foto Selfie
- Jika ada yang kurang → tampil warning list dokumen yang belum ada

---

### 9. Views Survey

#### `src/views/survey/Ticketings.vue`
- Tabel ticket yang di-assign ke surveyor login
- Tombol **Input Survey** muncul jika status `survey` atau `pending`
- Modal form survey:
  - kondisi_usaha, omzet_aktual, aset_usaha, rekomendasi, catatan_survey
  - Upload foto: foto_survey_ktp, foto_survey_rumah, foto_survey_usaha
  - Kirim via `FormData` (jangan set `Content-Type` manual — biarkan browser auto-set boundary)

---

### 10. Views Customer

Kerjakan dalam urutan ini:

#### `src/views/customer/Dashboard.vue`
- Fetch profil terbaru saat mount → sync `status_verifikasi` ke auth store
- Tampil banner merah jika `status_verifikasi === 'rejected'` → arahkan ke halaman Profil
- Stats: jumlah UMKM, total pengajuan, disetujui
- Daftar ticket terbaru

#### `src/views/customer/Profile.vue`
- Form edit: nama, no. HP, NIK, tanggal lahir, alamat
- Upload foto: KTP, rumah, selfie + KTP
- Foto yang sudah ada tampil sebagai `<img>` preview (pakai `storageUrl()`)
- Kirim via `FormData`

#### `src/views/customer/Umkm.vue`
- List UMKM dalam card
- Modal tambah / edit UMKM
- Upload foto: foto usaha, foto ijin usaha, foto dalam usaha
- Tampil max pinjaman = 3x omzet
- Foto existing tampil sebagai `<img>` saat edit

#### `src/views/customer/Ticketings.vue`
- List semua pengajuan
- Modal ajukan pembiayaan:
  - Pilih UMKM + bantuan + nominal + tenor
  - Preview cicilan anuitas real-time (debounce 500ms → `GET /api/customer/ticketings/preview`)
  - Jadwal cicilan lengkap bisa dilihat sebelum submit
- Tombol lihat jadwal cicilan jika status `approved`

---

## Catatan Teknis Penting

### Tailwind v4 — `@apply` di Scoped Style
Setiap `<style scoped>` yang pakai `@apply` **wajib** baris pertama:
```css
@reference "tailwindcss";
.input-field {
  @apply w-full px-3 py-2 border ...;
}
```

### Upload Foto — FormData
Jangan pernah set `Content-Type: multipart/form-data` secara manual:
```js
// SALAH — boundary tidak ikut
await api.post('/endpoint', fd, { headers: { 'Content-Type': 'multipart/form-data' } })

// BENAR — biarkan interceptor & browser yang handle
await api.post('/endpoint', fd)
```
Interceptor di `api.js` sudah handle: jika `config.data instanceof FormData` → hapus `Content-Type`.

### Menampilkan Foto Storage
```js
import { storageUrl } from '@/utils/api'
```
```html
<img :src="storageUrl(data.foto_ktp)" class="h-20 w-full object-cover rounded-lg" />
```

---

## Checklist Sebelum Submit

- [ ] `src/utils/api.js` sudah ada `storageUrl` dan interceptor FormData
- [ ] Semua foto tampil sebagai `<img>` (bukan hanya centang/ikon)
- [ ] Upload foto berjalan (cek Network tab: request Content-Type ada `boundary=...`)
- [ ] Login satu halaman, redirect otomatis sesuai role
- [ ] Customer `rejected` → muncul banner di dashboard
- [ ] Tombol Verifikasi Customer tidak aktif jika dokumen belum lengkap
- [ ] Assign Surveyor hanya muncul setelah customer `verified`
- [ ] Preview cicilan muncul sebelum submit pengajuan

// ============================================================
// Auth Store — dikelola pakai Pinia (setup store style)
// Bertugas menyimpan state autentikasi user di seluruh aplikasi
// ============================================================

import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/utils/api'

// defineStore('auth', ...) → mendaftarkan store dengan nama 'auth'
// Pakai setup function (bukan options API) supaya lebih fleksibel
export const useAuthStore = defineStore('auth', () => {

  // ----------------------------------------------------------
  // STATE
  // Nilai reaktif yang disimpan di store
  // ----------------------------------------------------------

  // token → JWT token dari server, diambil dari localStorage supaya
  //         tetap ada meski halaman di-refresh
  const token = ref(localStorage.getItem('token') || null)

  // user  → data user yang sedang login (id, name, role, dll.)
  //         disimpan sebagai JSON string di localStorage
  const user  = ref(JSON.parse(localStorage.getItem('user') || 'null'))


  // ----------------------------------------------------------
  // GETTERS (computed)
  // Nilai turunan yang otomatis update kalau state berubah
  // ----------------------------------------------------------

  // isLoggedIn → true kalau token ada, false kalau belum login
  const isLoggedIn = computed(() => !!token.value)

  // role → mengambil field role dari object user (admin / survey / customer)
  const role       = computed(() => user.value?.role || null)

  // isAdmin    → true kalau role-nya 'admin'
  const isAdmin    = computed(() => role.value === 'admin')

  // isSurvey   → true kalau role-nya 'survey' (petugas survei)
  const isSurvey   = computed(() => role.value === 'survey')

  // isCustomer → true kalau role-nya 'customer' (pemilik UMKM)
  const isCustomer = computed(() => role.value === 'customer')


  // ----------------------------------------------------------
  // ACTIONS
  // Fungsi-fungsi untuk mengubah state atau memanggil API
  // ----------------------------------------------------------

  /**
   * setAuth — menyimpan token & data user ke state dan localStorage.
   * Dipanggil setelah login / register berhasil.
   * @param {string} t - JWT token dari response server
   * @param {object} u - object user (id, name, role, dll.)
   */
  function setAuth(t, u) {
    token.value = t
    user.value  = u
    localStorage.setItem('token', t)
    localStorage.setItem('user', JSON.stringify(u))
  }

  /**
   * clearAuth — menghapus semua data auth dari state dan localStorage.
   * Dipanggil saat logout atau sesi habis.
   */
  function clearAuth() {
    token.value = null
    user.value  = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  /**
   * login — mengirim request POST /login ke API.
   * Kalau berhasil, token & user disimpan via setAuth().
   * @param {string} email
   * @param {string} password
   * @returns {object} data user yang baru login
   */
  async function login(email, password) {
    const { data } = await api.post('/login', { email, password })
    setAuth(data.data.token, data.data.user)
    return data.data.user
  }

  /**
   * register — mengirim request POST /register ke API.
   * Role di-set manual ke 'customer' karena registrasi hanya untuk UMKM.
   * Setelah register langsung login otomatis (token langsung disimpan).
   * @param {object} payload - data form registrasi (name, email, password, dll.)
   * @returns {object} data user baru
   */
  async function register(payload) {
    const { data } = await api.post('/register', payload)
    const u = { ...data.data.customer, role: 'customer' }
    setAuth(data.data.token, u)
    return u
  }

  /**
   * logout — mengirim request logout ke API lalu hapus auth lokal.
   * Endpoint berbeda tergantung role:
   *   - customer → POST /customer/logout
   *   - admin / survey → POST /logout
   * Error dari API diabaikan (try/catch kosong) supaya clearAuth()
   * tetap jalan meski request gagal (misal token sudah expired).
   */
  async function logout() {
    try {
      if (isCustomer.value) {
        await api.post('/customer/logout')
      } else {
        await api.post('/logout')
      }
    } catch {}
    clearAuth()
  }


  // ----------------------------------------------------------
  // EXPOSE
  // Semua state, getter, dan action yang bisa dipakai komponen lain
  // ----------------------------------------------------------
  return {
    token, user, isLoggedIn, role, isAdmin, isSurvey, isCustomer,
    setAuth, clearAuth, login, register, logout,
  }
})

import axios from 'axios'

const api = axios.create({
  baseURL: '/api',
  headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
  withCredentials: true,
})

// Attach token dari localStorage
// Kalau data adalah FormData, hapus Content-Type biar browser auto-set boundary multipart
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  if (config.data instanceof FormData) {
    delete config.headers['Content-Type']
  }
  return config
})

// Handle 401 - redirect ke login
api.interceptors.response.use(
  (res) => res,
  (err) => {
    if (err.response?.status === 401) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      window.location.href = '/login'
    }
    return Promise.reject(err)
  }
)

export default api

// Buat URL lengkap ke file storage backend
export const storageUrl = (path) => {
  if (!path) return null
  const base = import.meta.env.VITE_API_URL || 'http://localhost:8000'
  return `${base}/storage/${path}`
}

export const formatRupiah = (value) => {
  if (!value) return 'Rp 0'
  return 'Rp ' + Number(value).toLocaleString('id-ID')
}

export const formatTanggal = (value) => {
  if (!value) return '-'
  return new Date(value).toLocaleDateString('id-ID', {
    day: '2-digit', month: 'long', year: 'numeric',
  })
}

export const statusColor = (status) => {
  const map = {
    pending:   'bg-yellow-100 text-yellow-800',
    survey:    'bg-blue-100 text-blue-800',
    reviewed:  'bg-purple-100 text-purple-800',
    approved:  'bg-green-100 text-green-800',
    rejected:  'bg-red-100 text-red-800',
    disbursed: 'bg-emerald-100 text-emerald-800',
    verified:  'bg-green-100 text-green-800',
    active:    'bg-green-100 text-green-800',
    inactive:  'bg-gray-100 text-gray-700',
  }
  return map[status] || 'bg-gray-100 text-gray-700'
}

import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/utils/api'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('token') || null)
  const user  = ref(JSON.parse(localStorage.getItem('user') || 'null'))

  const isLoggedIn = computed(() => !!token.value)
  const role       = computed(() => user.value?.role || null)
  const isAdmin    = computed(() => role.value === 'admin')
  const isSurvey   = computed(() => role.value === 'survey')
  const isCustomer = computed(() => role.value === 'customer')

  function setAuth(t, u) {
    token.value = t
    user.value  = u
    localStorage.setItem('token', t)
    localStorage.setItem('user', JSON.stringify(u))
  }

  function clearAuth() {
    token.value = null
    user.value  = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  async function login(email, password) {
    const { data } = await api.post('/login', { email, password })
    setAuth(data.data.token, data.data.user)
    return data.data.user
  }

  async function register(payload) {
    const { data } = await api.post('/register', payload)
    const u = { ...data.data.customer, role: 'customer' }
    setAuth(data.data.token, u)
    return u
  }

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

  return {
    token, user, isLoggedIn, role, isAdmin, isSurvey, isCustomer,
    setAuth, clearAuth, login, register, logout,
  }
})

<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-600 to-blue-500 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <BuildingLibraryIcon class="w-9 h-9 text-indigo-600" />
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Sistem Monitoring UMKM</h1>
        <p class="text-gray-500 text-sm mt-1">LKS SMK Web Technologies DIY 2026</p>
      </div>

      <form @submit.prevent="handleLogin" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <div class="relative">
            <EnvelopeIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              v-model="form.email"
              type="email"
              required
              autofocus
              placeholder="Masukkan email"
              class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
            />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <div class="relative">
            <LockClosedIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              v-model="form.password"
              type="password"
              required
              placeholder="Masukkan password"
              class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent outline-none transition"
            />
          </div>
        </div>

        <div v-if="error" class="bg-red-50 border border-red-200 rounded-lg p-3 flex items-start gap-2">
          <ExclamationCircleIcon class="w-4 h-4 text-red-500 flex-shrink-0 mt-0.5" />
          <p class="text-red-700 text-sm">{{ error }}</p>
        </div>

        <button
          type="submit"
          :disabled="loading"
          class="w-full py-2.5 px-4 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 disabled:opacity-50 transition-colors flex items-center justify-center gap-2"
        >
          <ArrowPathIcon v-if="loading" class="w-4 h-4 animate-spin" />
          <ArrowRightOnRectangleIcon v-else class="w-4 h-4" />
          {{ loading ? 'Memproses...' : 'Masuk' }}
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-6">
        Belum punya akun?
        <RouterLink to="/register" class="text-indigo-600 font-medium hover:underline">Daftar sebagai Customer</RouterLink>
      </p>
    </div>
  </div>
</template>

<script setup>
import {
  BuildingLibraryIcon,
  EnvelopeIcon,
  LockClosedIcon,
  ExclamationCircleIcon,
  ArrowPathIcon,
  ArrowRightOnRectangleIcon,
} from '@heroicons/vue/24/outline'
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth   = useAuthStore()
const router = useRouter()

const loading = ref(false)
const error   = ref('')
const form    = ref({ email: '', password: '' })

const redirectByRole = {
  admin:    '/admin/dashboard',
  survey:   '/survey/ticketings',
  customer: '/customer/dashboard',
}

async function handleLogin() {
  loading.value = true
  error.value   = ''
  try {
    const user = await auth.login(form.value.email, form.value.password)
    router.push(redirectByRole[user.role] || '/login')
  } catch (err) {
    error.value = err.response?.data?.message
      || Object.values(err.response?.data?.errors || {})[0]?.[0]
      || 'Login gagal. Periksa kembali email dan password.'
  } finally {
    loading.value = false
  }
}
</script>

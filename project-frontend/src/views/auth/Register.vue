<template>
  <div class="min-h-screen bg-gradient-to-br from-green-600 to-teal-500 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-8">
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
          <UserPlusIcon class="w-9 h-9 text-green-600" />
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Daftar Akun Customer</h1>
        <p class="text-gray-500 text-sm mt-1">Program Pembiayaan Modal UMKM</p>
      </div>

      <form @submit.prevent="handleRegister" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
          <div class="relative">
            <UserIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input v-model="form.name" type="text" required placeholder="Nama lengkap"
              class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" />
          </div>
          <p v-if="errors.name" class="text-red-500 text-xs mt-1">{{ errors.name[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
          <div class="relative">
            <EnvelopeIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input v-model="form.email" type="email" required placeholder="email@example.com"
              class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" />
          </div>
          <p v-if="errors.email" class="text-red-500 text-xs mt-1">{{ errors.email[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
          <div class="relative">
            <PhoneIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input v-model="form.phone" type="tel" placeholder="08xxxxxxxxxx"
              class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
          <div class="relative">
            <LockClosedIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input v-model="form.password" type="password" required placeholder="Min. 8 karakter"
              class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" />
          </div>
          <p v-if="errors.password" class="text-red-500 text-xs mt-1">{{ errors.password[0] }}</p>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
          <div class="relative">
            <LockClosedIcon class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" />
            <input v-model="form.password_confirmation" type="password" required placeholder="Ulangi password"
              class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none" />
          </div>
        </div>

        <div v-if="error" class="bg-red-50 border border-red-200 rounded-lg p-3 flex items-start gap-2">
          <ExclamationCircleIcon class="w-4 h-4 text-red-500 flex-shrink-0 mt-0.5" />
          <p class="text-red-700 text-sm">{{ error }}</p>
        </div>

        <button type="submit" :disabled="loading"
          class="w-full py-2.5 px-4 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 disabled:opacity-50 transition-colors flex items-center justify-center gap-2">
          <ArrowPathIcon v-if="loading" class="w-4 h-4 animate-spin" />
          <UserPlusIcon v-else class="w-4 h-4" />
          {{ loading ? 'Mendaftar...' : 'Daftar Sekarang' }}
        </button>
      </form>

      <p class="text-center text-sm text-gray-500 mt-6">
        Sudah punya akun?
        <RouterLink to="/login" class="text-green-600 font-medium hover:underline">Masuk di sini</RouterLink>
      </p>
    </div>
  </div>
</template>

<script setup>
import {
  UserPlusIcon,
  UserIcon,
  EnvelopeIcon,
  PhoneIcon,
  LockClosedIcon,
  ExclamationCircleIcon,
  ArrowPathIcon,
} from '@heroicons/vue/24/outline'
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const auth   = useAuthStore()
const router = useRouter()

const loading = ref(false)
const error   = ref('')
const errors  = ref({})
const form    = ref({ name: '', email: '', phone: '', password: '', password_confirmation: '' })

async function handleRegister() {
  loading.value = true
  error.value   = ''
  errors.value  = {}
  try {
    await auth.register(form.value)
    router.push('/customer/dashboard')
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors || {}
      error.value  = err.response.data.message || ''
    } else {
      error.value = err.response?.data?.message || 'Registrasi gagal.'
    }
  } finally {
    loading.value = false
  }
}
</script>

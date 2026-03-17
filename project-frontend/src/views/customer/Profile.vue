<template>
  <div class="p-6 max-w-2xl">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Profil Saya</h2>

    <form @submit.prevent="simpan" class="bg-white rounded-xl shadow-sm p-6 space-y-4">
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="text-sm text-gray-700">Nama Lengkap</label>
          <input v-model="form.name" required class="input-field" />
        </div>
        <div>
          <label class="text-sm text-gray-700">No. HP</label>
          <input v-model="form.phone" class="input-field" placeholder="08xxxxxxxxxx" />
        </div>
        <div>
          <label class="text-sm text-gray-700">NIK</label>
          <input v-model="form.nik" maxlength="16" class="input-field" placeholder="16 digit NIK" />
        </div>
        <div>
          <label class="text-sm text-gray-700">Tanggal Lahir</label>
          <input v-model="form.tgl_lahir" type="date" class="input-field" />
        </div>
        <div class="col-span-2">
          <label class="text-sm text-gray-700">Alamat</label>
          <textarea v-model="form.alamat" rows="2" class="input-field" placeholder="Alamat lengkap"></textarea>
        </div>
      </div>

      <!-- Upload Foto -->
      <div class="border-t pt-4">
        <p class="font-medium text-gray-700 mb-3">Upload Dokumen</p>
        <div class="grid grid-cols-3 gap-4">
          <div v-for="field in fotoFields" :key="field.key">
            <label class="text-sm text-gray-700">{{ field.label }}</label>
            <div class="mt-1">
              <a v-if="profile?.[field.key]" :href="storageUrl(profile[field.key])" target="_blank">
                <img :src="storageUrl(profile[field.key])" class="h-20 w-full object-cover rounded-lg border border-gray-200 mb-1" />
              </a>
              <input type="file" accept="image/*" @change="e => files[field.key] = e.target.files[0]"
                class="w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-green-50 file:text-green-700" />
            </div>
          </div>
        </div>
      </div>

      <p v-if="successMsg" class="text-green-600 text-sm bg-green-50 p-2 rounded">{{ successMsg }}</p>
      <p v-if="errorMsg" class="text-red-600 text-sm bg-red-50 p-2 rounded">{{ errorMsg }}</p>

      <button type="submit" :disabled="saving"
        class="w-full py-2 bg-green-600 text-white rounded-lg font-medium hover:bg-green-700 disabled:opacity-50">
        {{ saving ? 'Menyimpan...' : 'Simpan Profil' }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import api, { storageUrl } from '@/utils/api'

const auth       = useAuthStore()
const saving     = ref(false)
const successMsg = ref('')
const errorMsg   = ref('')
const profile    = ref(null)
const files      = ref({})

const form = ref({ name: '', phone: '', nik: '', alamat: '', tgl_lahir: '' })

const fotoFields = [
  { key: 'foto_ktp', label: 'Foto KTP' },
  { key: 'foto_rumah', label: 'Foto Rumah' },
  { key: 'foto_selfie', label: 'Foto Selfie + KTP' },
]

async function fetchProfile() {
  const { data } = await api.get('/customer/profile')
  profile.value = data.data
  form.value = {
    name: data.data.name || '',
    phone: data.data.phone || '',
    nik: data.data.nik || '',
    alamat: data.data.alamat || '',
    tgl_lahir: data.data.tgl_lahir || '',
  }
}

async function simpan() {
  saving.value = true
  successMsg.value = ''
  errorMsg.value = ''
  try {
    const fd = new FormData()
    Object.entries(form.value).forEach(([k, v]) => { if (v) fd.append(k, v) })
    Object.entries(files.value).forEach(([k, v]) => { if (v) fd.append(k, v) })

    const { data } = await api.post('/customer/profile', fd)
    profile.value = data.data
    auth.user = { ...auth.user, name: data.data.name, status_verifikasi: data.data.status_verifikasi }
    localStorage.setItem('user', JSON.stringify(auth.user))
    successMsg.value = 'Profil berhasil diperbarui!'
  } catch (err) {
    errorMsg.value = err.response?.data?.message || 'Gagal menyimpan profil.'
  } finally {
    saving.value = false
  }
}

onMounted(fetchProfile)
</script>

<style scoped>
@reference "tailwindcss";
.input-field {
  @apply w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none mt-1;
}
</style>

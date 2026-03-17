<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-xl font-bold text-gray-800">UMKM Saya</h2>
      <button @click="openModal()" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
        + Daftarkan UMKM
      </button>
    </div>

    <div v-if="loading" class="text-center text-gray-400 py-8">Memuat...</div>

    <div v-else-if="!umkmList.length" class="bg-white rounded-xl shadow-sm p-8 text-center">
      <p class="text-gray-400">Belum ada UMKM terdaftar.</p>
      <button @click="openModal()" class="mt-3 text-green-600 text-sm hover:underline">Daftarkan UMKM pertama Anda →</button>
    </div>

    <div v-else class="grid md:grid-cols-2 gap-4">
      <div v-for="u in umkmList" :key="u.id" class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex justify-between items-start">
          <div>
            <h3 class="font-bold text-gray-800">{{ u.nama_usaha }}</h3>
            <p class="text-sm text-gray-500">{{ u.jenis_usaha }} · {{ u.sektor_usaha }}</p>
          </div>
          <span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(u.status)">
            {{ u.status }}
          </span>
        </div>
        <p class="text-sm text-gray-600 mt-2">{{ u.alamat_usaha }}</p>
        <p class="text-sm font-medium text-green-600 mt-1">Omzet: {{ formatRp(u.omzet_perbulan) }}/bln</p>
        <p class="text-xs text-gray-400 mt-1">Max pinjaman: {{ formatRp(u.omzet_perbulan * 3) }}</p>

        <div class="flex gap-2 mt-4">
          <button @click="openModal(u)"
            class="flex-1 py-1.5 border border-green-600 text-green-600 rounded-lg text-xs hover:bg-green-50">
            Edit
          </button>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
        <h3 class="font-bold text-gray-800 mb-4">{{ editing ? 'Edit UMKM' : 'Daftarkan UMKM' }}</h3>

        <form @submit.prevent="simpan" class="space-y-3">
          <div>
            <label class="text-sm text-gray-700">Nama Usaha</label>
            <input v-model="form.nama_usaha" required class="input-field" placeholder="Nama usaha" />
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="text-sm text-gray-700">Jenis Usaha</label>
              <input v-model="form.jenis_usaha" required class="input-field" placeholder="Kuliner, Retail, ..." />
            </div>
            <div>
              <label class="text-sm text-gray-700">Sektor Usaha</label>
              <input v-model="form.sektor_usaha" class="input-field" placeholder="Makanan, Perdagangan, ..." />
            </div>
          </div>
          <div>
            <label class="text-sm text-gray-700">Alamat Usaha</label>
            <textarea v-model="form.alamat_usaha" rows="2" class="input-field" placeholder="Alamat lengkap usaha"></textarea>
          </div>
          <div>
            <label class="text-sm text-gray-700">Omzet Per Bulan (Rp)</label>
            <input v-model="form.omzet_perbulan" type="number" required min="0" class="input-field" />
            <p v-if="form.omzet_perbulan" class="text-xs text-green-600 mt-1">
              Max pinjaman: {{ formatRp(form.omzet_perbulan * 3) }}
            </p>
          </div>

          <!-- Upload Foto -->
          <div class="border-t pt-3">
            <p class="text-sm font-medium text-gray-700 mb-2">Foto Usaha</p>
            <div class="space-y-2">
              <div v-for="field in fotoFields" :key="field.key">
                <label class="text-xs text-gray-700">{{ field.label }}</label>
                <a v-if="editing && editing[field.key]" :href="storageUrl(editing[field.key])" target="_blank">
                  <img :src="storageUrl(editing[field.key])" class="h-16 w-full object-cover rounded-lg border border-gray-200 mt-1 mb-1" />
                </a>
                <input type="file" accept="image/*" @change="e => files[field.key] = e.target.files[0]"
                  class="w-full mt-1 text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-green-50 file:text-green-700" />
              </div>
            </div>
          </div>

          <p v-if="formError" class="text-red-600 text-sm">{{ formError }}</p>

          <div class="flex gap-3 pt-2">
            <button type="submit" :disabled="saving"
              class="flex-1 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 disabled:opacity-50">
              {{ saving ? 'Menyimpan...' : 'Simpan' }}
            </button>
            <button type="button" @click="showModal = false"
              class="flex-1 py-2 border border-gray-300 rounded-lg text-sm">Batal</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api, { formatRupiah, statusColor, storageUrl } from '@/utils/api'

const loading   = ref(true)
const saving    = ref(false)
const showModal = ref(false)
const editing   = ref(null)
const formError = ref('')
const umkmList  = ref([])
const files     = ref({})

const defaultForm = { nama_usaha: '', jenis_usaha: '', sektor_usaha: '', alamat_usaha: '', omzet_perbulan: 0 }
const form = ref({ ...defaultForm })

const fotoFields = [
  { key: 'foto_usaha', label: 'Foto Tampak Depan Usaha' },
  { key: 'foto_ijin_usaha', label: 'Foto SIUP / NIB' },
  { key: 'foto_dalam_usaha', label: 'Foto Kondisi Dalam Usaha' },
]

const formatRp = (v) => formatRupiah(v)

async function fetchData() {
  loading.value = true
  const { data } = await api.get('/customer/umkm')
  umkmList.value = data.data
  loading.value = false
}

function openModal(item = null) {
  editing.value   = item
  formError.value = ''
  files.value     = {}
  form.value = item
    ? { nama_usaha: item.nama_usaha, jenis_usaha: item.jenis_usaha, sektor_usaha: item.sektor_usaha || '',
        alamat_usaha: item.alamat_usaha || '', omzet_perbulan: item.omzet_perbulan }
    : { ...defaultForm }
  showModal.value = true
}

async function simpan() {
  saving.value    = true
  formError.value = ''
  try {
    const fd = new FormData()
    Object.entries(form.value).forEach(([k, v]) => fd.append(k, v))
    Object.entries(files.value).forEach(([k, v]) => { if (v) fd.append(k, v) })

    if (editing.value) {
      await api.post(`/customer/umkm/${editing.value.id}`, fd)
    } else {
      await api.post('/customer/umkm', fd)
    }
    showModal.value = false
    await fetchData()
  } catch (err) {
    formError.value = err.response?.data?.message || 'Gagal menyimpan UMKM.'
  } finally {
    saving.value = false
  }
}

onMounted(fetchData)
</script>

<style scoped>
@reference "tailwindcss";
.input-field {
  @apply w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none mt-1;
}
</style>

<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center gap-2">
        <BanknotesIcon class="w-5 h-5 text-gray-500" />
        <h2 class="text-xl font-bold text-gray-800">Master Bantuan</h2>
      </div>
      <button @click="openModal()" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">
        <PlusIcon class="w-4 h-4" />
        Tambah Bantuan
      </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
      <div v-if="loading" class="p-8 flex justify-center">
        <ArrowPathIcon class="w-5 h-5 animate-spin text-gray-300" />
      </div>
      <table v-else class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama Bantuan</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Min - Max Pinjaman</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Bunga</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Max Tenor</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Status</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="b in bantuanList" :key="b.id">
            <td class="px-4 py-3">
              <p class="font-medium">{{ b.nama_bantuan }}</p>
              <p class="text-xs text-gray-500">{{ b.deskripsi }}</p>
            </td>
            <td class="px-4 py-3">{{ formatRp(b.min_pinjaman) }} – {{ formatRp(b.max_pinjaman) }}</td>
            <td class="px-4 py-3">{{ b.bunga_persen }}%/bln</td>
            <td class="px-4 py-3">{{ b.max_tenor }} bulan</td>
            <td class="px-4 py-3">
              <span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(b.status)">
                {{ b.status }}
              </span>
            </td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">
                <button @click="openModal(b)" class="flex items-center gap-1 text-indigo-600 hover:underline text-xs">
                  <PencilSquareIcon class="w-3.5 h-3.5" /> Edit
                </button>
                <button @click="hapus(b.id)" class="flex items-center gap-1 text-red-600 hover:underline text-xs">
                  <TrashIcon class="w-3.5 h-3.5" /> Hapus
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl w-full max-w-lg p-6">
        <div class="flex items-center gap-2 mb-4">
          <BanknotesIcon class="w-5 h-5 text-indigo-500" />
          <h3 class="font-bold text-gray-800">{{ editing ? 'Edit Bantuan' : 'Tambah Bantuan' }}</h3>
        </div>

        <form @submit.prevent="simpan" class="space-y-3">
          <div>
            <label class="text-sm text-gray-700">Nama Bantuan</label>
            <input v-model="form.nama_bantuan" required class="input-field" placeholder="Nama bantuan" />
          </div>
          <div>
            <label class="text-sm text-gray-700">Deskripsi</label>
            <textarea v-model="form.deskripsi" rows="2" class="input-field" placeholder="Deskripsi bantuan"></textarea>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="text-sm text-gray-700">Min Pinjaman (Rp)</label>
              <input v-model="form.min_pinjaman" type="number" required min="0" class="input-field" />
            </div>
            <div>
              <label class="text-sm text-gray-700">Max Pinjaman (Rp)</label>
              <input v-model="form.max_pinjaman" type="number" required min="0" class="input-field" />
            </div>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="text-sm text-gray-700">Bunga %/bulan</label>
              <input v-model="form.bunga_persen" type="number" step="0.1" required min="0" class="input-field" />
            </div>
            <div>
              <label class="text-sm text-gray-700">Max Tenor (bulan)</label>
              <input v-model="form.max_tenor" type="number" required min="1" class="input-field" />
            </div>
          </div>
          <div>
            <label class="text-sm text-gray-700">Syarat</label>
            <textarea v-model="form.syarat" rows="2" class="input-field" placeholder="Syarat pengajuan"></textarea>
          </div>
          <div>
            <label class="text-sm text-gray-700">Status</label>
            <select v-model="form.status" class="input-field">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

          <div v-if="formError" class="bg-red-50 border border-red-200 rounded-lg p-2 flex gap-2">
            <ExclamationCircleIcon class="w-4 h-4 text-red-500 flex-shrink-0" />
            <p class="text-red-600 text-sm">{{ formError }}</p>
          </div>

          <div class="flex gap-3 pt-2">
            <button type="submit" :disabled="saving"
              class="flex-1 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700 disabled:opacity-50 flex items-center justify-center gap-2">
              <ArrowPathIcon v-if="saving" class="w-4 h-4 animate-spin" />
              <CheckIcon v-else class="w-4 h-4" />
              {{ saving ? 'Menyimpan...' : 'Simpan' }}
            </button>
            <button type="button" @click="showModal = false"
              class="flex-1 py-2 border border-gray-300 rounded-lg text-sm hover:bg-gray-50 flex items-center justify-center gap-2">
              <XMarkIcon class="w-4 h-4" /> Batal
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import {
  BanknotesIcon,
  PlusIcon,
  PencilSquareIcon,
  TrashIcon,
  ArrowPathIcon,
  ExclamationCircleIcon,
  CheckIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline'
import { ref, onMounted } from 'vue'
import api, { formatRupiah, statusColor } from '@/utils/api'

const loading     = ref(true)
const saving      = ref(false)
const showModal   = ref(false)
const editing     = ref(null)
const formError   = ref('')
const bantuanList = ref([])

const defaultForm = {
  nama_bantuan: '', deskripsi: '', min_pinjaman: 0, max_pinjaman: 0,
  bunga_persen: 0, max_tenor: 12, syarat: '', status: 'active',
}
const form = ref({ ...defaultForm })
const formatRp = (v) => formatRupiah(v)

async function fetchData() {
  loading.value = true
  const { data } = await api.get('/admin/bantuan')
  bantuanList.value = data.data
  loading.value = false
}

function openModal(item = null) {
  editing.value   = item
  formError.value = ''
  form.value = item ? { ...item } : { ...defaultForm }
  showModal.value = true
}

async function simpan() {
  saving.value    = true
  formError.value = ''
  try {
    if (editing.value) {
      await api.put(`/admin/bantuan/${editing.value.id}`, form.value)
    } else {
      await api.post('/admin/bantuan', form.value)
    }
    showModal.value = false
    await fetchData()
  } catch (err) {
    formError.value = err.response?.data?.message || 'Gagal menyimpan.'
  } finally {
    saving.value = false
  }
}

async function hapus(id) {
  if (!confirm('Yakin hapus bantuan ini?')) return
  await api.delete(`/admin/bantuan/${id}`)
  await fetchData()
}

onMounted(fetchData)
</script>

<style scoped>
@reference "tailwindcss";
.input-field {
  @apply w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none mt-1;
}
</style>

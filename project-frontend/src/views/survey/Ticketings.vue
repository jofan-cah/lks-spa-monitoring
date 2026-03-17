<template>
  <div class="p-6">
    <div class="flex items-center gap-2 mb-6">
      <ClipboardDocumentListIcon class="w-5 h-5 text-gray-500" />
      <h2 class="text-xl font-bold text-gray-800">Daftar Ticket Survey</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
      <div v-if="loading" class="p-8 flex justify-center">
        <ArrowPathIcon class="w-5 h-5 animate-spin text-gray-300" />
      </div>
      <table v-else class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Customer / UMKM</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Bantuan</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nominal</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Status</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="t in ticketings" :key="t.id">
            <td class="px-4 py-3">
              <p class="font-medium">{{ t.umkm?.customer?.name }}</p>
              <p class="text-xs text-gray-500">{{ t.umkm?.nama_usaha }} · {{ t.umkm?.jenis_usaha }}</p>
              <p class="text-xs text-gray-400">{{ t.umkm?.alamat_usaha }}</p>
            </td>
            <td class="px-4 py-3 text-gray-600">{{ t.bantuan?.nama_bantuan }}</td>
            <td class="px-4 py-3 font-medium">{{ formatRp(t.nominal_diajukan) }}</td>
            <td class="px-4 py-3">
              <span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(t.status)">
                {{ t.status }}
              </span>
            </td>
            <td class="px-4 py-3">
              <button v-if="['survey','pending'].includes(t.status)"
                @click="openSurvey(t)"
                class="flex items-center gap-1 text-teal-600 hover:underline text-xs font-medium">
                <PencilSquareIcon class="w-3.5 h-3.5" /> Input Survey
              </button>
              <button v-else @click="selectedTicket = t" class="flex items-center gap-1 text-indigo-600 hover:underline text-xs">
                <EyeIcon class="w-3.5 h-3.5" /> Lihat
              </button>
            </td>
          </tr>
          <tr v-if="!ticketings.length">
            <td colspan="5" class="px-4 py-10 text-center">
              <InboxIcon class="w-8 h-8 text-gray-200 mx-auto mb-2" />
              <p class="text-gray-400 text-sm">Tidak ada ticket</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal Input Survey -->
    <div v-if="showSurveyModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center gap-2 mb-4">
          <MapPinIcon class="w-5 h-5 text-teal-500" />
          <h3 class="font-bold text-gray-800 text-lg">Input Hasil Survey</h3>
        </div>

        <div class="bg-teal-50 rounded-lg p-3 mb-4 text-sm">
          <p><span class="text-gray-500">Customer:</span> <span class="font-medium">{{ selectedTicket?.umkm?.customer?.name }}</span></p>
          <p><span class="text-gray-500">UMKM:</span> {{ selectedTicket?.umkm?.nama_usaha }}</p>
          <p><span class="text-gray-500">Nominal:</span> {{ formatRp(selectedTicket?.nominal_diajukan) }} · {{ selectedTicket?.tenor_bulan }} bulan</p>
        </div>

        <form @submit.prevent="submitSurvey" class="space-y-3">
          <div>
            <label class="text-sm text-gray-700">Kondisi Usaha</label>
            <textarea v-model="surveyForm.kondisi_usaha" required rows="2"
              class="input-field" placeholder="Deskripsikan kondisi usaha saat survey"></textarea>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="text-sm text-gray-700">Omzet Aktual (Rp/bln)</label>
              <input v-model="surveyForm.omzet_aktual" type="number" required min="0" class="input-field" />
            </div>
            <div>
              <label class="text-sm text-gray-700">Aset Usaha (Rp)</label>
              <input v-model="surveyForm.aset_usaha" type="number" required min="0" class="input-field" />
            </div>
          </div>
          <div>
            <label class="text-sm text-gray-700">Rekomendasi</label>
            <select v-model="surveyForm.rekomendasi" required class="input-field">
              <option value="">Pilih rekomendasi</option>
              <option value="layak">Layak</option>
              <option value="tidak_layak">Tidak Layak</option>
            </select>
          </div>
          <div>
            <label class="text-sm text-gray-700">Catatan Survey</label>
            <textarea v-model="surveyForm.catatan_survey" rows="2"
              class="input-field" placeholder="Catatan tambahan (opsional)"></textarea>
          </div>

          <div class="border-t pt-3">
            <p class="text-sm font-medium text-gray-700 mb-2 flex items-center gap-1">
              <CameraIcon class="w-4 h-4" /> Foto Crosscheck
            </p>
            <div class="grid grid-cols-3 gap-3">
              <div v-for="field in fotoFields" :key="field.key">
                <label class="text-xs text-gray-700">{{ field.label }}</label>
                <input type="file" accept="image/*" @change="e => surveyFiles[field.key] = e.target.files[0]"
                  class="w-full mt-1 text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100" />
              </div>
            </div>
          </div>

          <div v-if="formError" class="bg-red-50 border border-red-200 rounded-lg p-2 flex gap-2">
            <ExclamationCircleIcon class="w-4 h-4 text-red-500 flex-shrink-0" />
            <p class="text-red-600 text-sm">{{ formError }}</p>
          </div>

          <div class="flex gap-3 pt-2">
            <button type="submit" :disabled="saving"
              class="flex-1 py-2 bg-teal-600 text-white rounded-lg text-sm hover:bg-teal-700 disabled:opacity-50 flex items-center justify-center gap-2">
              <ArrowPathIcon v-if="saving" class="w-4 h-4 animate-spin" />
              <CheckIcon v-else class="w-4 h-4" />
              {{ saving ? 'Menyimpan...' : 'Simpan Hasil Survey' }}
            </button>
            <button type="button" @click="showSurveyModal = false"
              class="flex-1 py-2 border border-gray-300 rounded-lg text-sm flex items-center justify-center gap-2">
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
  ClipboardDocumentListIcon,
  PencilSquareIcon,
  EyeIcon,
  ArrowPathIcon,
  InboxIcon,
  MapPinIcon,
  CameraIcon,
  CheckIcon,
  XMarkIcon,
  ExclamationCircleIcon,
} from '@heroicons/vue/24/outline'
import { ref, onMounted } from 'vue'
import api, { formatRupiah, statusColor } from '@/utils/api'

const loading         = ref(true)
const saving          = ref(false)
const showSurveyModal = ref(false)
const formError       = ref('')
const ticketings      = ref([])
const selectedTicket  = ref(null)

const surveyForm  = ref({ kondisi_usaha: '', omzet_aktual: '', aset_usaha: '', rekomendasi: '', catatan_survey: '' })
const surveyFiles = ref({})

const fotoFields = [
  { key: 'foto_survey_ktp',   label: 'Foto KTP' },
  { key: 'foto_survey_rumah', label: 'Foto Rumah' },
  { key: 'foto_survey_usaha', label: 'Foto Usaha' },
]

const formatRp = (v) => formatRupiah(v)

async function fetchData() {
  loading.value = true
  const { data } = await api.get('/survey/ticketings')
  ticketings.value = data.data
  loading.value    = false
}

function openSurvey(t) {
  selectedTicket.value = t
  surveyForm.value     = { kondisi_usaha: '', omzet_aktual: '', aset_usaha: '', rekomendasi: '', catatan_survey: '' }
  surveyFiles.value    = {}
  formError.value      = ''
  showSurveyModal.value = true
}

async function submitSurvey() {
  saving.value    = true
  formError.value = ''
  try {
    const fd = new FormData()
    Object.entries(surveyForm.value).forEach(([k, v]) => fd.append(k, v))
    Object.entries(surveyFiles.value).forEach(([k, v]) => { if (v) fd.append(k, v) })
    await api.post(`/survey/ticketings/${selectedTicket.value.id}`, fd)
    showSurveyModal.value = false
    await fetchData()
  } catch (err) {
    formError.value = err.response?.data?.message || 'Gagal menyimpan survey.'
  } finally {
    saving.value = false
  }
}

onMounted(fetchData)
</script>

<style scoped>
@reference "tailwindcss";
.input-field {
  @apply w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 outline-none mt-1;
}
</style>

<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-xl font-bold text-gray-800">Pengajuan Bantuan</h2>
      <button @click="openAjukan()" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">
        + Ajukan Bantuan
      </button>
    </div>

    <div v-if="loading" class="text-center text-gray-400 py-8">Memuat...</div>

    <div v-else-if="!ticketings.length" class="bg-white rounded-xl shadow-sm p-8 text-center">
      <p class="text-gray-400">Belum ada pengajuan bantuan.</p>
    </div>

    <div v-else class="space-y-4">
      <div v-for="t in ticketings" :key="t.id"
        class="bg-white rounded-xl shadow-sm p-5">
        <div class="flex justify-between items-start">
          <div>
            <h3 class="font-bold text-gray-800">{{ t.umkm?.nama_usaha }}</h3>
            <p class="text-sm text-gray-500">{{ t.bantuan?.nama_bantuan }}</p>
          </div>
          <span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(t.status)">
            {{ t.status }}
          </span>
        </div>

        <div class="grid grid-cols-3 gap-4 mt-3 text-sm">
          <div>
            <p class="text-xs text-gray-500">Nominal</p>
            <p class="font-bold text-indigo-700">{{ formatRp(t.nominal_diajukan) }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Tenor</p>
            <p class="font-medium">{{ t.tenor_bulan }} bulan</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Cicilan/Bulan</p>
            <p class="font-medium text-green-600">{{ formatRp(t.cicilan_perbulan) }}</p>
          </div>
        </div>

        <!-- Survey info -->
        <div v-if="t.rekomendasi" class="mt-3 pt-3 border-t border-gray-100">
          <p class="text-xs text-gray-500">Rekomendasi Surveyor:
            <span :class="t.rekomendasi === 'layak' ? 'text-green-600 font-bold' : 'text-red-600 font-bold'">
              {{ t.rekomendasi === 'layak' ? 'LAYAK' : 'TIDAK LAYAK' }}
            </span>
          </p>
        </div>

        <!-- Catatan admin -->
        <div v-if="t.catatan_admin" class="mt-2">
          <p class="text-xs text-gray-500">Catatan Admin: <span class="text-gray-700">{{ t.catatan_admin }}</span></p>
        </div>

        <!-- Tombol lihat cicilan -->
        <button v-if="['approved','disbursed'].includes(t.status)"
          @click="lihatCicilan(t)"
          class="mt-3 w-full py-1.5 border border-green-600 text-green-600 rounded-lg text-xs hover:bg-green-50 font-medium">
          Lihat Jadwal Cicilan
        </button>
      </div>
    </div>

    <!-- Modal Ajukan -->
    <div v-if="showAjukanModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl w-full max-w-lg p-6 max-h-[90vh] overflow-y-auto">
        <h3 class="font-bold text-gray-800 mb-4">Ajukan Bantuan Pembiayaan</h3>

        <form @submit.prevent="submitAjukan" class="space-y-3">
          <div>
            <label class="text-sm text-gray-700">Pilih UMKM</label>
            <select v-model="ajukanForm.umkm_id" required class="input-field" @change="onUmkmChange">
              <option value="">Pilih UMKM</option>
              <option v-for="u in umkmList" :key="u.id" :value="u.id">
                {{ u.nama_usaha }} (Omzet: {{ formatRp(u.omzet_perbulan) }}/bln)
              </option>
            </select>
          </div>

          <div>
            <label class="text-sm text-gray-700">Jenis Bantuan</label>
            <select v-model="ajukanForm.bantuan_id" required class="input-field" @change="onBantuanChange">
              <option value="">Pilih Bantuan</option>
              <option v-for="b in bantuanList" :key="b.id" :value="b.id">
                {{ b.nama_bantuan }} ({{ b.bunga_persen }}%/bln, max {{ b.max_tenor }} bln)
              </option>
            </select>
            <p v-if="selectedBantuan" class="text-xs text-gray-500 mt-1">
              Range: {{ formatRp(selectedBantuan.min_pinjaman) }} – {{ formatRp(selectedBantuan.max_pinjaman) }}
            </p>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label class="text-sm text-gray-700">Nominal (Rp)</label>
              <input v-model="ajukanForm.nominal_diajukan" type="number" required min="1"
                class="input-field" @input="hitungPreview" />
              <p v-if="selectedUmkm" class="text-xs text-amber-600 mt-1">
                Maks: {{ formatRp(selectedUmkm.omzet_perbulan * 3) }} (3x omzet)
              </p>
            </div>
            <div>
              <label class="text-sm text-gray-700">Tenor (bulan)</label>
              <input v-model="ajukanForm.tenor_bulan" type="number" required min="1"
                :max="selectedBantuan?.max_tenor || 36"
                class="input-field" @input="hitungPreview" />
            </div>
          </div>

          <!-- Preview Cicilan -->
          <div v-if="preview" class="bg-green-50 rounded-lg p-4 space-y-2">
            <p class="font-medium text-green-800 text-sm">Preview Cicilan</p>
            <div class="grid grid-cols-3 gap-3 text-sm">
              <div>
                <p class="text-xs text-gray-500">Cicilan/Bulan</p>
                <p class="font-bold text-green-700">{{ formatRp(preview.cicilan_perbulan) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Total Bayar</p>
                <p class="font-medium">{{ formatRp(preview.total_bayar) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Total Bunga</p>
                <p class="font-medium text-amber-600">{{ formatRp(preview.total_bunga) }}</p>
              </div>
            </div>

            <!-- Tabel amortisasi ringkas -->
            <details class="mt-2">
              <summary class="text-xs text-green-700 cursor-pointer hover:underline">Lihat jadwal lengkap</summary>
              <div class="mt-2 overflow-x-auto">
                <table class="w-full text-xs">
                  <thead><tr class="text-gray-500">
                    <th class="text-left py-1">Bln</th>
                    <th class="text-right py-1">Sisa Pokok</th>
                    <th class="text-right py-1">Bunga</th>
                    <th class="text-right py-1">Pokok</th>
                    <th class="text-right py-1">Cicilan</th>
                  </tr></thead>
                  <tbody>
                    <tr v-for="j in preview.jadwal" :key="j.bulan" class="border-t border-green-100">
                      <td class="py-1">{{ j.bulan }}</td>
                      <td class="text-right py-1">{{ formatRp(j.sisa_pokok) }}</td>
                      <td class="text-right py-1">{{ formatRp(j.bunga) }}</td>
                      <td class="text-right py-1">{{ formatRp(j.pokok) }}</td>
                      <td class="text-right py-1 font-medium">{{ formatRp(j.cicilan) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </details>
          </div>

          <p v-if="formError" class="text-red-600 text-sm">{{ formError }}</p>

          <div class="flex gap-3 pt-2">
            <button type="submit" :disabled="saving || !preview"
              class="flex-1 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 disabled:opacity-50">
              {{ saving ? 'Mengajukan...' : 'Ajukan Sekarang' }}
            </button>
            <button type="button" @click="showAjukanModal = false"
              class="flex-1 py-2 border border-gray-300 rounded-lg text-sm">Batal</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Modal Cicilan -->
    <div v-if="cicilanData" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-start mb-4">
          <h3 class="font-bold text-gray-800 text-lg">Jadwal Cicilan</h3>
          <button @click="cicilanData = null" class="text-gray-400 hover:text-gray-600 text-xl">✕</button>
        </div>

        <div class="grid grid-cols-3 gap-4 mb-4 text-sm">
          <div class="bg-green-50 rounded-lg p-3">
            <p class="text-xs text-gray-500">Nominal Pinjaman</p>
            <p class="font-bold text-green-700">{{ formatRp(cicilanData.ticketing?.nominal_diajukan) }}</p>
          </div>
          <div class="bg-blue-50 rounded-lg p-3">
            <p class="text-xs text-gray-500">Cicilan/Bulan</p>
            <p class="font-bold text-blue-700">{{ formatRp(cicilanData.cicilan_perbulan) }}</p>
          </div>
          <div class="bg-amber-50 rounded-lg p-3">
            <p class="text-xs text-gray-500">Total Bayar</p>
            <p class="font-bold text-amber-700">{{ formatRp(cicilanData.total_bayar) }}</p>
          </div>
        </div>

        <table class="w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-3 py-2 text-left text-xs font-medium text-gray-500">Bulan</th>
              <th class="px-3 py-2 text-right text-xs font-medium text-gray-500">Sisa Pokok</th>
              <th class="px-3 py-2 text-right text-xs font-medium text-gray-500">Bunga</th>
              <th class="px-3 py-2 text-right text-xs font-medium text-gray-500">Pokok</th>
              <th class="px-3 py-2 text-right text-xs font-medium text-gray-500">Cicilan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="j in cicilanData.jadwal" :key="j.bulan">
              <td class="px-3 py-2">{{ j.bulan }}</td>
              <td class="px-3 py-2 text-right">{{ formatRp(j.sisa_pokok) }}</td>
              <td class="px-3 py-2 text-right text-amber-600">{{ formatRp(j.bunga) }}</td>
              <td class="px-3 py-2 text-right">{{ formatRp(j.pokok) }}</td>
              <td class="px-3 py-2 text-right font-medium text-green-700">{{ formatRp(j.cicilan) }}</td>
            </tr>
          </tbody>
        </table>

        <button @click="cicilanData = null" class="mt-4 w-full py-2 border border-gray-300 rounded-lg text-sm">Tutup</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api, { formatRupiah, statusColor } from '@/utils/api'

const loading        = ref(true)
const saving         = ref(false)
const showAjukanModal = ref(false)
const formError      = ref('')
const ticketings     = ref([])
const umkmList       = ref([])
const bantuanList    = ref([])
const preview        = ref(null)
const cicilanData    = ref(null)
const selectedUmkm   = ref(null)
const selectedBantuan= ref(null)

const ajukanForm = ref({ umkm_id: '', bantuan_id: '', nominal_diajukan: '', tenor_bulan: '' })

const formatRp = (v) => formatRupiah(v)

async function fetchData() {
  loading.value = true
  const [tRes, uRes, bRes] = await Promise.all([
    api.get('/customer/ticketings'),
    api.get('/customer/umkm'),
    api.get('/bantuan'),
  ])
  ticketings.value = tRes.data.data
  umkmList.value   = uRes.data.data
  bantuanList.value= bRes.data.data
  loading.value    = false
}

function openAjukan() {
  ajukanForm.value = { umkm_id: '', bantuan_id: '', nominal_diajukan: '', tenor_bulan: '' }
  preview.value    = null
  formError.value  = ''
  selectedUmkm.value = null
  selectedBantuan.value = null
  showAjukanModal.value = true
}

function onUmkmChange() {
  selectedUmkm.value = umkmList.value.find(u => u.id === ajukanForm.value.umkm_id) || null
  hitungPreview()
}

function onBantuanChange() {
  selectedBantuan.value = bantuanList.value.find(b => b.id === ajukanForm.value.bantuan_id) || null
  hitungPreview()
}

let previewTimeout = null
async function hitungPreview() {
  clearTimeout(previewTimeout)
  preview.value = null
  if (!ajukanForm.value.bantuan_id || !ajukanForm.value.nominal_diajukan || !ajukanForm.value.tenor_bulan) return

  previewTimeout = setTimeout(async () => {
    try {
      const { data } = await api.get('/customer/ticketings/preview', { params: ajukanForm.value })
      preview.value = data.data
    } catch {}
  }, 500)
}

async function submitAjukan() {
  saving.value    = true
  formError.value = ''
  try {
    await api.post('/customer/ticketings', ajukanForm.value)
    showAjukanModal.value = false
    await fetchData()
  } catch (err) {
    formError.value = err.response?.data?.message || 'Gagal mengajukan bantuan.'
  } finally {
    saving.value = false
  }
}

async function lihatCicilan(t) {
  const { data } = await api.get(`/customer/ticketings/${t.id}/cicilan`)
  cicilanData.value = data.data
}

onMounted(fetchData)
</script>

<style scoped>
@reference "tailwindcss";
.input-field {
  @apply w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500 outline-none mt-1;
}
</style>

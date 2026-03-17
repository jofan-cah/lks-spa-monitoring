<template>
  <div class="p-6">
    <div class="flex items-center gap-2 mb-4">
      <ClipboardDocumentListIcon class="w-5 h-5 text-gray-500" />
      <h2 class="text-xl font-bold text-gray-800">Manajemen Ticketing</h2>
    </div>

    <!-- Filter Status -->
    <div class="flex gap-2 mb-4 flex-wrap">
      <button v-for="s in statusList" :key="s.value"
        @click="filterStatus = s.value; fetchData()"
        class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors"
        :class="filterStatus === s.value ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600 hover:bg-gray-100'">
        {{ s.label }}
      </button>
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
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Tenor</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Verifikasi</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Status Ticket</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="t in ticketings" :key="t.id">
            <td class="px-4 py-3">
              <p class="font-medium">{{ t.umkm?.customer?.name }}</p>
              <p class="text-xs text-gray-500">{{ t.umkm?.nama_usaha }}</p>
            </td>
            <td class="px-4 py-3 text-gray-600 text-xs">{{ t.bantuan?.nama_bantuan }}</td>
            <td class="px-4 py-3 font-medium text-indigo-700">{{ formatRp(t.nominal_diajukan) }}</td>
            <td class="px-4 py-3 text-gray-600">{{ t.tenor_bulan }} bln</td>
            <td class="px-4 py-3">
              <span class="px-2 py-0.5 rounded-full text-xs font-medium"
                :class="statusColor(t.umkm?.customer?.status_verifikasi)">
                {{ t.umkm?.customer?.status_verifikasi }}
              </span>
            </td>
            <td class="px-4 py-3">
              <span class="px-2 py-0.5 rounded-full text-xs font-medium" :class="statusColor(t.status)">
                {{ t.status }}
              </span>
            </td>
            <td class="px-4 py-3">
              <button @click="lihatDetail(t)" class="flex items-center gap-1 text-indigo-600 hover:underline text-xs">
                <EyeIcon class="w-3.5 h-3.5" /> Detail
              </button>
            </td>
          </tr>
          <tr v-if="!ticketings.length">
            <td colspan="7" class="px-4 py-10 text-center">
              <InboxIcon class="w-8 h-8 text-gray-200 mx-auto mb-2" />
              <p class="text-gray-400 text-sm">Tidak ada data</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- ===== MODAL DETAIL ===== -->
    <div v-if="selected" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl w-full max-w-2xl max-h-[92vh] overflow-y-auto">

        <!-- Header -->
        <div class="flex justify-between items-center px-6 py-4 border-b border-gray-100">
          <div class="flex items-center gap-2">
            <DocumentMagnifyingGlassIcon class="w-5 h-5 text-indigo-500" />
            <h3 class="font-bold text-gray-800">Detail Ticket</h3>
          </div>
          <button @click="selected = null" class="text-gray-400 hover:text-gray-600">
            <XMarkIcon class="w-5 h-5" />
          </button>
        </div>

        <div class="p-6 space-y-5">

          <!-- ① INFO PENGAJUAN -->
          <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3">Info Pengajuan</p>
            <div class="grid grid-cols-2 gap-3 text-sm">
              <div><p class="text-xs text-gray-500">Customer</p><p class="font-medium">{{ selected.umkm?.customer?.name }}</p></div>
              <div><p class="text-xs text-gray-500">UMKM</p><p>{{ selected.umkm?.nama_usaha }} <span class="text-gray-400 text-xs">({{ selected.umkm?.jenis_usaha }})</span></p></div>
              <div><p class="text-xs text-gray-500">Bantuan</p><p>{{ selected.bantuan?.nama_bantuan }}</p></div>
              <div><p class="text-xs text-gray-500">Status Ticket</p>
                <span class="px-2 py-0.5 rounded-full text-xs font-medium" :class="statusColor(selected.status)">{{ selected.status }}</span>
              </div>
              <div><p class="text-xs text-gray-500">Nominal</p><p class="font-bold text-indigo-700">{{ formatRp(selected.nominal_diajukan) }}</p></div>
              <div><p class="text-xs text-gray-500">Tenor</p><p>{{ selected.tenor_bulan }} bulan</p></div>
              <div><p class="text-xs text-gray-500">Cicilan/Bulan</p><p class="font-medium text-green-600">{{ formatRp(selected.cicilan_perbulan) }}</p></div>
              <div><p class="text-xs text-gray-500">Total Bayar</p><p>{{ formatRp(selected.total_bayar) }}</p></div>
            </div>
          </div>

          <!-- ② VERIFIKASI CUSTOMER -->
          <div class="border border-gray-200 rounded-xl p-4">
            <div class="flex items-center justify-between mb-3">
              <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide flex items-center gap-1">
                <IdentificationIcon class="w-4 h-4" /> Verifikasi Customer
              </p>
              <span class="px-2 py-0.5 rounded-full text-xs font-medium" :class="statusColor(selected.umkm?.customer?.status_verifikasi)">
                {{ selected.umkm?.customer?.status_verifikasi }}
              </span>
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm mb-3">
              <div><p class="text-xs text-gray-500">Nama</p><p>{{ selected.umkm?.customer?.name }}</p></div>
              <div><p class="text-xs text-gray-500">NIK</p><p>{{ selected.umkm?.customer?.nik || '-' }}</p></div>
              <div><p class="text-xs text-gray-500">Alamat</p><p>{{ selected.umkm?.customer?.alamat || '-' }}</p></div>
              <div><p class="text-xs text-gray-500">Tgl Lahir</p><p>{{ selected.umkm?.customer?.tgl_lahir || '-' }}</p></div>
            </div>
            <!-- Foto customer -->
            <div class="grid grid-cols-3 gap-2 mb-3">
              <div v-for="f in fotoCustomer" :key="f.key" class="text-center">
                <a v-if="selected.umkm?.customer?.[f.key]" :href="storageUrl(selected.umkm.customer[f.key])" target="_blank">
                  <img :src="storageUrl(selected.umkm.customer[f.key])" class="h-20 w-full object-cover rounded-lg border border-gray-200" />
                </a>
                <div v-else class="h-20 bg-gray-50 rounded-lg border border-dashed border-gray-200 flex items-center justify-center">
                  <PhotoIcon class="w-5 h-5 text-gray-300" />
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ f.label }}</p>
              </div>
            </div>
            <!-- Warning dokumen belum lengkap -->
            <div v-if="selected.umkm?.customer?.status_verifikasi !== 'verified' && missingDocs.length"
              class="mb-2 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 flex items-start gap-2">
              <ExclamationTriangleIcon class="w-4 h-4 text-amber-500 flex-shrink-0 mt-0.5" />
              <div>
                <p class="text-xs font-medium text-amber-700">Dokumen belum lengkap, tidak bisa diverifikasi:</p>
                <ul class="text-xs text-amber-600 list-disc list-inside mt-0.5">
                  <li v-for="d in missingDocs" :key="d">{{ d }}</li>
                </ul>
              </div>
            </div>
            <!-- Tombol verifikasi customer -->
            <div v-if="selected.umkm?.customer?.status_verifikasi !== 'verified'" class="flex gap-2">
              <button @click="verifikasiCustomer('verified')"
                :disabled="!customerDocsDone"
                class="flex-1 py-1.5 rounded-lg text-xs font-medium flex items-center justify-center gap-1 transition-colors"
                :class="customerDocsDone
                  ? 'bg-green-600 text-white hover:bg-green-700'
                  : 'bg-gray-100 text-gray-400 cursor-not-allowed'">
                <CheckCircleIcon class="w-3.5 h-3.5" /> Verifikasi Customer
              </button>
              <button v-if="selected.umkm?.customer?.status_verifikasi !== 'rejected'"
                @click="verifikasiCustomer('rejected')"
                class="flex-1 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg text-xs font-medium hover:bg-red-100 flex items-center justify-center gap-1">
                <XCircleIcon class="w-3.5 h-3.5" /> Tolak
              </button>
            </div>
            <p v-else class="text-xs text-green-600 flex items-center gap-1">
              <CheckCircleIcon class="w-3.5 h-3.5" /> Customer sudah terverifikasi
            </p>
          </div>

          <!-- ③ TRACKING PROGRESS -->
          <div>
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3 flex items-center gap-1">
              <ArrowsRightLeftIcon class="w-4 h-4" /> Tracking Progress
            </p>
            <div class="flex items-center gap-1 flex-wrap">
              <div v-for="(step, i) in trackingSteps" :key="step.status"
                class="flex items-center gap-1">
                <div class="flex flex-col items-center">
                  <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold"
                    :class="getStepClass(step.status)">
                    <CheckIcon v-if="isPast(step.status)" class="w-3.5 h-3.5" />
                    <span v-else>{{ i + 1 }}</span>
                  </div>
                  <span class="text-xs text-gray-400 mt-1 whitespace-nowrap">{{ step.label }}</span>
                </div>
                <div v-if="i < trackingSteps.length - 1"
                  class="w-8 h-0.5 mb-4"
                  :class="isPast(trackingSteps[i + 1].status) || selected.status === trackingSteps[i + 1].status ? 'bg-indigo-400' : 'bg-gray-200'">
                </div>
              </div>
            </div>
          </div>

          <!-- ④ ASSIGN SURVEYOR (jika pending) -->
          <div v-if="selected.status === 'pending'" class="border border-amber-200 bg-amber-50 rounded-xl p-4">
            <p class="text-xs font-semibold text-amber-700 uppercase tracking-wide mb-3 flex items-center gap-1">
              <UserIcon class="w-4 h-4" /> Assign Surveyor
            </p>
            <div v-if="selected.umkm?.customer?.status_verifikasi !== 'verified'"
              class="flex items-center gap-2 text-xs text-amber-700 bg-amber-100 rounded-lg px-3 py-2">
              <ExclamationTriangleIcon class="w-4 h-4 flex-shrink-0" />
              Verifikasi customer terlebih dahulu sebelum assign surveyor.
            </div>
            <div v-else class="flex gap-2">
              <select v-model="assignSurveyorId"
                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">Pilih Surveyor</option>
                <option v-for="s in surveyors" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
              <button @click="doAssign"
                :disabled="!assignSurveyorId"
                class="px-4 py-2 bg-teal-600 text-white rounded-lg text-sm hover:bg-teal-700 disabled:opacity-40 flex items-center gap-1">
                <CheckIcon class="w-4 h-4" /> Assign
              </button>
            </div>
          </div>

          <!-- ⑤ HASIL SURVEY (jika sudah disurvey) -->
          <div v-if="selected.kondisi_usaha" class="border border-gray-200 rounded-xl p-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-3 flex items-center gap-1">
              <MagnifyingGlassIcon class="w-4 h-4" /> Hasil Survey
            </p>
            <div class="grid grid-cols-2 gap-3 text-sm mb-3">
              <div>
                <p class="text-xs text-gray-500">Surveyor</p>
                <p>{{ selected.surveyor?.name }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Tgl Survey</p>
                <p>{{ selected.tgl_survey || '-' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Kondisi Usaha</p>
                <p>{{ selected.kondisi_usaha }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Omzet Aktual</p>
                <p>{{ formatRp(selected.omzet_aktual) }}/bln</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Aset Usaha</p>
                <p>{{ formatRp(selected.aset_usaha) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500">Rekomendasi</p>
                <span class="font-bold text-sm" :class="selected.rekomendasi === 'layak' ? 'text-green-600' : 'text-red-600'">
                  {{ selected.rekomendasi === 'layak' ? '✓ LAYAK' : '✗ TIDAK LAYAK' }}
                </span>
              </div>
            </div>
            <div v-if="selected.catatan_survey" class="bg-gray-50 rounded-lg p-2 text-xs text-gray-600">
              <span class="font-medium">Catatan:</span> {{ selected.catatan_survey }}
            </div>
            <!-- Foto survey -->
            <div class="grid grid-cols-3 gap-2 mt-3">
              <div v-for="f in fotoSurvey" :key="f.key" class="text-center">
                <a v-if="selected[f.key]" :href="storageUrl(selected[f.key])" target="_blank">
                  <img :src="storageUrl(selected[f.key])" class="h-20 w-full object-cover rounded-lg border border-gray-200" />
                </a>
                <div v-else class="h-20 bg-gray-50 rounded-lg border border-dashed border-gray-200 flex items-center justify-center">
                  <CameraIcon class="w-5 h-5 text-gray-300" />
                </div>
                <p class="text-xs text-gray-400 mt-1">{{ f.label }}</p>
              </div>
            </div>
          </div>

          <!-- ⑥ KEPUTUSAN ADMIN (jika reviewed) -->
          <div v-if="selected.status === 'reviewed'" class="border border-indigo-200 bg-indigo-50 rounded-xl p-4">
            <p class="text-xs font-semibold text-indigo-700 uppercase tracking-wide mb-3 flex items-center gap-1">
              <ScaleIcon class="w-4 h-4" /> Keputusan Admin
            </p>
            <textarea v-model="catatanAdmin" rows="2"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm mb-3 bg-white"
              placeholder="Catatan admin (wajib jika reject)"></textarea>
            <div class="flex gap-3">
              <button @click="doAction('approve')"
                class="flex-1 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 flex items-center justify-center gap-2">
                <CheckCircleIcon class="w-4 h-4" /> Approve
              </button>
              <button @click="doAction('reject')"
                class="flex-1 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 flex items-center justify-center gap-2">
                <XCircleIcon class="w-4 h-4" /> Reject
              </button>
            </div>
          </div>

          <!-- ⑦ CATATAN ADMIN (jika sudah approved/rejected) -->
          <div v-if="selected.catatan_admin" class="bg-gray-50 rounded-xl p-4 text-sm">
            <p class="text-xs text-gray-500 mb-1">Catatan Admin</p>
            <p>{{ selected.catatan_admin }}</p>
            <p v-if="selected.tgl_approval" class="text-xs text-gray-400 mt-1">{{ selected.tgl_approval }}</p>
          </div>

        </div>

        <div class="px-6 pb-5">
          <button @click="selected = null"
            class="w-full py-2 border border-gray-300 rounded-lg text-sm flex items-center justify-center gap-2 hover:bg-gray-50">
            <XMarkIcon class="w-4 h-4" /> Tutup
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import {
  ClipboardDocumentListIcon,
  DocumentMagnifyingGlassIcon,
  IdentificationIcon,
  ArrowsRightLeftIcon,
  EyeIcon,
  XMarkIcon,
  XCircleIcon,
  CheckCircleIcon,
  CheckIcon,
  ArrowPathIcon,
  InboxIcon,
  MagnifyingGlassIcon,
  UserIcon,
  ScaleIcon,
  PhotoIcon,
  CameraIcon,
  ExclamationTriangleIcon,
} from '@heroicons/vue/24/outline'
import { ref, computed, onMounted } from 'vue'
import api, { formatRupiah, statusColor, storageUrl } from '@/utils/api'

const loading          = ref(true)
const ticketings       = ref([])
const selected         = ref(null)
const filterStatus     = ref('')
const catatanAdmin     = ref('')
const surveyors        = ref([])
const assignSurveyorId = ref('')

const statusList = [
  { value: '',         label: 'Semua' },
  { value: 'pending',  label: 'Pending' },
  { value: 'survey',   label: 'Survey' },
  { value: 'reviewed', label: 'Reviewed' },
  { value: 'approved', label: 'Approved' },
  { value: 'rejected', label: 'Rejected' },
]

const trackingSteps = [
  { status: 'pending',  label: 'Pengajuan' },
  { status: 'survey',   label: 'Survey' },
  { status: 'reviewed', label: 'Reviewed' },
  { status: 'approved', label: 'Approved' },
]

const statusOrder = ['pending', 'survey', 'reviewed', 'approved', 'disbursed']

const fotoCustomer = [
  { key: 'foto_ktp',    label: 'KTP' },
  { key: 'foto_rumah',  label: 'Rumah' },
  { key: 'foto_selfie', label: 'Selfie' },
]

const fotoSurvey = [
  { key: 'foto_survey_ktp',   label: 'KTP' },
  { key: 'foto_survey_rumah', label: 'Rumah' },
  { key: 'foto_survey_usaha', label: 'Usaha' },
]

const formatRp = (v) => formatRupiah(v)

// Cek kelengkapan dokumen customer sebelum bisa verifikasi
const customerDocsRequired = [
  { key: 'nik',        label: 'NIK' },
  { key: 'tgl_lahir',  label: 'Tanggal Lahir' },
  { key: 'alamat',     label: 'Alamat' },
  { key: 'foto_ktp',   label: 'Foto KTP' },
  { key: 'foto_rumah', label: 'Foto Rumah' },
  { key: 'foto_selfie',label: 'Foto Selfie' },
]

const missingDocs = computed(() => {
  const c = selected.value?.umkm?.customer
  if (!c) return []
  return customerDocsRequired.filter(f => !c[f.key]).map(f => f.label)
})

const customerDocsDone = computed(() => missingDocs.value.length === 0)

function isPast(status) {
  if (!selected.value) return false
  const current = statusOrder.indexOf(selected.value.status)
  const check   = statusOrder.indexOf(status)
  return check < current
}

function getStepClass(status) {
  if (!selected.value) return 'bg-gray-100 text-gray-400'
  if (selected.value.status === status) return 'bg-indigo-600 text-white ring-2 ring-indigo-300'
  if (isPast(status)) return 'bg-green-500 text-white'
  return 'bg-gray-100 text-gray-400'
}

async function fetchData() {
  loading.value = true
  const params = filterStatus.value ? { status: filterStatus.value } : {}
  const { data } = await api.get('/admin/ticketings', { params })
  ticketings.value = data.data
  loading.value    = false
}

async function lihatDetail(t) {
  const [ticketRes, usersRes] = await Promise.all([
    api.get(`/admin/ticketings/${t.id}`),
    api.get('/admin/users'),
  ])
  selected.value         = ticketRes.data.data
  surveyors.value        = usersRes.data.data.filter(u => u.role?.name === 'survey')
  catatanAdmin.value     = ''
  assignSurveyorId.value = ''
}

async function verifikasiCustomer(status) {
  const customerId = selected.value.umkm?.customer?.id
  await api.put(`/admin/customers/${customerId}/verifikasi`, { status_verifikasi: status })
  // Refresh detail
  const { data } = await api.get(`/admin/ticketings/${selected.value.id}`)
  selected.value = data.data
  await fetchData()
}

async function doAction(action) {
  if (action === 'reject' && !catatanAdmin.value) {
    alert('Catatan admin wajib diisi untuk menolak ticket.')
    return
  }
  await api.put(`/admin/ticketings/${selected.value.id}/${action}`, { catatan_admin: catatanAdmin.value })
  const { data } = await api.get(`/admin/ticketings/${selected.value.id}`)
  selected.value = data.data
  await fetchData()
}

async function doAssign() {
  await api.put(`/admin/ticketings/${selected.value.id}/assign-surveyor`, { surveyor_id: assignSurveyorId.value })
  const { data } = await api.get(`/admin/ticketings/${selected.value.id}`)
  selected.value = data.data
  await fetchData()
}

onMounted(fetchData)
</script>

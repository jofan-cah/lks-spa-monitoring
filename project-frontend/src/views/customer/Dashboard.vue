<template>
  <div class="p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-1">Selamat Datang, {{ auth.user?.name }}!</h2>
    <p class="text-gray-500 text-sm mb-6">Program Pembiayaan Modal UMKM</p>

    <!-- Notifikasi rejected -->
    <div v-if="auth.user?.status_verifikasi === 'rejected'"
      class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 flex gap-3">
      <ExclamationTriangleIcon class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" />
      <div>
        <p class="text-red-800 font-medium text-sm">Verifikasi dokumen Anda ditolak</p>
        <p class="text-red-600 text-xs mt-0.5">Silakan perbarui data diri dan foto dokumen (KTP, rumah, selfie) agar dapat diproses kembali.</p>
        <RouterLink to="/customer/profile" class="text-red-700 text-xs font-semibold hover:underline mt-1 block">
          Update Data Diri →
        </RouterLink>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-6">
      <div class="bg-white rounded-xl p-4 shadow-sm flex items-center gap-3">
        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
          <BuildingStorefrontIcon class="w-5 h-5 text-green-600" />
        </div>
        <div>
          <p class="text-xs text-gray-500">UMKM</p>
          <p class="text-2xl font-bold text-gray-800">{{ summary.total_umkm }}</p>
        </div>
      </div>
      <div class="bg-white rounded-xl p-4 shadow-sm flex items-center gap-3">
        <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
          <DocumentTextIcon class="w-5 h-5 text-indigo-600" />
        </div>
        <div>
          <p class="text-xs text-gray-500">Pengajuan</p>
          <p class="text-2xl font-bold text-gray-800">{{ summary.total_ticket }}</p>
        </div>
      </div>
      <div class="bg-white rounded-xl p-4 shadow-sm flex items-center gap-3">
        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
          <CheckBadgeIcon class="w-5 h-5 text-emerald-600" />
        </div>
        <div>
          <p class="text-xs text-gray-500">Disetujui</p>
          <p class="text-2xl font-bold text-emerald-600">{{ summary.approved }}</p>
        </div>
      </div>
    </div>

    <!-- Ticket Terbaru -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
      <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center">
        <div class="flex items-center gap-2">
          <ClipboardDocumentListIcon class="w-4 h-4 text-gray-400" />
          <h3 class="font-semibold text-gray-700 text-sm">Pengajuan Terbaru</h3>
        </div>
        <RouterLink to="/customer/ticketings" class="text-xs text-green-600 hover:underline">Lihat Semua</RouterLink>
      </div>
      <div v-if="loading" class="p-6 flex justify-center">
        <ArrowPathIcon class="w-5 h-5 animate-spin text-gray-300" />
      </div>
      <div v-else-if="!ticketings.length" class="p-6 text-center">
        <DocumentTextIcon class="w-10 h-10 text-gray-200 mx-auto mb-2" />
        <p class="text-gray-400 text-sm">Belum ada pengajuan.</p>
        <RouterLink to="/customer/ticketings" class="block text-green-600 text-sm mt-1 hover:underline">Ajukan sekarang</RouterLink>
      </div>
      <div v-else>
        <div v-for="t in ticketings.slice(0,3)" :key="t.id"
          class="px-4 py-3 border-b border-gray-100 last:border-0 flex justify-between items-center">
          <div>
            <p class="font-medium text-sm">{{ t.umkm?.nama_usaha }}</p>
            <p class="text-xs text-gray-500">{{ t.bantuan?.nama_bantuan }} · {{ formatRp(t.nominal_diajukan) }}</p>
          </div>
          <span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(t.status)">
            {{ t.status }}
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import {
  CheckBadgeIcon,
  BuildingStorefrontIcon,
  DocumentTextIcon,
  ClipboardDocumentListIcon,
  ArrowPathIcon,
  ExclamationTriangleIcon,
} from '@heroicons/vue/24/outline'
import { ref, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import api, { formatRupiah, statusColor } from '@/utils/api'

const auth    = useAuthStore()
const loading = ref(true)
const ticketings = ref([])
const summary = ref({ total_umkm: 0, total_ticket: 0, approved: 0 })

const formatRp = (v) => formatRupiah(v)

onMounted(async () => {
  try {
    const [tRes, uRes, profileRes] = await Promise.all([
      api.get('/customer/ticketings'),
      api.get('/customer/umkm'),
      api.get('/customer/profile'),
    ])
    ticketings.value = tRes.data.data
    summary.value = {
      total_umkm:   uRes.data.data.length,
      total_ticket: tRes.data.data.length,
      approved:     tRes.data.data.filter(t => ['approved','disbursed'].includes(t.status)).length,
    }
    // Sync status_verifikasi terbaru dari server ke auth store
    auth.user = { ...auth.user, status_verifikasi: profileRes.data.data.status_verifikasi }
    localStorage.setItem('user', JSON.stringify(auth.user))
  } finally {
    loading.value = false
  }
})
</script>

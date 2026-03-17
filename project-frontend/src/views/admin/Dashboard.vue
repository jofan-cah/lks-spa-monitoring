<template>
  <div class="p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Dashboard Monitoring</h2>

    <div v-if="loading" class="flex items-center justify-center py-16">
      <ArrowPathIcon class="w-6 h-6 animate-spin text-indigo-400" />
    </div>

    <template v-else>
      <!-- Stats Grid -->
      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4 shadow-sm flex items-center gap-3">
          <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <TicketIcon class="w-5 h-5 text-indigo-600" />
          </div>
          <div>
            <p class="text-xs text-gray-500">Total Ticket</p>
            <p class="text-2xl font-bold text-gray-800">{{ stats.total_ticket }}</p>
          </div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm flex items-center gap-3">
          <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <BanknotesIcon class="w-5 h-5 text-green-600" />
          </div>
          <div>
            <p class="text-xs text-gray-500">Total Cair</p>
            <p class="text-lg font-bold text-green-600">{{ formatRp(stats.total_cair) }}</p>
          </div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm flex items-center gap-3">
          <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <UserGroupIcon class="w-5 h-5 text-blue-600" />
          </div>
          <div>
            <p class="text-xs text-gray-500">Total Customer</p>
            <p class="text-2xl font-bold text-blue-600">{{ stats.total_customer }}</p>
          </div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm flex items-center gap-3">
          <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <BuildingStorefrontIcon class="w-5 h-5 text-purple-600" />
          </div>
          <div>
            <p class="text-xs text-gray-500">Total UMKM</p>
            <p class="text-2xl font-bold text-purple-600">{{ stats.total_umkm }}</p>
          </div>
        </div>
      </div>

      <!-- Status Breakdown -->
      <div class="grid grid-cols-3 md:grid-cols-6 gap-3 mb-6">
        <div v-for="(label, key) in statusLabels" :key="key"
          class="bg-white rounded-xl p-3 shadow-sm text-center">
          <p class="text-xs text-gray-500">{{ label }}</p>
          <p class="text-xl font-bold mt-1" :class="statusTextColor(key)">{{ stats[key] || 0 }}</p>
        </div>
      </div>

      <!-- Ticket Terbaru -->
      <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 flex items-center gap-2">
          <ClipboardDocumentListIcon class="w-4 h-4 text-gray-400" />
          <h3 class="font-semibold text-gray-700">Ticket Terbaru</h3>
        </div>
        <table class="w-full text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Customer</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">UMKM</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Bantuan</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Nominal</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <tr v-for="t in ticketTerbaru" :key="t.id">
              <td class="px-4 py-2">{{ t.umkm?.customer?.name }}</td>
              <td class="px-4 py-2">{{ t.umkm?.nama_usaha }}</td>
              <td class="px-4 py-2">{{ t.bantuan?.nama_bantuan }}</td>
              <td class="px-4 py-2">{{ formatRp(t.nominal_diajukan) }}</td>
              <td class="px-4 py-2">
                <span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(t.status)">
                  {{ t.status }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </template>
  </div>
</template>

<script setup>
import {
  ArrowPathIcon,
  TicketIcon,
  BanknotesIcon,
  UserGroupIcon,
  BuildingStorefrontIcon,
  ClipboardDocumentListIcon,
} from '@heroicons/vue/24/outline'
import { ref, onMounted } from 'vue'
import api, { formatRupiah, statusColor } from '@/utils/api'

const loading       = ref(true)
const stats         = ref({})
const ticketTerbaru = ref([])

const statusLabels = {
  pending:  'Pending',
  survey:   'Survey',
  reviewed: 'Reviewed',
  approved: 'Approved',
  rejected: 'Rejected',
  disbursed:'Disbursed',
}

const statusTextColor = (key) => {
  const map = {
    pending:  'text-yellow-600',
    survey:   'text-blue-600',
    reviewed: 'text-purple-600',
    approved: 'text-green-600',
    rejected: 'text-red-600',
    disbursed:'text-emerald-600',
  }
  return map[key] || 'text-gray-700'
}

const formatRp = (v) => formatRupiah(v)

onMounted(async () => {
  try {
    const { data } = await api.get('/admin/dashboard')
    stats.value         = data.data.stats
    ticketTerbaru.value = data.data.ticket_terbaru
  } finally {
    loading.value = false
  }
})
</script>

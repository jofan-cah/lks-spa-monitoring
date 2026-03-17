<template>
  <div class="p-6">
    <div class="flex items-center gap-2 mb-6">
      <UserGroupIcon class="w-5 h-5 text-gray-500" />
      <h2 class="text-xl font-bold text-gray-800">Data Customers</h2>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
      <div v-if="loading" class="p-8 flex justify-center">
        <ArrowPathIcon class="w-5 h-5 animate-spin text-gray-300" />
      </div>
      <table v-else class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Email / NIK</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No. HP</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">UMKM</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Status</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="c in customers" :key="c.id">
            <td class="px-4 py-3">
              <div class="flex items-center gap-2">
                <UserCircleIcon class="w-7 h-7 text-gray-300" />
                <span class="font-medium">{{ c.name }}</span>
              </div>
            </td>
            <td class="px-4 py-3">
              <p>{{ c.email }}</p>
              <p class="text-xs text-gray-400">{{ c.nik || 'NIK belum diisi' }}</p>
            </td>
            <td class="px-4 py-3 text-gray-600">{{ c.phone || '-' }}</td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-1 text-gray-600">
                <BuildingStorefrontIcon class="w-3.5 h-3.5 text-gray-400" />
                {{ c.umkm?.length || 0 }} UMKM
              </div>
            </td>
            <td class="px-4 py-3">
              <span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(c.status_verifikasi)">
                {{ c.status_verifikasi }}
              </span>
            </td>
            <td class="px-4 py-3">
              <button @click="lihatDetail(c)" class="flex items-center gap-1 text-indigo-600 hover:underline text-xs">
                <EyeIcon class="w-3.5 h-3.5" /> Lihat
              </button>
            </td>
          </tr>
          <tr v-if="!customers.length">
            <td colspan="6" class="px-4 py-10 text-center">
              <InboxIcon class="w-8 h-8 text-gray-200 mx-auto mb-2" />
              <p class="text-gray-400 text-sm">Belum ada customer</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal Detail (view only) -->
    <div v-if="selectedCustomer" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-start mb-5">
          <div class="flex items-center gap-2">
            <UserCircleIcon class="w-5 h-5 text-indigo-500" />
            <h3 class="font-bold text-gray-800 text-lg">Detail Customer</h3>
          </div>
          <button @click="selectedCustomer = null" class="text-gray-400 hover:text-gray-600">
            <XMarkIcon class="w-5 h-5" />
          </button>
        </div>

        <!-- Status -->
        <div class="flex items-center gap-2 mb-4">
          <span class="px-3 py-1 rounded-full text-xs font-medium" :class="statusColor(selectedCustomer.status_verifikasi)">
            {{ selectedCustomer.status_verifikasi }}
          </span>
          <span class="text-xs text-gray-400">Verifikasi dilakukan melalui halaman Ticketing</span>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-5 text-sm">
          <div>
            <p class="text-xs text-gray-500">Nama</p>
            <p class="font-medium mt-0.5">{{ selectedCustomer.name }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Email</p>
            <p class="mt-0.5">{{ selectedCustomer.email }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">No. HP</p>
            <p class="mt-0.5">{{ selectedCustomer.phone || '-' }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">NIK</p>
            <p class="mt-0.5">{{ selectedCustomer.nik || '-' }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-500">Tanggal Lahir</p>
            <p class="mt-0.5">{{ selectedCustomer.tgl_lahir || '-' }}</p>
          </div>
          <div class="col-span-2">
            <p class="text-xs text-gray-500">Alamat</p>
            <p class="mt-0.5">{{ selectedCustomer.alamat || '-' }}</p>
          </div>
        </div>

        <!-- Foto Dokumen -->
        <div class="mb-5">
          <p class="text-sm font-medium text-gray-700 mb-3 flex items-center gap-1">
            <PhotoIcon class="w-4 h-4" /> Foto Dokumen
          </p>
          <div class="grid grid-cols-3 gap-3">
            <div v-for="field in fotoFields" :key="field.key" class="text-center">
              <a v-if="selectedCustomer[field.key]" :href="storageUrl(selectedCustomer[field.key])" target="_blank">
                <img :src="storageUrl(selectedCustomer[field.key])" class="h-24 w-full object-cover rounded-lg border border-gray-200" />
              </a>
              <div v-else class="h-24 bg-gray-100 rounded-lg flex flex-col items-center justify-center gap-1 border border-gray-200 border-dashed">
                <PhotoIcon class="w-6 h-6 text-gray-300" />
                <span class="text-xs text-gray-400">Belum upload</span>
              </div>
              <p class="text-xs text-gray-500 mt-1">{{ field.label }}</p>
            </div>
          </div>
        </div>

        <!-- UMKM -->
        <div v-if="selectedCustomer.umkm?.length" class="mb-5">
          <p class="text-sm font-medium text-gray-700 mb-3 flex items-center gap-1">
            <BuildingStorefrontIcon class="w-4 h-4" /> UMKM Terdaftar
          </p>
          <div v-for="u in selectedCustomer.umkm" :key="u.id"
            class="border border-gray-200 rounded-lg p-3 mb-2">
            <div class="flex justify-between items-start">
              <div>
                <p class="font-medium text-sm">{{ u.nama_usaha }}</p>
                <p class="text-xs text-gray-500">{{ u.jenis_usaha }} · {{ u.sektor_usaha }}</p>
                <p class="text-xs text-green-600 mt-1">Omzet: {{ formatRp(u.omzet_perbulan) }}/bln · Max pinjaman: {{ formatRp(u.omzet_perbulan * 3) }}</p>
              </div>
              <span class="px-2 py-1 rounded-full text-xs font-medium" :class="statusColor(u.status)">{{ u.status }}</span>
            </div>
          </div>
        </div>

        <button @click="selectedCustomer = null"
          class="w-full py-2 border border-gray-300 rounded-lg text-sm flex items-center justify-center gap-2">
          <XMarkIcon class="w-4 h-4" /> Tutup
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import {
  UserGroupIcon,
  UserCircleIcon,
  BuildingStorefrontIcon,
  EyeIcon,
  XMarkIcon,
  ArrowPathIcon,
  PhotoIcon,
  InboxIcon,
} from '@heroicons/vue/24/outline'
import { ref, onMounted } from 'vue'
import api, { formatRupiah, statusColor, storageUrl } from '@/utils/api'

const loading          = ref(true)
const customers        = ref([])
const selectedCustomer = ref(null)
const formatRp         = (v) => formatRupiah(v)

const fotoFields = [
  { key: 'foto_ktp',    label: 'Foto KTP' },
  { key: 'foto_rumah',  label: 'Foto Rumah' },
  { key: 'foto_selfie', label: 'Foto Selfie' },
]

async function fetchData() {
  loading.value = true
  const { data } = await api.get('/admin/customers')
  customers.value = data.data
  loading.value   = false
}

async function lihatDetail(c) {
  const { data } = await api.get(`/admin/customers/${c.id}`)
  selectedCustomer.value = data.data
}

onMounted(fetchData)
</script>

<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center gap-2">
        <UsersIcon class="w-5 h-5 text-gray-500" />
        <h2 class="text-xl font-bold text-gray-800">Kelola Users</h2>
      </div>
      <button @click="openModal()" class="flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm hover:bg-indigo-700">
        <PlusIcon class="w-4 h-4" />
        Tambah User
      </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
      <div v-if="loading" class="p-8 flex justify-center">
        <ArrowPathIcon class="w-5 h-5 animate-spin text-gray-300" />
      </div>
      <table v-else class="w-full text-sm">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Nama</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Email</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">No. HP</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Role</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="u in users" :key="u.id">
            <td class="px-4 py-3">
              <div class="flex items-center gap-2">
                <UserCircleIcon class="w-7 h-7 text-gray-300" />
                <span class="font-medium">{{ u.name }}</span>
              </div>
            </td>
            <td class="px-4 py-3 text-gray-600">{{ u.email }}</td>
            <td class="px-4 py-3 text-gray-600">{{ u.phone || '-' }}</td>
            <td class="px-4 py-3">
              <span class="px-2 py-1 rounded-full text-xs font-medium"
                :class="u.role?.name === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-teal-100 text-teal-700'">
                {{ u.role?.name }}
              </span>
            </td>
            <td class="px-4 py-3">
              <div class="flex items-center gap-3">
                <button @click="openModal(u)" class="flex items-center gap-1 text-indigo-600 hover:underline text-xs">
                  <PencilSquareIcon class="w-3.5 h-3.5" /> Edit
                </button>
                <button @click="hapus(u.id)" class="flex items-center gap-1 text-red-600 hover:underline text-xs">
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
      <div class="bg-white rounded-xl w-full max-w-md p-6">
        <div class="flex items-center gap-2 mb-4">
          <UserPlusIcon class="w-5 h-5 text-indigo-500" />
          <h3 class="font-bold text-gray-800">{{ editing ? 'Edit User' : 'Tambah User' }}</h3>
        </div>

        <form @submit.prevent="simpan" class="space-y-3">
          <div>
            <label class="text-sm text-gray-700">Nama</label>
            <input v-model="form.name" required class="input-field" />
          </div>
          <div>
            <label class="text-sm text-gray-700">Email</label>
            <input v-model="form.email" type="email" required class="input-field" />
          </div>
          <div>
            <label class="text-sm text-gray-700">No. HP</label>
            <input v-model="form.phone" class="input-field" placeholder="Opsional" />
          </div>
          <div>
            <label class="text-sm text-gray-700">Role</label>
            <select v-model="form.role_id" required class="input-field">
              <option value="">Pilih Role</option>
              <option v-for="r in roles" :key="r.id" :value="r.id">{{ r.name }}</option>
            </select>
          </div>
          <div>
            <label class="text-sm text-gray-700">Password {{ editing ? '(kosongkan jika tidak diubah)' : '' }}</label>
            <input v-model="form.password" type="password" :required="!editing" class="input-field"
              :placeholder="editing ? 'Kosongkan jika tidak diubah' : 'Min. 8 karakter'" />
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
  UsersIcon,
  UserCircleIcon,
  UserPlusIcon,
  PlusIcon,
  PencilSquareIcon,
  TrashIcon,
  ArrowPathIcon,
  ExclamationCircleIcon,
  CheckIcon,
  XMarkIcon,
} from '@heroicons/vue/24/outline'
import { ref, onMounted } from 'vue'
import api from '@/utils/api'

const loading   = ref(true)
const saving    = ref(false)
const showModal = ref(false)
const editing   = ref(null)
const formError = ref('')
const users     = ref([])
const roles     = [
  { id: '1', name: 'admin' },
  { id: '2', name: 'survey' },
]

const form = ref({ name: '', email: '', phone: '', role_id: '', password: '' })

async function fetchData() {
  loading.value = true
  const { data } = await api.get('/admin/users')
  users.value   = data.data
  loading.value = false
}

function openModal(item = null) {
  editing.value   = item
  formError.value = ''
  form.value = item
    ? { name: item.name, email: item.email, phone: item.phone || '', role_id: item.role_id, password: '' }
    : { name: '', email: '', phone: '', role_id: '', password: '' }
  showModal.value = true
}

async function simpan() {
  saving.value    = true
  formError.value = ''
  try {
    if (editing.value) {
      await api.put(`/admin/users/${editing.value.id}`, form.value)
    } else {
      await api.post('/admin/users', form.value)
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
  if (!confirm('Yakin hapus user ini?')) return
  try {
    await api.delete(`/admin/users/${id}`)
    await fetchData()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menghapus.')
  }
}

onMounted(fetchData)
</script>

<style scoped>
@reference "tailwindcss";
.input-field {
  @apply w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none mt-1;
}
</style>

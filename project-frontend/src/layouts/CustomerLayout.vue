<template>
  <div class="min-h-screen bg-gray-100 flex">
    <aside class="w-64 bg-green-800 text-white flex flex-col">
      <div class="p-5 border-b border-green-700">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center">
            <BuildingLibraryIcon class="w-5 h-5 text-white" />
          </div>
          <div>
            <h1 class="text-sm font-bold leading-tight">Monitoring UMKM</h1>
            <p class="text-xs text-green-300">Panel Customer</p>
          </div>
        </div>
      </div>

      <nav class="flex-1 p-4 space-y-1">
        <RouterLink
          v-for="item in menu"
          :key="item.to"
          :to="item.to"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm hover:bg-green-700 transition-colors"
          :class="{ 'bg-green-700': $route.path.startsWith(item.to) }"
        >
          <component :is="item.icon" class="w-5 h-5 flex-shrink-0" />
          <span>{{ item.label }}</span>
        </RouterLink>
      </nav>

      <div class="p-4 border-t border-green-700">
        <div class="flex items-center gap-2 mb-2">
          <UserCircleIcon class="w-5 h-5 text-green-300" />
          <p class="text-xs text-green-300 truncate">{{ auth.user?.name }}</p>
        </div>
        <button @click="handleLogout" class="flex items-center gap-1.5 text-xs text-red-300 hover:text-red-100">
          <ArrowRightOnRectangleIcon class="w-4 h-4" />
          Logout
        </button>
      </div>
    </aside>

    <main class="flex-1 overflow-auto">
      <RouterView />
    </main>
  </div>
</template>

<script setup>
import {
  BuildingLibraryIcon,
  HomeIcon,
  UserCircleIcon,
  BuildingStorefrontIcon,
  DocumentTextIcon,
  ArrowRightOnRectangleIcon,
} from '@heroicons/vue/24/outline'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth   = useAuthStore()
const router = useRouter()

const menu = [
  { to: '/customer/dashboard',  icon: HomeIcon,                 label: 'Dashboard' },
  { to: '/customer/profile',    icon: UserCircleIcon,           label: 'Profil Saya' },
  { to: '/customer/umkm',       icon: BuildingStorefrontIcon,   label: 'UMKM Saya' },
  { to: '/customer/ticketings', icon: DocumentTextIcon,         label: 'Pengajuan' },
]

async function handleLogout() {
  await auth.logout()
  router.push('/login')
}
</script>

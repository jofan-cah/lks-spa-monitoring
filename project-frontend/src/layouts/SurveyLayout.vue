<template>
  <div class="min-h-screen bg-gray-100 flex">
    <aside class="w-64 bg-teal-800 text-white flex flex-col">
      <div class="p-5 border-b border-teal-700">
        <div class="flex items-center gap-3">
          <div class="w-8 h-8 bg-teal-600 rounded-lg flex items-center justify-center">
            <BuildingLibraryIcon class="w-5 h-5 text-white" />
          </div>
          <div>
            <h1 class="text-sm font-bold leading-tight">Monitoring UMKM</h1>
            <p class="text-xs text-teal-300">Panel Surveyor</p>
          </div>
        </div>
      </div>

      <nav class="flex-1 p-4 space-y-1">
        <RouterLink
          to="/survey/ticketings"
          class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm hover:bg-teal-700 transition-colors"
          :class="{ 'bg-teal-700': $route.path.startsWith('/survey') }"
        >
          <ClipboardDocumentListIcon class="w-5 h-5 flex-shrink-0" />
          <span>Daftar Ticket</span>
        </RouterLink>
      </nav>

      <div class="p-4 border-t border-teal-700">
        <div class="flex items-center gap-2 mb-2">
          <UserCircleIcon class="w-5 h-5 text-teal-300" />
          <p class="text-xs text-teal-300 truncate">{{ auth.user?.name }}</p>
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
  ClipboardDocumentListIcon,
  UserCircleIcon,
  ArrowRightOnRectangleIcon,
} from '@heroicons/vue/24/outline'
import { useAuthStore } from '@/stores/auth'
import { useRouter } from 'vue-router'

const auth   = useAuthStore()
const router = useRouter()

async function handleLogout() {
  await auth.logout()
  router.push('/login')
}
</script>

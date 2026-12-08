<script setup>
import { useRoute } from 'vue-router'
import AdminSidebar from './components/Admin/AdminSidebar.vue'
import AdminTopbar from './components/Admin/AdminTopbar.vue'

const route = useRoute()
</script>

<template>
  <!-- Admin Layout: Rendered only for routes with meta.requiresAdmin -->
  <div v-if="route.meta.requiresAdmin" class="flex min-h-screen bg-gray-100">
    <!-- Sidebar -->
    <AdminSidebar class="h-screen sticky top-0" />

    <!-- Right Side Content -->
    <div class="flex-1 flex flex-col min-h-screen min-w-0">
      <!-- Topbar -->
      <AdminTopbar />

      <!-- Main Admin Router Content -->
      <main class="flex-1 p-6">
        <router-view />
      </main>
    </div>
  </div>

  <!-- Standalone Layout: Rendered for Guest routes (Login/Register) AND User views -->
  <div v-else class="min-h-screen">
    <router-view />
  </div>
</template>
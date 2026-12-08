<template>
  <aside class="w-64 h-screen sticky top-0 bg-gray-900 text-white flex flex-col shrink-0">
    <!-- Logo -->
    <div class="h-16 flex items-center px-6 border-b border-gray-800 shrink-0">
      <h1 class="text-xl font-bold text-purple-400">AdminPanel</h1>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto" aria-label="Admin navigation">
      <router-link
        v-for="item in navItems"
        :key="item.to"
        :to="item.to"
        class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white transition"
        active-class="bg-purple-600 text-white hover:bg-purple-600"
      >
        <svg
          class="w-5 h-5 shrink-0"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="1.8"
          stroke-linecap="round"
          stroke-linejoin="round"
          aria-hidden="true"
        >
          <path v-for="(d, i) in item.paths" :key="i" :d="d" />
        </svg>
        <span>{{ item.label }}</span>
      </router-link>
    </nav>

    <!-- Logout Action Pinned at Bottom -->
    <div class="p-4 border-t border-gray-800 shrink-0">
      <button
        @click="handleLogout"
        :disabled="loading"
        class="w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-400 hover:bg-red-500/10 hover:text-red-300 transition text-left disabled:opacity-50"
      >
        <svg
          class="w-5 h-5 shrink-0"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="1.8"
          stroke-linecap="round"
          stroke-linejoin="round"
          aria-hidden="true"
        >
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
          <path d="M16 17l5-5-5-5" />
          <path d="M21 12H9" />
        </svg>
        <span class="font-medium">{{ loading ? 'Logging out...' : 'Logout' }}</span>
      </button>
    </div>
  </aside>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const loading = ref(false)

// Each icon is a set of SVG path strings (24x24, stroke style)
const navItems = [
  {
    to: '/admin/dashboard',
    label: 'Dashboard',
    // layout grid
    paths: ['M3 3h7v9H3z', 'M14 3h7v5h-7z', 'M14 12h7v9h-7z', 'M3 16h7v5H3z'],
  },
  {
    to: '/admin/add-product',
    label: 'Products',
    // package / box
    paths: ['M21 8l-9-5-9 5v8l9 5 9-5z', 'M3 8l9 5 9-5', 'M12 13v8'],
  },
  {
    to: '/admin/user-management',
    label: 'User Management',
    // users
    paths: [
      'M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2',
      'M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
      'M21 21v-2a4 4 0 0 0-3-3.87',
      'M16 3.13a4 4 0 0 1 0 7.75',
    ],
  },
  //
  {
    to: '/admin/cart-management',
    label: 'Add-Cart Management',
    paths: ['M5 8h14l1 13H4L5 8z', 'M9 8V6a3 3 0 0 1 6 0v2'],
  },
  //
  {
    to: '/admin/checkout-management',
    label: 'Checkout Management',
    // shopping cart
    paths: [
      'M9 20a1 1 0 1 0 0 2 1 1 0 0 0 0-2z',
      'M20 20a1 1 0 1 0 0 2 1 1 0 0 0 0-2z',
      'M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6',
    ],
  },
  {
    to: '/admin/profile',
    label: 'Profile',
    // single user
    paths: ['M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2', 'M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z'],
  },
]

const handleLogout = async () => {
  loading.value = true
  const token = localStorage.getItem('auth_token')

  if (token) {
    try {
      await fetch('http://127.0.0.1:8000/api/logout', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          Authorization: `Bearer ${token}`,
        },
      })
    } catch (err) {
      console.warn('Backend logout response skipped:', err)
    }
  }

  localStorage.removeItem('auth_token')
  localStorage.removeItem('user')
  loading.value = false
  router.push('/login')
}
</script>

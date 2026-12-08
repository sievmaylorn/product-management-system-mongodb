<template>
  <header
    class="sticky top-0 z-30 bg-white h-16 border-b border-gray-200 flex items-center justify-between px-4 sm:px-6"
  >
    <!-- Page title (follows the current route) -->
    <h1 class="text-lg sm:text-xl font-semibold text-gray-900 truncate">
      {{ pageTitle }}
    </h1>

    <!-- Right side: notifications & profile -->
    <div class="flex items-center gap-2 sm:gap-4">
      <!-- Notifications -->
      <button
        type="button"
        class="relative p-2 text-gray-600 hover:text-gray-900 rounded-full hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-500"
        aria-label="Notifications"
        title="Notifications"
      >
        <svg
          class="h-6 w-6"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
          aria-hidden="true"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"
          />
        </svg>
        <span
          v-if="hasNotifications"
          class="absolute top-1.5 right-1.5 h-2 w-2 bg-red-500 rounded-full ring-2 ring-white"
        ></span>
      </button>

      <!-- Profile dropdown -->
      <div class="relative" ref="menuRoot">
        <button
          type="button"
          @click="isMenuOpen = !isMenuOpen"
          class="flex items-center gap-3 p-1.5 rounded-lg hover:bg-gray-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-500"
          aria-haspopup="menu"
          :aria-expanded="isMenuOpen"
        >
          <div
            class="h-9 w-9 rounded-full bg-purple-600 text-white flex items-center justify-center font-semibold text-sm"
          >
            {{ userInitial }}
          </div>

          <span class="text-sm font-medium text-gray-700 hidden sm:block max-w-[10rem] truncate">
            {{ adminName }}
          </span>

          <svg
            class="h-4 w-4 text-gray-500 transition-transform"
            :class="{ 'rotate-180': isMenuOpen }"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            aria-hidden="true"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 9l-7 7-7-7"
            />
          </svg>
        </button>

        <div
          v-if="isMenuOpen"
          role="menu"
          class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg py-1 border border-gray-200 z-50"
        >
          <div class="px-4 py-3 border-b border-gray-100">
            <p class="text-xs text-gray-500">Signed in as</p>
            <p class="text-sm font-semibold text-gray-900 truncate">{{ adminName }}</p>
            <p v-if="adminEmail" class="text-xs text-gray-500 truncate">{{ adminEmail }}</p>
          </div>

          <router-link
            to="/admin/profile"
            role="menuitem"
            @click="isMenuOpen = false"
            class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"
          >
            Profile settings
          </router-link>

          <button
            type="button"
            role="menuitem"
            @click="handleLogout"
            :disabled="loggingOut"
            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 border-t border-gray-100 disabled:opacity-50"
          >
            {{ loggingOut ? 'Logging out...' : 'Logout' }}
          </button>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const route = useRoute()

const adminName = ref('Admin')
const adminEmail = ref('')
const isMenuOpen = ref(false)
const loggingOut = ref(false)
const hasNotifications = ref(false) // wire this to real data when you have notifications
const menuRoot = ref(null)

// Titles by route path; falls back to route.meta.title, then a generic title.
const titles = {
  '/admin/dashboard': 'Hello, Admin! 👋🏻',
  '/admin/add-product': 'Products',
  '/admin/user-management': 'User Management',
  '/admin/checkout-management': 'Checkout Management',
  '/admin/profile': 'Profile',
}

const pageTitle = computed(() => route.meta?.title || titles[route.path] || 'Admin Panel')

const userInitial = computed(() =>
  adminName.value ? adminName.value.charAt(0).toUpperCase() : 'A',
)

// Close the menu when clicking outside it
const onDocumentClick = (e) => {
  if (isMenuOpen.value && menuRoot.value && !menuRoot.value.contains(e.target)) {
    isMenuOpen.value = false
  }
}

// Close the menu with Escape
const onKeydown = (e) => {
  if (e.key === 'Escape') isMenuOpen.value = false
}

onMounted(() => {
  const storedUser = localStorage.getItem('user')
  if (storedUser) {
    try {
      const user = JSON.parse(storedUser)
      adminName.value = user.name || 'Admin'
      adminEmail.value = user.email || ''
    } catch (e) {
      console.error('Error parsing stored user data:', e)
    }
  }
  document.addEventListener('click', onDocumentClick)
  document.addEventListener('keydown', onKeydown)
})

onBeforeUnmount(() => {
  document.removeEventListener('click', onDocumentClick)
  document.removeEventListener('keydown', onKeydown)
})

// Logout (uses the same 'auth_token' key as the rest of the app)
const handleLogout = async () => {
  loggingOut.value = true
  try {
    const token = localStorage.getItem('auth_token')
    if (token) {
      await axios.post(
        'http://127.0.0.1:8000/api/logout',
        {},
        {
          headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' },
        },
      )
    }
  } catch (error) {
    console.error('Logout failed on backend:', error)
  } finally {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user')
    loggingOut.value = false
    isMenuOpen.value = false
    router.push('/login')
  }
}
</script>

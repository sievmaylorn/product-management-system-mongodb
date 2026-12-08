<template>
  <div class="min-h-screen bg-slate-50 text-slate-900">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:py-12">

      <!-- Header -->
      <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <h1 class="text-2xl font-semibold tracking-tight">Users</h1>
          <p class="mt-1 text-sm text-slate-500">
            Manage accounts, roles, and access.
            <span v-if="!loading && !loadError" class="text-slate-400">
              {{ users.length }} {{ users.length === 1 ? 'user' : 'users' }} in total.
            </span>
          </p>
        </div>

        <button
          type="button"
          @click="openModal('create')"
          class="inline-flex items-center justify-center gap-2 rounded-lg bg-purple-400 px-4 py-2.5 text-sm font-medium text-slate-900 shadow-sm transition hover:bg-purple-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400 focus-visible:ring-offset-2"
        >
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
          </svg>
          Add user
        </button>
      </header>

      <!-- Toolbar -->
      <div class="mt-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div class="relative w-full md:max-w-xs">
          <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
          </svg>
          <input
            v-model="search"
            type="search"
            placeholder="Search by name or email"
            aria-label="Search users"
            class="w-full rounded-lg border border-slate-300 bg-white py-2 pl-9 pr-3 text-sm placeholder-slate-400 focus:border-purple-400 focus:outline-none focus:ring-2 focus:ring-purple-400/30"
          />
        </div>

        <div class="inline-flex w-full overflow-x-auto rounded-lg border border-slate-200 bg-white p-1 md:w-auto" role="group" aria-label="Filter by role">
          <button
            v-for="f in roleFilters"
            :key="f.value"
            type="button"
            @click="roleFilter = f.value"
            :aria-pressed="roleFilter === f.value"
            :class="[
              'flex-1 whitespace-nowrap rounded-md px-3 py-1.5 text-sm font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400 md:flex-none',
              roleFilter === f.value ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'
            ]"
          >
            {{ f.label }}
            <span :class="roleFilter === f.value ? 'text-slate-300' : 'text-slate-400'" class="ml-1 text-xs">
              {{ roleCounts[f.value] }}
            </span>
          </button>
        </div>
      </div>

      <!-- List -->
      <section class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-live="polite">

        <!-- Loading skeleton -->
        <ul v-if="loading" class="divide-y divide-slate-100" aria-busy="true">
          <li v-for="n in 5" :key="n" class="flex items-center gap-4 px-5 py-4">
            <div class="h-10 w-10 shrink-0 animate-pulse rounded-full bg-slate-200"></div>
            <div class="flex-1 space-y-2">
              <div class="h-3.5 w-40 animate-pulse rounded bg-slate-200"></div>
              <div class="h-3 w-56 animate-pulse rounded bg-slate-100"></div>
            </div>
            <div class="hidden h-5 w-16 animate-pulse rounded-full bg-slate-100 sm:block"></div>
          </li>
        </ul>

        <!-- Error state -->
        <div v-else-if="loadError" class="px-6 py-14 text-center">
          <p class="font-medium text-slate-900">Couldn't load users</p>
          <p class="mt-1 text-sm text-slate-500">{{ loadError }}</p>
          <button
            type="button"
            @click="fetchUsers"
            class="mt-4 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400"
          >
            Try again
          </button>
        </div>

        <!-- Empty: no users at all -->
        <div v-else-if="users.length === 0" class="px-6 py-14 text-center">
          <p class="font-medium text-slate-900">No users yet</p>
          <p class="mt-1 text-sm text-slate-500">Add the first account to get started.</p>
          <button
            type="button"
            @click="openModal('create')"
            class="mt-4 rounded-lg bg-purple-400 px-4 py-2 text-sm font-medium text-slate-900 transition hover:bg-purple-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400 focus-visible:ring-offset-2"
          >
            Add user
          </button>
        </div>

        <!-- Empty: no search matches -->
        <div v-else-if="filteredUsers.length === 0" class="px-6 py-14 text-center">
          <p class="font-medium text-slate-900">No matching users</p>
          <p class="mt-1 text-sm text-slate-500">Try a different name, email, or role.</p>
          <button
            type="button"
            @click="resetFilters"
            class="mt-4 rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400"
          >
            Clear filters
          </button>
        </div>

        <!-- Users -->
        <template v-else>
          <div class="hidden border-b border-slate-200 bg-slate-50 px-5 py-2.5 text-xs font-medium text-slate-500 md:grid md:grid-cols-[minmax(0,1fr)_7rem_6rem_9rem] md:gap-4">
            <span>User</span>
            <span>Role</span>
            <span>ID</span>
            <span class="text-right">Actions</span>
          </div>

          <ul class="divide-y divide-slate-100">
            <li
              v-for="user in filteredUsers"
              :key="userId(user)"
              class="flex flex-wrap items-center gap-x-4 gap-y-3 px-5 py-4 transition hover:bg-slate-50/70 md:grid md:grid-cols-[minmax(0,1fr)_7rem_6rem_9rem]"
            >
              <!-- Identity -->
              <div class="flex min-w-0 flex-1 items-center gap-3 md:flex-none">
                <div
                  :class="avatarClass(user.name)"
                  class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-semibold"
                  aria-hidden="true"
                >
                  {{ initials(user.name) }}
                </div>
                <div class="min-w-0">
                  <p class="truncate text-sm font-medium text-slate-900">{{ user.name }}</p>
                  <p class="truncate text-sm text-slate-500">{{ user.email }}</p>
                </div>
              </div>

              <!-- Role -->
              <div>
                <span :class="getRoleBadgeClass(user.role)" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium capitalize">
                  <span :class="getRoleDotClass(user.role)" class="h-1.5 w-1.5 rounded-full"></span>
                  {{ user.role || 'user' }}
                </span>
              </div>

              <!-- ID (click to copy) -->
              <div class="hidden md:block">
                <button
                  type="button"
                  @click="copyId(userId(user))"
                  :title="`Copy ID ${userId(user)}`"
                  class="rounded font-mono text-xs text-slate-400 transition hover:text-slate-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400"
                >
                  …{{ String(userId(user)).slice(-6) }}
                </button>
              </div>

              <!-- Actions -->
              <div class="ml-auto flex items-center justify-end gap-2">
                <button
                  type="button"
                  @click="openModal('edit', user)"
                  :aria-label="`Edit ${user.name}`"
                  class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400"
                >
                  Edit
                </button>
                <button
                  type="button"
                  @click="deleteTarget = user"
                  :aria-label="`Delete ${user.name}`"
                  class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 transition hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500"
                >
                  Delete
                </button>
              </div>
            </li>
          </ul>
        </template>
      </section>

      <p v-if="!loading && filteredUsers.length && filteredUsers.length !== users.length" class="mt-3 text-xs text-slate-400">
        Showing {{ filteredUsers.length }} of {{ users.length }} users.
      </p>
    </div>

    <!-- Toast -->
    <div class="pointer-events-none fixed inset-x-0 top-4 z-[60] flex justify-center px-4 sm:justify-end sm:pr-6">
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="-translate-y-2 opacity-0"
        leave-active-class="transition duration-150 ease-in"
        leave-to-class="opacity-0"
      >
        <div
          v-if="notification.message"
          role="status"
          :class="[
            'pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-lg border px-4 py-3 text-sm shadow-lg',
            notification.type === 'success'
              ? 'border-emerald-200 bg-emerald-50 text-emerald-800'
              : 'border-red-200 bg-red-50 text-red-800'
          ]"
        >
          <span class="flex-1">{{ notification.message }}</span>
          <button type="button" @click="dismissNotification" aria-label="Dismiss" class="-mr-1 rounded px-1 text-lg leading-none opacity-60 hover:opacity-100">&times;</button>
        </div>
      </Transition>
    </div>

    <!-- Add / Edit modal -->
    <div
      v-if="isModalOpen"
      class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 p-0 sm:items-center sm:p-4"
      @mousedown.self="closeModal"
    >
      <div
        role="dialog"
        aria-modal="true"
        aria-labelledby="user-modal-title"
        class="w-full max-w-md rounded-t-2xl bg-white p-6 shadow-xl sm:rounded-2xl"
      >
        <h2 id="user-modal-title" class="text-lg font-semibold">
          {{ isEditing ? 'Edit user' : 'Add user' }}
        </h2>
        <p class="mt-1 text-sm text-slate-500">
          {{ isEditing ? 'Update this account’s details or role.' : 'Create an account and choose what they can access.' }}
        </p>

        <form @submit.prevent="handleSubmit" class="mt-5 space-y-4">
          <div>
            <label for="user-name" class="mb-1 block text-sm font-medium text-slate-700">Full name</label>
            <input
              id="user-name"
              ref="nameInput"
              v-model.trim="form.name"
              type="text"
              required
              autocomplete="name"
              placeholder="Jane Doe"
              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm placeholder-slate-400 focus:border-purple-400 focus:outline-none focus:ring-2 focus:ring-purple-400/30"
            />
          </div>

          <div>
            <label for="user-email" class="mb-1 block text-sm font-medium text-slate-700">Email address</label>
            <input
              id="user-email"
              v-model.trim="form.email"
              type="email"
              required
              autocomplete="email"
              placeholder="jane@example.com"
              class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm placeholder-slate-400 focus:border-purple-400 focus:outline-none focus:ring-2 focus:ring-purple-400/30"
            />
          </div>

          <fieldset>
            <legend class="mb-1 block text-sm font-medium text-slate-700">Role</legend>
            <div class="grid grid-cols-3 gap-2">
              <label
                v-for="r in roleOptions"
                :key="r.value"
                :class="[
                  'cursor-pointer rounded-lg border px-3 py-2 text-center text-sm transition focus-within:ring-2 focus-within:ring-purple-400/40',
                  form.role === r.value
                    ? 'border-purple-400 bg-purple-50 font-medium text-purple-800'
                    : 'border-slate-300 text-slate-600 hover:bg-slate-50'
                ]"
              >
                <input v-model="form.role" type="radio" name="role" :value="r.value" class="sr-only" />
                {{ r.label }}
              </label>
            </div>
            <p class="mt-1.5 text-xs text-slate-500">{{ roleHint }}</p>
          </fieldset>

          <div>
            <label for="user-password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
            <div class="relative">
              <input
                id="user-password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="new-password"
                :required="!isEditing"
                minlength="6"
                placeholder="At least 6 characters"
                class="w-full rounded-lg border border-slate-300 py-2 pl-3 pr-16 text-sm placeholder-slate-400 focus:border-purple-400 focus:outline-none focus:ring-2 focus:ring-purple-400/30"
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                class="absolute right-2 top-1/2 -translate-y-1/2 rounded px-2 py-1 text-xs font-medium text-slate-500 hover:text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400"
              >
                {{ showPassword ? 'Hide' : 'Show' }}
              </button>
            </div>
            <p v-if="isEditing" class="mt-1.5 text-xs text-slate-500">Leave blank to keep the current password.</p>
          </div>

          <div class="flex justify-end gap-2 pt-2">
            <button
              type="button"
              @click="closeModal"
              class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="submitting"
              class="rounded-lg bg-purple-400 px-4 py-2 text-sm font-medium text-slate-900 transition hover:bg-purple-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
            >
              {{ submitting ? 'Saving…' : (isEditing ? 'Save changes' : 'Create user') }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete confirmation -->
    <div
      v-if="deleteTarget"
      class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 p-0 sm:items-center sm:p-4"
      @mousedown.self="deleteTarget = null"
    >
      <div
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="delete-title"
        aria-describedby="delete-desc"
        class="w-full max-w-sm rounded-t-2xl bg-white p-6 shadow-xl sm:rounded-2xl"
      >
        <h2 id="delete-title" class="text-lg font-semibold">Delete {{ deleteTarget.name }}?</h2>
        <p id="delete-desc" class="mt-2 text-sm text-slate-600">
          This permanently removes the account for {{ deleteTarget.email }}. You can't undo this.
        </p>
        <div class="mt-6 flex justify-end gap-2">
          <button
            type="button"
            @click="deleteTarget = null"
            class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400"
          >
            Keep user
          </button>
          <button
            type="button"
            @click="confirmDelete"
            :disabled="deleting"
            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 disabled:opacity-60"
          >
            {{ deleting ? 'Deleting…' : 'Delete user' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, nextTick, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const API_URL = 'http://127.0.0.1:8000/api'

// Bearer token saved by the Login component ('auth_token')
const getAuthHeaders = () => {
  const token = localStorage.getItem('auth_token')
  return {
    headers: {
      Authorization: `Bearer ${token}`,
      Accept: 'application/json'
    }
  }
}

// ---------- State ----------
const users = ref([])
const loading = ref(false)
const loadError = ref('')
const submitting = ref(false)
const deleting = ref(false)
const isModalOpen = ref(false)
const isEditing = ref(false)
const activeUserId = ref(null)
const deleteTarget = ref(null)
const showPassword = ref(false)
const nameInput = ref(null)

const search = ref('')
const roleFilter = ref('all')

const form = ref({ name: '', email: '', role: 'user', password: '' })
const notification = ref({ message: '', type: 'success' })

const roleOptions = [
  { value: 'user', label: 'User' },
  { value: 'manager', label: 'Manager' },
  { value: 'admin', label: 'Admin' }
]

const roleFilters = [{ value: 'all', label: 'All' }, ...roleOptions]

const roleHints = {
  user: 'Standard access to their own account.',
  manager: 'Can oversee team activity and content.',
  admin: 'Full access, including managing other users.'
}
const roleHint = computed(() => roleHints[form.value.role])

// ---------- Helpers ----------
const userId = (user) => user.id || user._id

const initials = (name = '') =>
  name
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() || '')
    .join('') || '?'

const avatarTones = [
  'bg-purple-100 text-purple-800',
  'bg-amber-100 text-amber-800',
  'bg-sky-100 text-sky-800',
  'bg-rose-100 text-rose-800',
  'bg-indigo-100 text-indigo-800',
  'bg-lime-100 text-lime-800'
]
const avatarClass = (name = '') => {
  let hash = 0
  for (const ch of name) hash = (hash * 31 + ch.charCodeAt(0)) >>> 0
  return avatarTones[hash % avatarTones.length]
}

const getRoleBadgeClass = (role) => {
  switch (role) {
    case 'admin': return 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-200'
    case 'manager': return 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200'
    default: return 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-200'
  }
}
const getRoleDotClass = (role) => {
  switch (role) {
    case 'admin': return 'bg-red-500'
    case 'manager': return 'bg-sky-500'
    default: return 'bg-slate-400'
  }
}

// ---------- Derived ----------
const roleCounts = computed(() => {
  const counts = { all: users.value.length, user: 0, manager: 0, admin: 0 }
  users.value.forEach((u) => {
    const r = u.role || 'user'
    if (counts[r] !== undefined) counts[r]++
  })
  return counts
})

const filteredUsers = computed(() => {
  const q = search.value.trim().toLowerCase()
  return users.value.filter((u) => {
    const role = u.role || 'user'
    const matchesRole = roleFilter.value === 'all' || role === roleFilter.value
    const matchesSearch =
      !q || (u.name || '').toLowerCase().includes(q) || (u.email || '').toLowerCase().includes(q)
    return matchesRole && matchesSearch
  })
})

const resetFilters = () => {
  search.value = ''
  roleFilter.value = 'all'
}

// ---------- Notifications ----------
let toastTimer = null
const showNotification = (message, type = 'success') => {
  clearTimeout(toastTimer)
  notification.value = { message, type }
  toastTimer = setTimeout(dismissNotification, 4000)
}
const dismissNotification = () => {
  clearTimeout(toastTimer)
  notification.value = { ...notification.value, message: '' }
}

const copyId = async (id) => {
  try {
    await navigator.clipboard.writeText(String(id))
    showNotification('User ID copied')
  } catch {
    showNotification('Couldn’t copy the ID', 'error')
  }
}

// ---------- Data ----------
const redirectToLogin = () => {
  localStorage.removeItem('auth_token')
  localStorage.removeItem('user')
  router.push({ name: 'Login' })
}

const fetchUsers = async () => {
  if (!localStorage.getItem('auth_token')) {
    router.push({ name: 'Login' })
    return
  }

  loading.value = true
  loadError.value = ''
  try {
    const response = await axios.get(`${API_URL}/users`, getAuthHeaders())
    users.value = response.data.data
  } catch (error) {
    if (error.response?.status === 401) {
      redirectToLogin()
    } else {
      loadError.value = error.response?.data?.message || 'Check your connection and try again.'
    }
  } finally {
    loading.value = false
  }
}

// ---------- Modal ----------
const openModal = (mode, user = null) => {
  showPassword.value = false
  if (mode === 'edit' && user) {
    isEditing.value = true
    activeUserId.value = userId(user)
    form.value = { name: user.name, email: user.email, role: user.role || 'user', password: '' }
  } else {
    isEditing.value = false
    activeUserId.value = null
    form.value = { name: '', email: '', role: 'user', password: '' }
  }
  isModalOpen.value = true
  nextTick(() => nameInput.value?.focus())
}

const closeModal = () => {
  isModalOpen.value = false
}

const handleSubmit = async () => {
  submitting.value = true
  try {
    if (isEditing.value) {
      const payload = { ...form.value }
      if (!payload.password) delete payload.password // keep current password
      const response = await axios.put(`${API_URL}/users/${activeUserId.value}`, payload, getAuthHeaders())
      showNotification(response.data.message || 'Changes saved')
    } else {
      const response = await axios.post(`${API_URL}/users`, form.value, getAuthHeaders())
      showNotification(response.data.message || 'User created')
    }
    closeModal()
    fetchUsers()
  } catch (error) {
    if (error.response?.status === 401) return redirectToLogin()
    showNotification(error.response?.data?.message || 'Couldn’t save this user. Try again.', 'error')
  } finally {
    submitting.value = false
  }
}

const confirmDelete = async () => {
  if (!deleteTarget.value) return
  deleting.value = true
  try {
    const response = await axios.delete(`${API_URL}/users/${userId(deleteTarget.value)}`, getAuthHeaders())
    showNotification(response.data.message || 'User deleted')
    deleteTarget.value = null
    fetchUsers()
  } catch (error) {
    if (error.response?.status === 401) return redirectToLogin()
    showNotification(error.response?.data?.message || 'Couldn’t delete this user. Try again.', 'error')
  } finally {
    deleting.value = false
  }
}

// ---------- Keyboard ----------
const onKeydown = (e) => {
  if (e.key !== 'Escape') return
  if (deleteTarget.value) deleteTarget.value = null
  else if (isModalOpen.value) closeModal()
}

onMounted(() => {
  window.addEventListener('keydown', onKeydown)
  fetchUsers()
})

onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKeydown)
  clearTimeout(toastTimer)
})
</script>
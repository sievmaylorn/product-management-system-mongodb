<template>
  <div class="min-h-screen bg-slate-50 text-slate-800 font-sans p-6 md:p-10">
    <div class="max-w-5xl mx-auto space-y-6">
      <!-- Back Button & Header -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
          <button
            type="button"
            @click="goBack"
            class="p-2.5 bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 rounded-lg transition-colors shadow-xs cursor-pointer flex items-center justify-center"
            title="Go Back"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 19l-7-7m0 0l7-7m-7 7h18"
              />
            </svg>
          </button>

          <div>
            <h1 class="text-2xl font-bold text-slate-900">User Profile</h1>
            <p class="text-xs text-slate-500 mt-0.5">
              <span>Home</span> <span class="mx-1">/</span>
              <span class="text-slate-700 font-medium">User Profile</span>
            </p>
          </div>
        </div>

        <button
          type="button"
          @click="toggleEdit"
          :disabled="isLoading"
          class="px-4 py-2 border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 rounded-lg text-sm font-semibold transition-colors shadow-xs self-start sm:self-auto cursor-pointer disabled:opacity-50"
        >
          {{ isEditing ? 'Cancel Edit' : 'Edit Profile' }}
        </button>
      </div>

      <!-- Loading State -->
      <div
        v-if="isLoading"
        class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500 space-y-3"
      >
        <div
          class="w-8 h-8 border-4 border-slate-200 border-t-indigo-500 rounded-full animate-spin mx-auto"
        ></div>
        <p class="text-sm font-medium text-slate-600">Fetching profile data...</p>
      </div>

      <!-- Profile Form Card -->
      <div v-else class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <!-- Flash Alert Messages -->
        <div
          v-if="successMessage"
          class="p-4 bg-emerald-50 border-b border-emerald-200 text-emerald-800 text-sm font-medium flex justify-between items-center"
        >
          <span>{{ successMessage }}</span>
          <button
            @click="successMessage = ''"
            class="text-emerald-600 hover:text-emerald-800 text-xs font-bold cursor-pointer"
          >
            Dismiss
          </button>
        </div>
        <div
          v-if="errorMessage"
          class="p-4 bg-rose-50 border-b border-rose-200 text-rose-800 text-sm font-medium flex justify-between items-center"
        >
          <span>{{ errorMessage }}</span>
          <button
            @click="errorMessage = ''"
            class="text-rose-600 hover:text-rose-800 text-xs font-bold cursor-pointer"
          >
            Dismiss
          </button>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-900">Profile Information</h2>
            <span v-if="mongoId" class="text-xs font-mono text-slate-400">ID: {{ mongoId }}</span>
          </div>

          <form @submit.prevent="handleSave" class="space-y-6">
            <!-- Full Name Input -->
            <div class="space-y-1.5">
              <label class="block text-xs font-bold text-slate-700">Full Name</label>
              <input
                v-model="form.name"
                type="text"
                autocomplete="name"
                :disabled="!isEditing"
                class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-50 disabled:text-slate-500 transition-colors"
                :class="errors.name ? 'border-rose-400 focus:ring-rose-500' : 'border-slate-300'"
                required
              />
              <span v-if="errors.name" class="text-xs text-rose-600 block mt-1">{{
                errors.name[0]
              }}</span>
            </div>

            <!-- Email & Disabled Role Badge -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">Email Address</label>
                <input
                  v-model="form.email"
                  type="email"
                  autocomplete="email"
                  :disabled="!isEditing"
                  class="w-full px-3.5 py-2.5 bg-white border rounded-lg text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-50 disabled:text-slate-500 transition-colors"
                  :class="errors.email ? 'border-rose-400 focus:ring-rose-500' : 'border-slate-300'"
                  required
                />
                <span v-if="errors.email" class="text-xs text-rose-600 block mt-1">{{
                  errors.email[0]
                }}</span>
              </div>

              <!-- Read-only Role Display -->
              <div class="space-y-1.5">
                <label class="block text-xs font-bold text-slate-700">User Role</label>
                <div
                  class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-lg text-slate-600 text-sm font-semibold capitalize flex items-center justify-between cursor-not-allowed"
                >
                  <span>{{ form.role }}</span>
                  <span
                    class="text-[10px] bg-slate-200 text-slate-600 px-2 py-0.5 rounded font-normal uppercase tracking-wider"
                    >Locked</span
                  >
                </div>
                <p class="text-[11px] text-slate-400">
                  Roles can only be modified by an Administrator.
                </p>
              </div>
            </div>

            <!-- New Password Input -->
            <div class="space-y-1.5">
              <label class="block text-xs font-bold text-slate-700"
                >New Password
                <span class="text-slate-400 font-normal">(Leave blank to keep current)</span></label
              >
              <div class="relative">
                <input
                  v-model="form.password"
                  :type="showPassword ? 'text' : 'password'"
                  autocomplete="new-password"
                  :disabled="!isEditing"
                  placeholder="Min 8 characters"
                  class="w-full px-3.5 py-2.5 pr-20 bg-white border rounded-lg text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:bg-slate-50 disabled:text-slate-500 transition-colors"
                  :class="
                    errors.password ? 'border-rose-400 focus:ring-rose-500' : 'border-slate-300'
                  "
                />
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  :disabled="!isEditing"
                  class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 text-xs font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded transition-colors disabled:opacity-50 cursor-pointer"
                >
                  {{ showPassword ? 'Hide' : 'Show' }}
                </button>
              </div>
              <span v-if="errors.password" class="text-xs text-rose-600 block mt-1">{{
                errors.password[0]
              }}</span>
            </div>
          </form>
        </div>

        <!-- Footer Actions Bar -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
          <button
            type="button"
            @click="cancelEdit"
            :disabled="!isEditing"
            class="px-4 py-2 border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 rounded-lg text-sm font-semibold transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Cancel
          </button>
          <button
            type="button"
            @click="handleSave"
            :disabled="isSaving || !isEditing"
            class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-400 text-white rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 cursor-pointer disabled:cursor-not-allowed"
          >
            <span
              v-if="isSaving"
              class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"
            ></span>
            <span>{{ isSaving ? 'Saving...' : 'Save Changes' }}</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'

const props = defineProps({
  userId: {
    type: String,
    required: false,
    default: null,
  },
})

const route = useRoute()
const router = useRouter()

const activeUserId = computed(() => {
  const paramId = route.params.id || props.userId
  if (paramId) return paramId

  const storedUser = localStorage.getItem('user')
  if (storedUser) {
    try {
      const parsed = JSON.parse(storedUser)
      return parsed._id || parsed.id || null
    } catch (e) {
      console.error('Failed parsing local storage user object', e)
    }
  }

  return null
})

const isEditing = ref(false)
const isLoading = ref(true)
const isSaving = ref(false)
const showPassword = ref(false)
const mongoId = ref('')

const successMessage = ref('')
const errorMessage = ref('')
const errors = ref({})

const form = reactive({
  name: '',
  email: '',
  role: 'user',
  password: '',
})

const originalData = reactive({})

const getAuthHeaders = () => {
  const token = localStorage.getItem('auth_token') || localStorage.getItem('token')
  return {
    headers: {
      Authorization: `Bearer ${token}`,
      Accept: 'application/json',
      'Content-Type': 'application/json',
    },
  }
}

const fetchUserData = async () => {
  isLoading.value = true
  errorMessage.value = ''

  if (!activeUserId.value) {
    errorMessage.value = 'User ID could not be determined.'
    isLoading.value = false
    return
  }

  const endpoint = `http://127.0.0.1:8000/api/users/${activeUserId.value}`

  try {
    const response = await axios.get(endpoint, getAuthHeaders())
    const userData = response.data.data || response.data

    mongoId.value = userData._id || userData.id || ''
    form.name = userData.name || ''
    form.email = userData.email || ''
    form.role = userData.role || 'user'
    form.password = ''

    Object.assign(originalData, JSON.parse(JSON.stringify(form)))
  } catch (err) {
    if (err.response) {
      errorMessage.value = err.response.data?.message || 'Failed to fetch profile.'
    } else {
      errorMessage.value = 'Cannot connect to backend server.'
    }
  } finally {
    isLoading.value = false
  }
}

const handleSave = async () => {
  if (!isEditing.value) return

  isSaving.value = true
  successMessage.value = ''
  errorMessage.value = ''
  errors.value = {}

  const payload = {
    name: form.name,
    email: form.email,
  }

  if (form.password && form.password.trim() !== '') {
    payload.password = form.password
  }

  const targetId = activeUserId.value || mongoId.value
  const endpoint = `http://127.0.0.1:8000/api/users/${targetId}`

  try {
    const response = await axios.put(endpoint, payload, getAuthHeaders())

    successMessage.value = response.data.message || 'Profile updated successfully!'

    const updatedUser = response.data.data || response.data
    mongoId.value = updatedUser._id || updatedUser.id || mongoId.value
    form.name = updatedUser.name
    form.email = updatedUser.email
    form.role = updatedUser.role || form.role
    form.password = ''

    Object.assign(originalData, JSON.parse(JSON.stringify(form)))
    isEditing.value = false
  } catch (err) {
    if (err.response) {
      if (err.response.status === 422) {
        errors.value = err.response.data.errors || {}
      } else {
        errorMessage.value = err.response.data?.message || 'Failed to update profile.'
      }
    } else {
      errorMessage.value = 'Network error while attempting to save changes.'
    }
  } finally {
    isSaving.value = false
  }
}

const toggleEdit = () => {
  if (isEditing.value) {
    cancelEdit()
  } else {
    isEditing.value = true
  }
}

const cancelEdit = () => {
  Object.assign(form, JSON.parse(JSON.stringify(originalData)))
  form.password = ''
  errors.value = {}
  isEditing.value = false
}

const goBack = () => {
  if (window.history.length > 1) {
    router.back()
  } else {
    router.push('/users')
  }
}

onMounted(() => {
  fetchUserData()
})
</script>

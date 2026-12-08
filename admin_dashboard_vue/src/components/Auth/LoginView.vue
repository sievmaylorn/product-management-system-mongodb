<template>
  <div class="min-h-screen bg-slate-50 lg:grid lg:grid-cols-2">
    <!-- Brand panel (desktop only) -->
    <aside
      class="hidden lg:flex flex-col justify-between bg-slate-900 text-white p-12 relative overflow-hidden"
    >
      <div
        class="absolute -top-24 -right-24 h-80 w-80 rounded-full bg-indigo-500/30 blur-3xl"
      ></div>
      <div
        class="absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-violet-500/20 blur-3xl"
      ></div>

      <div class="relative flex items-center gap-2 text-lg font-semibold">
        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-500">
          <svg
            class="h-5 w-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
        </span>
        ELECTRIC-SHOP
      </div>

      <div class="relative max-w-md">
        <h1 class="text-4xl font-bold leading-tight tracking-tight">Welcome back.</h1>
        <p class="mt-4 text-slate-300 leading-relaxed">
          Sign in to pick up where you left off and get back to your dashboard.
        </p>

        <ul class="mt-8 space-y-3 text-sm text-slate-200">
          <li class="flex items-center gap-3">
            <svg class="h-5 w-5 text-indigo-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path
                fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                clip-rule="evenodd"
              />
            </svg>
            Your work is saved and waiting
          </li>
          <li class="flex items-center gap-3">
            <svg class="h-5 w-5 text-indigo-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path
                fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                clip-rule="evenodd"
              />
            </svg>
            Secure sign-in
          </li>
        </ul>
      </div>

      <p class="relative text-xs text-slate-400">&copy; {{ new Date().getFullYear() }} Your App</p>
    </aside>

    <!-- Form panel -->
    <main class="flex items-center justify-center px-4 py-12 sm:px-8">
      <div class="w-full max-w-md">
        <!-- Mobile logo -->
        <div
          class="mb-8 flex items-center justify-center gap-2 text-lg font-semibold text-slate-900 lg:hidden"
        >
          <span
            class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-600 text-white"
          >
            <svg
              class="h-5 w-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
            >
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </span>
          Your App
        </div>

        <!-- Header -->
        <div>
          <h2 class="text-3xl font-bold tracking-tight text-slate-900">Sign in to your account</h2>
          <p class="mt-2 text-sm text-slate-600">
            Don't have an account?
            <router-link
              to="/register"
              class="font-semibold text-indigo-600 hover:text-indigo-500 focus:outline-none focus-visible:underline"
            >
              Register
            </router-link>
          </p>
        </div>

        <!-- General Error Alert -->
        <div
          v-if="errorMessage"
          role="alert"
          class="mt-6 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700"
        >
          <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-500" fill="currentColor" viewBox="0 0 20 20">
            <path
              fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
              clip-rule="evenodd"
            />
          </svg>
          <span>{{ errorMessage }}</span>
        </div>

        <!-- Login Form -->
        <form @submit.prevent="handleLogin" class="mt-8 space-y-5">
          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-slate-700"
              >Email address</label
            >
            <div class="relative mt-1.5">
              <span
                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"
              >
                <svg
                  class="h-5 w-5"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="1.8"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"
                  />
                </svg>
              </span>
              <input
                id="email"
                v-model="form.email"
                type="email"
                autocomplete="username"
                required
                placeholder="you@example.com"
                :class="[
                  'block w-full rounded-lg border bg-white py-2.5 pl-11 pr-3 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition focus:outline-none focus:ring-4',
                  errors.email
                    ? 'border-red-400 focus:border-red-500 focus:ring-red-100'
                    : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-100',
                ]"
              />
            </div>
            <p v-if="errors.email" class="mt-1.5 text-xs text-red-600">{{ errors.email[0] }}</p>
          </div>

          <!-- Password -->
          <div>
            <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
            <div class="relative mt-1.5">
              <span
                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400"
              >
                <svg
                  class="h-5 w-5"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="1.8"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"
                  />
                </svg>
              </span>
              <input
                id="password"
                v-model="form.password"
                :type="showPassword ? 'text' : 'password'"
                autocomplete="current-password"
                required
                placeholder="••••••••"
                :class="[
                  'block w-full rounded-lg border bg-white py-2.5 pl-11 pr-11 text-sm text-slate-900 placeholder-slate-400 shadow-sm transition focus:outline-none focus:ring-4',
                  errors.password
                    ? 'border-red-400 focus:border-red-500 focus:ring-red-100'
                    : 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-100',
                ]"
              />
              <button
                type="button"
                @click="showPassword = !showPassword"
                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none focus-visible:text-indigo-600"
              >
                <svg
                  v-if="!showPassword"
                  class="h-5 w-5"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="1.8"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  />
                </svg>
                <svg
                  v-else
                  class="h-5 w-5"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke="currentColor"
                  stroke-width="1.8"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"
                  />
                </svg>
              </button>
            </div>
            <p v-if="errors.password" class="mt-1.5 text-xs text-red-600">
              {{ errors.password[0] }}
            </p>
          </div>

          <!-- Submit -->
          <button
            type="submit"
            :disabled="loading"
            class="flex w-full items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200 disabled:cursor-not-allowed disabled:opacity-60"
          >
            <svg v-if="loading" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
              ></circle>
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
              ></path>
            </svg>
            <span v-if="loading">Signing in...</span>
            <span v-else>Sign In</span>
          </button>
        </form>
      </div>
    </main>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const form = reactive({
  email: '',
  password: '',
})

const loading = ref(false)
const errorMessage = ref('')
const errors = reactive({})

// UI only: show/hide password
const showPassword = ref(false)

// ---- Backend logic below is unchanged ----
const handleLogin = async () => {
  loading.value = true
  errorMessage.value = ''
  Object.keys(errors).forEach((key) => delete errors[key])

  try {
    const response = await fetch('http://127.0.0.1:8000/api/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(form),
    })

    const data = await response.json()

    if (!response.ok) {
      if (response.status === 422) {
        if (data.errors) Object.assign(errors, data.errors)
        else if (data.message) errorMessage.value = data.message
      } else {
        errorMessage.value = data.message || 'Login failed.'
      }
      return
    }

    // Extract user & role
    const user = data.user || {}
    const role = user.role || 'user'

    // 1. Save auth credentials to local storage FIRST
    localStorage.setItem('auth_token', data.token)
    localStorage.setItem('user', JSON.stringify({ ...user, role }))

    // 2. Redirect using explicit route NAMES defined in router/index.js
    if (role === 'admin') {
      await router.push({ name: 'Dashboard' })
    } else {
      await router.push({ name: 'UserHome' }) // Matches path: '/userpage'
    }
  } catch (err) {
    console.error('Login Error:', err)
    errorMessage.value = 'Network error or backend is unavailable.'
  } finally {
    loading.value = false
  }
}
</script>

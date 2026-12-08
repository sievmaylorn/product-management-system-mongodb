<template>
  <div class="min-h-screen bg-slate-50 text-slate-900">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:py-12">

      <!-- Header -->
      <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
          <h1 class="text-2xl font-semibold tracking-tight">Dashboard</h1>
          <p class="mt-1 text-sm text-slate-500">
            How the store is doing.
            <span v-if="lastUpdated" class="text-slate-400">Updated {{ lastUpdated }}.</span>
          </p>
        </div>

        <button
          type="button"
          @click="fetchSummary"
          :disabled="loading"
          class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-400 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
        >
          <svg
            class="h-4 w-4"
            :class="{ 'animate-spin': loading }"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M5.6 15A7 7 0 0018.4 9M18.4 9L20 9M5.6 15L4 15" />
          </svg>
          {{ loading ? 'Refreshing…' : 'Refresh' }}
        </button>
      </header>

      <!-- Error -->
      <div
        v-if="error"
        role="alert"
        class="mt-6 flex items-start justify-between gap-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
      >
        <span>{{ error }}</span>
        <button type="button" @click="fetchSummary" class="shrink-0 font-medium underline underline-offset-2 hover:no-underline">
          Try again
        </button>
      </div>

      <!-- First load skeleton -->
      <div v-if="!loaded && loading" class="mt-8 space-y-4" aria-busy="true">
        <div class="grid gap-4 lg:grid-cols-4">
          <div class="h-44 animate-pulse rounded-xl bg-slate-200 lg:col-span-2"></div>
          <div class="h-44 animate-pulse rounded-xl bg-slate-200"></div>
          <div class="h-44 animate-pulse rounded-xl bg-slate-200"></div>
        </div>
        <div class="h-72 animate-pulse rounded-xl bg-slate-200"></div>
      </div>

      <div v-else-if="loaded" class="mt-8 space-y-4">

        <!-- Key numbers -->
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" aria-label="Key figures">
          <!-- Revenue (primary) -->
          <div class="rounded-xl bg-slate-900 p-6 text-white shadow-sm sm:col-span-2">
            <p class="text-sm text-slate-400">Total revenue</p>
            <p class="mt-2 text-4xl font-semibold tracking-tight tabular-nums text-purple-400 sm:text-5xl">
              {{ money(revenue) }}
            </p>
            <p class="mt-4 text-sm text-slate-400">
              <template v-if="orders > 0">
                <span class="font-medium text-white tabular-nums">{{ money(avgOrderValue) }}</span> average per order
              </template>
              <template v-else>No orders yet.</template>
            </p>
          </div>

          <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Orders</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums">{{ num(orders) }}</p>
            <p class="mt-4 text-sm text-slate-500">
              <template v-if="customers > 0">
                <span class="font-medium text-slate-700 tabular-nums">{{ ordersPerCustomer }}</span> per customer
              </template>
              <template v-else>No customers yet.</template>
            </p>
          </div>

          <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Customers</p>
            <p class="mt-2 text-3xl font-semibold tabular-nums">{{ num(customers) }}</p>
            <p class="mt-4 text-sm text-slate-500">Registered accounts</p>
          </div>
        </section>

        <!-- Chart + catalog -->
        <section class="grid gap-4 lg:grid-cols-3">
          <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="text-base font-semibold">Store at a glance</h2>
            <p class="mt-1 text-sm text-slate-500">Record counts across the store.</p>
            <div class="mt-5 h-64">
              <Bar :data="countsChartData" :options="chartOptions" />
            </div>
          </div>

          <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-semibold">Catalog</h2>
            <p class="mt-1 text-sm text-slate-500">What customers can buy.</p>

            <dl class="mt-5 divide-y divide-slate-100 text-sm">
              <div class="flex items-center justify-between py-3">
                <dt class="text-slate-600">Products</dt>
                <dd class="font-semibold tabular-nums">{{ num(products) }}</dd>
              </div>
              <div class="flex items-center justify-between py-3">
                <dt class="text-slate-600">Categories</dt>
                <dd class="font-semibold tabular-nums">{{ num(categories) }}</dd>
              </div>
              <div class="flex items-center justify-between py-3">
                <dt class="text-slate-600">Products per category</dt>
                <dd class="font-semibold tabular-nums">{{ productsPerCategory }}</dd>
              </div>
            </dl>

            <p v-if="products === 0" class="mt-4 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-800">
              Your catalog is empty. Add products so customers can order.
            </p>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import {
  Chart as ChartJS,
  Tooltip,
  Legend,
  BarElement,
  CategoryScale,
  LinearScale,
} from 'chart.js'
import { Bar } from 'vue-chartjs'

ChartJS.register(CategoryScale, LinearScale, BarElement, Tooltip, Legend)
ChartJS.defaults.font.family = 'inherit'
ChartJS.defaults.color = '#64748b'

const API_BASE_URL = 'http://127.0.0.1:8000'

// ---------- State ----------
const loading = ref(false)
const loaded = ref(false)
const error = ref('')
const lastUpdated = ref('')
const summary = ref({
  total_orders: 0,
  total_users: 0,
  total_products: 0,
  total_categories: 0,
  total_revenue: 0,
})

// ---------- Derived numbers (API values may arrive as strings) ----------
const toNumber = (v) => Number(v) || 0
const revenue = computed(() => toNumber(summary.value.total_revenue))
const orders = computed(() => toNumber(summary.value.total_orders))
const customers = computed(() => toNumber(summary.value.total_users))
const products = computed(() => toNumber(summary.value.total_products))
const categories = computed(() => toNumber(summary.value.total_categories))

const avgOrderValue = computed(() => (orders.value ? revenue.value / orders.value : 0))
const ordersPerCustomer = computed(() =>
  customers.value ? (orders.value / customers.value).toFixed(1) : '0'
)
const productsPerCategory = computed(() =>
  categories.value ? (products.value / categories.value).toFixed(1) : '0'
)

// ---------- Formatting ----------
const moneyFormat = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' })
const numberFormat = new Intl.NumberFormat('en-US')
const money = (n) => moneyFormat.format(n)
const num = (n) => numberFormat.format(n)

// ---------- Data ----------
const fetchSummary = async () => {
  const token = localStorage.getItem('auth_token') || localStorage.getItem('token')

  if (!token) {
    error.value = 'You need to log in as an admin to see this dashboard.'
    loaded.value = false
    return
  }

  loading.value = true
  error.value = ''
  try {
    const response = await fetch(`${API_BASE_URL}/api/admin/summary`, {
      method: 'GET',
      headers: {
        Accept: 'application/json',
        Authorization: `Bearer ${token}`,
      },
    })

    if (response.status === 401 || response.status === 403) {
      error.value = 'Your session has expired or you don’t have admin access. Log in again.'
      return
    }

    const result = await response.json()
    if (result.success) {
      summary.value = result.data
      loaded.value = true
      lastUpdated.value = new Date().toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' })
    } else {
      error.value = result.message || 'Couldn’t load the dashboard.'
    }
  } catch (e) {
    console.error('Error fetching summary:', e)
    error.value = 'Couldn’t reach the server. Check your connection and try again.'
  } finally {
    loading.value = false
  }
}

// ---------- Chart ----------
// Only counts, so every bar shares one scale (revenue is shown above in dollars).
const countsChartData = computed(() => ({
  labels: ['Orders', 'Customers', 'Products', 'Categories'],
  datasets: [
    {
      label: 'Total',
      data: [orders.value, customers.value, products.value, categories.value],
      backgroundColor: '#c084fc',
      hoverBackgroundColor: '#a855f7',
      borderRadius: 6,
      barThickness: 22,
    },
  ],
}))

const chartOptions = {
  indexAxis: 'y',
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: { display: false },
    tooltip: {
      callbacks: {
        label: (ctx) => ` ${numberFormat.format(ctx.parsed.x)}`,
      },
    },
  },
  scales: {
    x: {
      beginAtZero: true,
      ticks: { precision: 0 },
      grid: { color: '#e2e8f0' },
      border: { display: false },
    },
    y: {
      grid: { display: false },
      border: { display: false },
      ticks: { color: '#334155', font: { size: 13 } },
    },
  },
}

onMounted(fetchSummary)
</script>
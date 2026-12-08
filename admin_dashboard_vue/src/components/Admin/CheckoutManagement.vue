<template>
  <div class="p-4 sm:p-6 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <h1 class="text-2xl font-semibold text-gray-900">Order management</h1>
          <p class="text-sm text-gray-500 mt-1">Review checkout orders and update their status.</p>
        </div>
        <button
          type="button"
          @click="fetchOrders"
          :disabled="loading"
          class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 text-sm font-medium transition focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg
            class="w-4 h-4"
            :class="{ 'animate-spin': loading }"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
          >
            <path d="M21 12a9 9 0 1 1-3-6.7" />
            <path d="M21 3v6h-6" />
          </svg>
          {{ loading ? 'Refreshing...' : 'Refresh' }}
        </button>
      </div>

      <!-- Alerts -->
      <div
        v-if="errorMessage"
        class="flex items-start justify-between gap-3 bg-red-50 border border-red-200 text-red-800 text-sm rounded-xl px-4 py-3"
        role="alert"
      >
        <span>{{ errorMessage }}</span>
        <button
          type="button"
          @click="errorMessage = ''"
          class="text-red-600 hover:text-red-800 leading-none text-lg"
          aria-label="Dismiss"
        >
          &times;
        </button>
      </div>
      <div
        v-if="successMessage"
        class="flex items-start justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl px-4 py-3"
        role="status"
      >
        <span>{{ successMessage }}</span>
        <button
          type="button"
          @click="successMessage = ''"
          class="text-emerald-600 hover:text-emerald-800 leading-none text-lg"
          aria-label="Dismiss"
        >
          &times;
        </button>
      </div>

      <!-- Summary -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <button
          v-for="s in statusOptions"
          :key="s.value"
          type="button"
          @click="statusFilter = statusFilter === s.value ? '' : s.value"
          class="text-left bg-white rounded-2xl border p-5 transition focus:outline-none focus:ring-2 focus:ring-purple-500"
          :class="
            statusFilter === s.value
              ? 'border-purple-500 ring-1 ring-purple-500'
              : 'border-gray-200 hover:border-gray-300'
          "
          :aria-pressed="statusFilter === s.value"
        >
          <p class="flex items-center gap-2 text-sm text-gray-500">
            <span class="h-2 w-2 rounded-full" :class="s.dot"></span>
            {{ s.label }}
          </p>
          <p class="mt-1 text-3xl font-semibold text-gray-900">{{ counts[s.value] }}</p>
        </button>
      </div>

      <!-- Orders card -->
      <section class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <!-- Toolbar -->
        <div
          class="flex flex-col md:flex-row md:items-center justify-between gap-3 p-4 sm:p-5 border-b border-gray-200"
        >
          <p class="text-sm text-gray-500">
            Showing {{ filteredOrders.length }} of {{ orders.length }}
          </p>
          <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative">
              <svg
                class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                viewBox="0 0 20 20"
                fill="currentColor"
                aria-hidden="true"
              >
                <path
                  fill-rule="evenodd"
                  d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                  clip-rule="evenodd"
                />
              </svg>
              <input
                v-model="searchQuery"
                type="search"
                placeholder="Search by order ID, phone or address"
                aria-label="Search orders"
                class="w-full sm:w-72 rounded-lg border border-gray-300 pl-9 pr-3 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
            </div>
            <select
              v-model="statusFilter"
              aria-label="Filter by status"
              class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            >
              <option value="">All statuses</option>
              <option v-for="s in statusOptions" :key="s.value" :value="s.value">
                {{ s.label }}
              </option>
            </select>
          </div>
        </div>

        <!-- Loading skeleton -->
        <div
          v-if="loading && orders.length === 0"
          class="divide-y divide-gray-100"
          aria-busy="true"
        >
          <div v-for="n in 6" :key="n" class="p-5 flex items-center gap-4 animate-pulse">
            <div class="h-4 bg-gray-100 rounded w-24"></div>
            <div class="h-4 bg-gray-100 rounded w-32"></div>
            <div class="h-4 bg-gray-100 rounded flex-1"></div>
            <div class="h-4 bg-gray-100 rounded w-16"></div>
          </div>
        </div>

        <!-- Empty state -->
        <div v-else-if="filteredOrders.length === 0" class="text-center py-14 px-4">
          <p class="text-sm font-medium text-gray-700">
            {{ orders.length === 0 ? 'No orders yet' : 'No orders match your filters' }}
          </p>
          <p class="text-sm text-gray-500 mt-1">
            {{
              orders.length === 0
                ? 'New checkout orders will appear here.'
                : 'Try a different keyword or status.'
            }}
          </p>
          <button
            v-if="orders.length && (searchQuery || statusFilter)"
            type="button"
            @click="clearFilters"
            class="mt-4 px-4 py-2 text-sm font-medium text-purple-700 bg-purple-50 rounded-lg hover:bg-purple-100"
          >
            Clear filters
          </button>
        </div>

        <!-- Table -->
        <div v-else class="overflow-x-auto">
          <table class="w-full text-left min-w-[56rem]">
            <thead>
              <tr class="bg-gray-50 border-b border-gray-200 text-xs font-medium text-gray-500">
                <th scope="col" class="px-5 py-3">Order</th>
                <th scope="col" class="px-5 py-3">Customer phone</th>
                <th scope="col" class="px-5 py-3">Address</th>
                <th scope="col" class="px-5 py-3 text-right">Total</th>
                <th scope="col" class="px-5 py-3">Payment</th>
                <th scope="col" class="px-5 py-3">Status</th>
                <th scope="col" class="px-5 py-3">Update status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
              <tr v-for="order in filteredOrders" :key="order._id" class="hover:bg-gray-50">
                <td class="px-5 py-4">
                  <button
                    type="button"
                    @click="copyId(order._id)"
                    class="font-mono text-xs font-semibold text-purple-700 hover:text-purple-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-purple-500 rounded"
                    :title="`Copy ID ${order._id}`"
                  >
                    #{{ shortId(order._id) }}
                  </button>
                  <p v-if="order.created_at" class="text-xs text-gray-400 mt-0.5">
                    {{ formatDate(order.created_at) }}
                  </p>
                </td>

                <td class="px-5 py-4 whitespace-nowrap">
                  {{ order.shipping_address?.phone || 'N/A' }}
                </td>

                <td class="px-5 py-4 max-w-xs">
                  <p class="truncate" :title="formatAddress(order)">{{ formatAddress(order) }}</p>
                </td>

                <td class="px-5 py-4 text-right font-semibold text-gray-900 whitespace-nowrap">
                  ${{ Number(order.total_price || 0).toFixed(2) }}
                </td>

                <td class="px-5 py-4">
                  <span
                    class="inline-block px-2 py-1 bg-gray-100 text-gray-700 text-xs font-medium rounded-md capitalize whitespace-nowrap"
                  >
                    {{ order.payment_method ? order.payment_method.replace(/_/g, ' ') : 'N/A' }}
                  </span>
                </td>

                <td class="px-5 py-4">
                  <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium rounded-full capitalize"
                    :class="statusMeta(order.order_status).badge"
                  >
                    <span
                      class="h-1.5 w-1.5 rounded-full"
                      :class="statusMeta(order.order_status).dot"
                    ></span>
                    {{ order.order_status }}
                  </span>
                </td>

                <td class="px-5 py-4">
                  <div class="flex items-center gap-2">
                    <select
                      :value="order.order_status"
                      :disabled="updatingId === order._id"
                      @change="updateStatus(order, $event)"
                      :aria-label="`Update status for order ${shortId(order._id)}`"
                      class="text-sm border border-gray-300 bg-white rounded-lg px-2.5 py-1.5 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                      <option v-for="s in statusOptions" :key="s.value" :value="s.value">
                        {{ s.label }}
                      </option>
                    </select>
                    <svg
                      v-if="updatingId === order._id"
                      class="w-4 h-4 text-purple-600 animate-spin"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="2"
                      aria-hidden="true"
                    >
                      <path stroke-linecap="round" d="M21 12a9 9 0 1 1-6.2-8.55" />
                    </svg>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

const API_BASE_URL = 'http://127.0.0.1:8000'

const orders = ref([])
const loading = ref(true)
const updatingId = ref(null)
const errorMessage = ref('')
const successMessage = ref('')
const searchQuery = ref('')
const statusFilter = ref('')

const statusOptions = [
  { value: 'pending', label: 'Pending', badge: 'bg-amber-50 text-amber-800', dot: 'bg-amber-500' },
  {
    value: 'processing',
    label: 'Processing',
    badge: 'bg-blue-50 text-blue-800',
    dot: 'bg-blue-500',
  },
  {
    value: 'completed',
    label: 'Completed',
    badge: 'bg-emerald-50 text-emerald-800',
    dot: 'bg-emerald-500',
  },
  { value: 'cancelled', label: 'Cancelled', badge: 'bg-red-50 text-red-800', dot: 'bg-red-500' },
]

const statusMeta = (status) =>
  statusOptions.find((s) => s.value === status) || {
    badge: 'bg-gray-100 text-gray-700',
    dot: 'bg-gray-400',
  }

const counts = computed(() => {
  const result = { pending: 0, processing: 0, completed: 0, cancelled: 0 }
  orders.value.forEach((o) => {
    if (o.order_status in result) result[o.order_status]++
  })
  return result
})

const formatAddress = (order) => {
  const a = order.shipping_address || {}
  return [a.street, a.city].filter(Boolean).join(', ') || 'N/A'
}

const shortId = (id) => String(id || '').slice(-8)

const formatDate = (value) => {
  const d = new Date(value)
  return isNaN(d)
    ? ''
    : d.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' })
}

const filteredOrders = computed(() => {
  const q = searchQuery.value.trim().toLowerCase()
  return orders.value.filter((order) => {
    const matchesStatus = statusFilter.value ? order.order_status === statusFilter.value : true
    const matchesSearch =
      !q ||
      String(order._id).toLowerCase().includes(q) ||
      (order.shipping_address?.phone || '').toLowerCase().includes(q) ||
      formatAddress(order).toLowerCase().includes(q)
    return matchesStatus && matchesSearch
  })
})

const clearFilters = () => {
  searchQuery.value = ''
  statusFilter.value = ''
}

const copyId = async (id) => {
  try {
    await navigator.clipboard.writeText(String(id))
    successMessage.value = 'Order ID copied.'
  } catch (e) {
    errorMessage.value = 'Could not copy the order ID.'
  }
}

const getToken = () => localStorage.getItem('auth_token')

// Fetch orders for the admin dashboard
const fetchOrders = async () => {
  loading.value = true
  errorMessage.value = ''

  const token = getToken()
  if (!token) {
    errorMessage.value = 'សូមធ្វើការ Login ចូលប្រព័ន្ធជា Admin ជាមុនសិន!'
    loading.value = false
    return
  }

  try {
    const response = await fetch(`${API_BASE_URL}/api/admin/orders`, {
      method: 'GET',
      headers: {
        Accept: 'application/json',
        Authorization: `Bearer ${token}`,
      },
    })

    if (response.status === 401 || response.status === 403) {
      errorMessage.value =
        'Session របស់អ្នកអស់សុពលភាព ឬ Account មិនមែនជា Admin ទេ! សូម Login ឡើងវិញ។'
      return
    }

    const result = await response.json()

    if (result.success) {
      orders.value = result.data
    } else {
      errorMessage.value = result.message || 'Failed to load orders.'
    }
  } catch (error) {
    console.error('Error fetching orders:', error)
    errorMessage.value = 'Could not reach the server. Check your connection and try again.'
  } finally {
    loading.value = false
  }
}

// Update order status
const updateStatus = async (order, event) => {
  const newStatus = event.target.value
  const previousStatus = order.order_status
  if (newStatus === previousStatus) return

  errorMessage.value = ''
  successMessage.value = ''

  const token = getToken()
  if (!token) {
    event.target.value = previousStatus
    errorMessage.value = 'សូម Login ចូលប្រព័ន្ធជាមុនសិន!'
    return
  }

  updatingId.value = order._id

  try {
    const response = await fetch(`${API_BASE_URL}/api/admin/orders/${order._id}/status`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({ order_status: newStatus }),
    })

    if (response.status === 401 || response.status === 403) {
      event.target.value = previousStatus
      errorMessage.value = 'Session អស់សុពលភាព! សូម Login ឡើងវិញ។'
      return
    }

    const result = await response.json()

    if (result.success) {
      order.order_status = newStatus
      successMessage.value = `Order #${shortId(order._id)} marked as ${newStatus}.`
    } else {
      event.target.value = previousStatus
      errorMessage.value = result.message || 'Failed to update order status.'
    }
  } catch (error) {
    console.error('Error updating status:', error)
    event.target.value = previousStatus
    errorMessage.value = 'Could not update the order. Please try again.'
  } finally {
    updatingId.value = null
  }
}

onMounted(() => {
  fetchOrders()
})
</script>

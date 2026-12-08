<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

// Configure your base API URL
const API_BASE_URL = 'http://localhost:8000/api'

// Reactive State
const currentAdmin = ref(null)
const orders = ref([])
const summary = ref(null)
const loading = ref(true)
const errorMessage = ref('')
const successMessage = ref('')

// Filter & Search State
const statusFilter = ref('all')
const searchQuery = ref('')

// Setup Axios instance with Authorization Bearer Token
const api = axios.create({
  baseURL: API_BASE_URL,
  headers: {
    'Content-Type': 'application/json',
    Accept: 'application/json',
  },
})

// Automatically attach Sanctum token from localStorage
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('auth_token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

// Helper to safely extract MongoDB ID strings
const getOrderId = (order) => {
  if (!order) return ''
  let id = order._id || order.id
  if (id && typeof id === 'object' && id.$oid) {
    id = id.$oid
  }
  return id ? String(id) : ''
}

// 1. Verify Admin Clearance
const checkAdminAuth = async () => {
  try {
    const response = await api.get('/admin')
    currentAdmin.value = response.data.user
  } catch (err) {
    errorMessage.value = err.response?.data?.message || 'Access denied or unauthorized.'
  }
}

// 2. Fetch Dashboard Data (Orders & Summary)
const fetchDashboardData = async () => {
  loading.value = true
  errorMessage.value = ''
  try {
    const [ordersRes, summaryRes] = await Promise.all([
      api.get('/admin/orders'),
      api.get('/admin/summary'),
    ])

    // Ensure orders is always an array
    const rawOrders = ordersRes.data.data || ordersRes.data || []
    orders.value = Array.isArray(rawOrders) ? rawOrders : []

    summary.value = summaryRes.data.data || summaryRes.data
  } catch (err) {
    errorMessage.value = err.response?.data?.message || 'Failed to load dashboard metrics.'
  } finally {
    loading.value = false
  }
}

// 3. Update Order Status
const updateOrderStatus = async (order, newStatus) => {
  const orderId = getOrderId(order)
  if (!orderId) return

  try {
    clearMessages()
    await api.put(`/admin/orders/${orderId}/status`, { status: newStatus })
    const shortId = orderId.substring(0, 8)
    successMessage.value = `Order #${shortId} status updated to ${newStatus}.`
    await fetchDashboardData()
  } catch (err) {
    errorMessage.value = err.response?.data?.message || 'Failed to update order status.'
  }
}

// Filtered Orders Computation
const filteredOrders = computed(() => {
  if (!Array.isArray(orders.value)) return []

  return orders.value.filter((order) => {
    if (!order) return false

    const orderId = getOrderId(order).toLowerCase()
    const userId = (order.user_id || '').toString().toLowerCase()
    const query = searchQuery.value.toLowerCase()

    const matchesStatus = statusFilter.value === 'all' || order.status === statusFilter.value
    const matchesSearch = orderId.includes(query) || userId.includes(query)
    return matchesStatus && matchesSearch
  })
})

const clearMessages = () => {
  errorMessage.value = ''
  successMessage.value = ''
}

const getStatusBadgeClass = (status) => {
  switch (status) {
    case 'completed':
      return 'bg-emerald-100 text-emerald-800'
    case 'processing':
      return 'bg-blue-100 text-blue-800'
    case 'pending':
      return 'bg-amber-100 text-amber-800'
    case 'cancelled':
      return 'bg-rose-100 text-rose-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}

onMounted(async () => {
  await checkAdminAuth()
  if (currentAdmin.value) {
    await fetchDashboardData()
  }
})
</script>

<template>
  <div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8 font-sans text-gray-900">
    <div class="max-w-7xl mx-auto space-y-6">
      <!-- Header Section -->
      <div
        class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-200 pb-5 gap-4"
      >
        <div>
          <h1 class="text-3xl font-bold tracking-tight text-gray-900">Admin Dashboard</h1>
          <p class="text-sm text-gray-500 mt-1">
            Manage customer cart orders, live inventory tracking, and revenue analytics
          </p>
        </div>
        <div
          v-if="currentAdmin"
          class="bg-white border border-gray-200 shadow-sm px-4 py-2 rounded-full text-sm flex items-center space-x-2"
        >
          <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
          <span
            >Admin: <strong class="text-gray-900">{{ currentAdmin.name }}</strong></span
          >
        </div>
      </div>

      <!-- Notifications -->
      <div
        v-if="errorMessage"
        class="p-4 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm"
      >
        {{ errorMessage }}
      </div>
      <div
        v-if="successMessage"
        class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm"
      >
        {{ successMessage }}
      </div>

      <!-- Loading State -->
      <div v-if="loading && !currentAdmin" class="text-center py-20 text-gray-500">
        Verifying administrative access and syncing data...
      </div>

      <!-- Main Dashboard Panel -->
      <div v-else-if="currentAdmin" class="space-y-6">
        <!-- Summary Metrics Cards -->
        <div v-if="summary" class="grid grid-cols-1 sm:grid-cols-3 gap-5">
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">
              Total Revenue
            </p>
            <p class="text-3xl font-bold text-gray-900 mt-2">
              ${{ summary.total_revenue?.toFixed(2) || '0.00' }}
            </p>
          </div>
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Total Orders</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ summary.total_orders || 0 }}</p>
          </div>
          <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">
              Pending Orders
            </p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ summary.pending_orders || 0 }}</p>
          </div>
        </div>

        <!-- Order Management Table Card -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
          <div
            class="p-6 border-b border-gray-200 flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4"
          >
            <h2 class="text-lg font-semibold text-gray-800">Customer Orders & Cart Items</h2>

            <!-- Search & Status Filters -->
            <div class="flex flex-col sm:flex-row gap-3">
              <input
                type="text"
                v-model="searchQuery"
                placeholder="Search Order or User ID..."
                class="px-3.5 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:outline-none"
              />
              <select
                v-model="statusFilter"
                class="px-3.5 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none"
              >
                <option value="all">All Statuses</option>
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </div>
          </div>

          <!-- Table Data -->
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
              <thead>
                <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 font-medium">
                  <th class="py-3.5 px-6">Order ID</th>
                  <th class="py-3.5 px-6">User ID</th>
                  <th class="py-3.5 px-6">Cart Items</th>
                  <th class="py-3.5 px-6">Total Price</th>
                  <th class="py-3.5 px-6">Status</th>
                  <th class="py-3.5 px-6">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                <tr v-if="filteredOrders.length === 0">
                  <td colspan="6" class="text-center py-12 text-gray-400">
                    No matching orders found.
                  </td>
                </tr>
                <tr
                  v-for="order in filteredOrders"
                  :key="getOrderId(order)"
                  class="hover:bg-gray-50/50 transition"
                >
                  <td class="py-4 px-6 font-mono text-xs text-gray-600">
                    #{{ getOrderId(order).substring(0, 10) }}...
                  </td>
                  <td class="py-4 px-6 font-mono text-xs text-gray-600">
                    {{ order.user_id }}
                  </td>
                  <td class="py-4 px-6">
                    <ul class="space-y-1">
                      <li
                        v-for="item in order.items || []"
                        :key="item.product_id"
                        class="text-xs text-gray-600"
                      >
                        <span class="font-medium text-gray-800">{{ item.name }}</span> (x{{
                          item.quantity
                        }})
                      </li>
                    </ul>
                  </td>
                  <td class="py-4 px-6 font-semibold text-emerald-600">
                    ${{ order.total_price?.toFixed(2) || '0.00' }}
                  </td>
                  <td class="py-4 px-6">
                    <span
                      :class="[
                        'px-2.5 py-1 rounded-full text-xs font-semibold uppercase tracking-wider inline-block',
                        getStatusBadgeClass(order.status),
                      ]"
                    >
                      {{ order.status }}
                    </span>
                  </td>
                  <td class="py-4 px-6">
                    <select
                      class="text-xs px-2.5 py-1.5 border border-gray-300 rounded-md bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                      :value="order.status"
                      @change="updateOrderStatus(order, $event.target.value)"
                    >
                      <option value="pending">Pending</option>
                      <option value="processing">Processing</option>
                      <option value="completed">Completed</option>
                      <option value="cancelled">Cancelled</option>
                    </select>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

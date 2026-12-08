<template>
  <div class="w-full space-y-6">
    <!-- Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">Total products</p>
        <p class="mt-1 text-3xl font-semibold text-gray-900">{{ products.length }}</p>
      </div>
      <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">Inventory value</p>
        <p class="mt-1 text-3xl font-semibold text-gray-900">${{ inventoryValue }}</p>
      </div>
      <div class="bg-white rounded-2xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">Low or out of stock</p>
        <p
          class="mt-1 text-3xl font-semibold"
          :class="lowStockCount ? 'text-amber-600' : 'text-gray-900'"
        >
          {{ lowStockCount }}
        </p>
      </div>
    </div>

    <!-- Alerts -->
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- 1. Add Product Form -->
      <section
        class="lg:col-span-4 lg:sticky lg:top-6 bg-white rounded-2xl border border-gray-200 p-6"
      >
        <h2 class="text-lg font-semibold text-gray-900">Add product</h2>
        <p class="text-sm text-gray-500 mt-1 mb-5">Fields marked * are required.</p>

        <form @submit.prevent="handleSubmit" class="space-y-4">
          <div>
            <label for="p-name" class="block text-sm font-medium text-gray-700 mb-1"
              >Product name *</label
            >
            <input
              id="p-name"
              v-model="form.name"
              type="text"
              required
              placeholder="e.g. Wireless Mouse"
              class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            />
            <p v-if="errors.name" class="mt-1 text-xs text-red-600">{{ errors.name[0] }}</p>
          </div>

          <div>
            <label for="p-image" class="block text-sm font-medium text-gray-700 mb-1"
              >Image URL</label
            >
            <div class="flex items-center gap-3">
              <input
                id="p-image"
                v-model="form.image"
                type="url"
                placeholder="https://i.imgur.com/example.jpg"
                @input="previewError = false"
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
              <div
                v-if="form.image"
                class="shrink-0 w-11 h-11 rounded-lg border border-gray-200 bg-gray-50 overflow-hidden flex items-center justify-center"
              >
                <img
                  v-if="!previewError"
                  :src="form.image"
                  alt="Image preview"
                  class="w-full h-full object-cover"
                  @error="handleImageError"
                />
                <span v-else class="text-[10px] text-red-500 text-center leading-tight px-1"
                  >Invalid</span
                >
              </div>
            </div>
            <p v-if="errors.image" class="mt-1 text-xs text-red-600">{{ errors.image[0] }}</p>
          </div>

          <div>
            <div class="flex items-center justify-between mb-1">
              <label for="p-category" class="block text-sm font-medium text-gray-700"
                >Category</label
              >
              <button
                type="button"
                @click="showNewCategory = !showNewCategory"
                class="text-xs font-medium text-purple-700 hover:text-purple-900"
              >
                {{ showNewCategory ? 'Cancel' : 'New category' }}
              </button>
            </div>

            <select
              id="p-category"
              v-model="form.category_id"
              class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            >
              <option value="">No category</option>
              <option v-for="c in categories" :key="getCategoryId(c)" :value="getCategoryId(c)">
                {{ c.name }}
              </option>
            </select>
            <p v-if="errors.category_id" class="mt-1 text-xs text-red-600">
              {{ errors.category_id[0] }}
            </p>

            <div v-if="showNewCategory" class="mt-3 flex gap-2">
              <input
                v-model="newCategoryName"
                type="text"
                placeholder="Category name"
                aria-label="New category name"
                @keydown.enter.prevent="createCategory"
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
              <button
                type="button"
                @click="createCategory"
                :disabled="isCreatingCategory || !newCategoryName.trim()"
                class="shrink-0 px-3 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                {{ isCreatingCategory ? 'Adding...' : 'Add' }}
              </button>
            </div>
            <p v-if="categoryError" class="mt-1 text-xs text-red-600">{{ categoryError }}</p>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div>
              <label for="p-price" class="block text-sm font-medium text-gray-700 mb-1"
                >Price ($) *</label
              >
              <input
                id="p-price"
                v-model.number="form.price"
                type="number"
                step="0.01"
                min="0"
                required
                placeholder="29.99"
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
              <p v-if="errors.price" class="mt-1 text-xs text-red-600">{{ errors.price[0] }}</p>
            </div>
            <div>
              <label for="p-stock" class="block text-sm font-medium text-gray-700 mb-1"
                >Stock *</label
              >
              <input
                id="p-stock"
                v-model.number="form.stock"
                type="number"
                min="0"
                required
                placeholder="10"
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
              <p v-if="errors.stock" class="mt-1 text-xs text-red-600">{{ errors.stock[0] }}</p>
            </div>
          </div>

          <div>
            <label for="p-desc" class="block text-sm font-medium text-gray-700 mb-1"
              >Description</label
            >
            <textarea
              id="p-desc"
              v-model="form.description"
              rows="3"
              placeholder="What makes this product worth buying?"
              class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            ></textarea>
          </div>

          <div class="flex gap-3 pt-1">
            <button
              type="button"
              @click="resetForm"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300"
            >
              Reset
            </button>
            <button
              type="submit"
              :disabled="isSubmitting"
              class="flex-1 px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ isSubmitting ? 'Saving...' : 'Save product' }}
            </button>
          </div>
        </form>
      </section>

      <!-- 2. Product List -->
      <section class="lg:col-span-8 bg-white rounded-2xl border border-gray-200 p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
          <div>
            <h2 class="text-lg font-semibold text-gray-900">Products</h2>
            <p class="text-sm text-gray-500">
              Showing {{ filteredProducts.length }} of {{ products.length }}
            </p>
          </div>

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
                placeholder="Search by name or description"
                aria-label="Search products"
                class="w-full sm:w-64 rounded-lg border border-gray-300 pl-9 pr-3 py-2 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
            </div>
            <select
              v-model="selectedCategory"
              aria-label="Filter by category"
              class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            >
              <option value="">All categories</option>
              <option v-for="c in categories" :key="getCategoryId(c)" :value="getCategoryId(c)">
                {{ c.name }}
              </option>
            </select>
          </div>
        </div>

        <!-- Loading skeleton -->
        <div
          v-if="fetching"
          class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5"
          aria-busy="true"
        >
          <div
            v-for="n in 6"
            :key="n"
            class="rounded-xl border border-gray-200 overflow-hidden animate-pulse"
          >
            <div class="h-40 bg-gray-100"></div>
            <div class="p-4 space-y-3">
              <div class="h-4 bg-gray-100 rounded w-3/4"></div>
              <div class="h-3 bg-gray-100 rounded w-full"></div>
              <div class="h-3 bg-gray-100 rounded w-1/2"></div>
            </div>
          </div>
        </div>

        <!-- Empty state -->
        <div
          v-else-if="filteredProducts.length === 0"
          class="text-center py-14 border border-dashed border-gray-300 rounded-xl"
        >
          <p class="text-sm font-medium text-gray-700">
            {{ products.length === 0 ? 'No products yet' : 'No products match your search' }}
          </p>
          <p class="text-sm text-gray-500 mt-1">
            {{
              products.length === 0
                ? 'Add your first product using the form.'
                : 'Try a different keyword or category.'
            }}
          </p>
          <button
            v-if="products.length && (searchQuery || selectedCategory)"
            type="button"
            @click="clearFilters"
            class="mt-4 px-4 py-2 text-sm font-medium text-purple-700 bg-purple-50 rounded-lg hover:bg-purple-100"
          >
            Clear filters
          </button>
        </div>

        <!-- Product cards -->
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
          <article
            v-for="product in filteredProducts"
            :key="getProductId(product)"
            class="group flex flex-col bg-white border border-gray-200 rounded-xl overflow-hidden hover:border-gray-300 transition-colors"
          >
            <div class="relative h-44 bg-gray-100 flex items-center justify-center">
              <img
                v-if="product.image"
                :src="product.image"
                :alt="product.name"
                class="w-full h-full object-cover"
                @error="handleCardImageError"
              />
              <span v-else class="text-xs text-gray-400">No image</span>
              <span
                class="absolute top-3 left-3 text-xs font-medium px-2 py-1 rounded-md bg-white/90 text-gray-700 shadow-sm"
              >
                {{ categoryLabel(product) }}
              </span>
            </div>

            <div class="flex flex-col flex-1 p-4">
              <h3 class="font-semibold text-gray-900 leading-snug">{{ product.name }}</h3>
              <p class="text-sm text-gray-500 mt-1 line-clamp-2 min-h-[2.5rem]">
                {{ product.description || 'No description provided.' }}
              </p>

              <div class="my-4 flex items-center justify-between">
                <span class="text-lg font-semibold text-gray-900"
                  >${{ Number(product.price).toFixed(2) }}</span
                >
                <span
                  class="text-xs font-medium px-2 py-1 rounded-md"
                  :class="stockStatus(product.stock).classes"
                >
                  {{ stockStatus(product.stock).label }}
                </span>
              </div>

              <div class="mt-auto pt-4 border-t border-gray-100 flex gap-2">
                <button
                  @click="openEditModal(product)"
                  class="flex-1 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-purple-500"
                >
                  Edit
                </button>
                <button
                  @click="deleteProduct(getProductId(product))"
                  class="flex-1 py-2 text-sm font-medium text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-400"
                >
                  Delete
                </button>
              </div>
            </div>
          </article>
        </div>
      </section>
    </div>

    <!-- 3. Edit Modal -->
    <div
      v-if="editingProduct"
      class="fixed inset-0 z-50 bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto"
      @click.self="closeEditModal"
      role="dialog"
      aria-modal="true"
      aria-labelledby="edit-title"
    >
      <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
        <div class="flex justify-between items-center mb-5">
          <h3 id="edit-title" class="text-lg font-semibold text-gray-900">Edit product</h3>
          <button
            @click="closeEditModal"
            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 text-xl leading-none"
            aria-label="Close"
          >
            &times;
          </button>
        </div>

        <form @submit.prevent="handleUpdate" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product name</label>
            <input
              v-model="editForm.name"
              type="text"
              required
              class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Image URL</label>
            <div class="flex items-center gap-3">
              <input
                v-model="editForm.image"
                type="url"
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
              <div
                v-if="editForm.image"
                class="shrink-0 w-11 h-11 rounded-lg border border-gray-200 bg-gray-50 overflow-hidden"
              >
                <img
                  :src="editForm.image"
                  alt="Image preview"
                  class="w-full h-full object-cover"
                  @error="(e) => (e.target.style.visibility = 'hidden')"
                  @load="(e) => (e.target.style.visibility = 'visible')"
                />
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
              <select
                v-model="editForm.category_id"
                class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              >
                <option value="">No category</option>
                <option v-for="c in categories" :key="getCategoryId(c)" :value="getCategoryId(c)">
                  {{ c.name }}
                </option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
              <input
                v-model.number="editForm.price"
                type="number"
                step="0.01"
                min="0"
                required
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
              <input
                v-model.number="editForm.stock"
                type="number"
                min="0"
                required
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
              />
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea
              v-model="editForm.description"
              rows="3"
              class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
            ></textarea>
          </div>

          <div class="flex justify-end gap-3 pt-2">
            <button
              type="button"
              @click="closeEditModal"
              class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
            >
              Cancel
            </button>
            <button
              type="submit"
              :disabled="isUpdating"
              class="px-5 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ isUpdating ? 'Saving...' : 'Save changes' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onBeforeUnmount } from 'vue'
import axios from 'axios'

const API_URL = 'http://127.0.0.1:8000/api'

const products = ref([])
const categories = ref([])
const fetching = ref(false)
const isSubmitting = ref(false)
const isUpdating = ref(false)
const successMessage = ref('')
const errorMessage = ref('')
const errors = ref({})
const previewError = ref(false)

// Category creation state
const showNewCategory = ref(false)
const newCategoryName = ref('')
const isCreatingCategory = ref(false)
const categoryError = ref('')

// Search and Filter States
const searchQuery = ref('')
const selectedCategory = ref('')

// Editing state
const editingProduct = ref(null)
const editForm = reactive({
  id: null,
  name: '',
  image: '',
  category_id: '',
  price: null,
  stock: 0,
  description: '',
})

const form = reactive({
  name: '',
  image: '',
  category_id: '',
  price: null,
  stock: 0,
  description: '',
})

const getAuthHeaders = () => ({
  headers: {
    Authorization: `Bearer ${localStorage.getItem('auth_token')}`,
    Accept: 'application/json',
  },
})

// Safe helpers for standard id vs MongoDB _id
const getProductId = (product) => product._id || product.id
const getCategoryId = (category) => category._id || category.id

// Label for a product's category. Falls back to the old string `category`
// field so products not yet migrated still display something sensible.
const categoryLabel = (product) => {
  if (product.category_id) {
    const match = categories.value.find((c) => getCategoryId(c) === product.category_id)
    if (match) return match.name
  }
  if (product.category) {
    return product.category.charAt(0).toUpperCase() + product.category.slice(1)
  }
  return 'General'
}

// Filtered products list based on search and category inputs
const filteredProducts = computed(() => {
  const q = searchQuery.value.toLowerCase()
  return products.value.filter((product) => {
    const matchesSearch =
      !q ||
      product.name?.toLowerCase().includes(q) ||
      product.description?.toLowerCase().includes(q)
    const matchesCategory = selectedCategory.value
      ? product.category_id === selectedCategory.value
      : true
    return matchesSearch && matchesCategory
  })
})

// ---- UI-only helpers ----
const inventoryValue = computed(() =>
  products.value
    .reduce((sum, p) => sum + Number(p.price || 0) * Number(p.stock || 0), 0)
    .toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }),
)

const lowStockCount = computed(() => products.value.filter((p) => Number(p.stock) <= 5).length)

const stockStatus = (stock) => {
  const n = Number(stock)
  if (n <= 0) return { label: 'Out of stock', classes: 'bg-red-50 text-red-700' }
  if (n <= 5) return { label: `Low: ${n} left`, classes: 'bg-amber-50 text-amber-700' }
  return { label: `${n} in stock`, classes: 'bg-emerald-50 text-emerald-700' }
}

const clearFilters = () => {
  searchQuery.value = ''
  selectedCategory.value = ''
}

const noImageSvg =
  'data:image/svg+xml;utf8,' +
  encodeURIComponent(
    "<svg xmlns='http://www.w3.org/2000/svg' width='300' height='200'><rect width='100%' height='100%' fill='#f3f4f6'/><text x='50%' y='50%' fill='#9ca3af' font-family='sans-serif' font-size='14' text-anchor='middle' dominant-baseline='middle'>Image unavailable</text></svg>",
  )

const handleCardImageError = (e) => {
  e.target.onerror = null
  e.target.src = noImageSvg
}

// ---- Categories ----
const fetchCategories = async () => {
  try {
    const response = await axios.get(`${API_URL}/categories`, {
      headers: { Accept: 'application/json' },
    })
    // Controller returns { success, data }
    categories.value = response.data.data
  } catch (error) {
    console.error('Failed to load categories:', error)
  }
}

const createCategory = async () => {
  const name = newCategoryName.value.trim()
  if (!name) return

  isCreatingCategory.value = true
  categoryError.value = ''

  try {
    const response = await axios.post(`${API_URL}/categories`, { name }, getAuthHeaders())
    const created = response.data.data
    categories.value.push(created)
    form.category_id = getCategoryId(created)
    newCategoryName.value = ''
    showNewCategory.value = false
    successMessage.value = `Category "${created.name}" created.`
  } catch (error) {
    if (error.response?.status === 422) {
      const first = Object.values(error.response.data.errors || {})[0]
      categoryError.value = first?.[0] || 'Invalid category name.'
    } else {
      categoryError.value = error.response?.data?.message || 'Failed to create category.'
    }
  } finally {
    isCreatingCategory.value = false
  }
}

// ---- Products ----
const fetchProducts = async () => {
  fetching.value = true
  try {
    const response = await axios.get(`${API_URL}/products`)
    products.value = response.data
  } catch (error) {
    console.error('Failed to load products:', error)
    errorMessage.value = 'Failed to load products.'
  } finally {
    fetching.value = false
  }
}

const handleSubmit = async () => {
  isSubmitting.value = true
  successMessage.value = ''
  errorMessage.value = ''
  errors.value = {}

  try {
    const payload = { ...form, category_id: form.category_id || null }
    const response = await axios.post(`${API_URL}/products`, payload, getAuthHeaders())
    products.value.unshift(response.data)
    successMessage.value = `Product "${response.data.name}" added successfully!`
    resetForm()
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors
    } else {
      errorMessage.value = error.response?.data?.message || 'Failed to create product.'
    }
  } finally {
    isSubmitting.value = false
  }
}

const openEditModal = (product) => {
  editingProduct.value = product
  editForm.id = getProductId(product)
  editForm.name = product.name
  editForm.image = product.image || ''
  editForm.category_id = product.category_id || ''
  editForm.price = product.price
  editForm.stock = product.stock
  editForm.description = product.description || ''
}

const closeEditModal = () => {
  editingProduct.value = null
}

const handleUpdate = async () => {
  isUpdating.value = true
  errorMessage.value = ''
  try {
    const id = editForm.id

    // Payload containing only editable fields
    const payload = {
      name: editForm.name,
      image: editForm.image,
      description: editForm.description,
      price: editForm.price,
      stock: editForm.stock,
      category_id: editForm.category_id || null,
    }

    const response = await axios.put(`${API_URL}/products/${id}`, payload, getAuthHeaders())

    // Update local state
    const index = products.value.findIndex((p) => getProductId(p) === id)
    if (index !== -1) {
      products.value[index] = response.data
    }

    closeEditModal()
    successMessage.value = 'Product updated successfully!'
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Failed to update product.'
  } finally {
    isUpdating.value = false
  }
}

const deleteProduct = async (id) => {
  if (!confirm('Are you sure you want to delete this product?')) return

  try {
    await axios.delete(`${API_URL}/products/${id}`, getAuthHeaders())
    products.value = products.value.filter((p) => getProductId(p) !== id)
    successMessage.value = 'Product deleted successfully!'
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Failed to delete product.'
  }
}

const resetForm = () => {
  form.name = ''
  form.image = ''
  form.category_id = ''
  form.price = null
  form.stock = 0
  form.description = ''
  errors.value = {}
  previewError.value = false
}

const handleImageError = () => {
  previewError.value = true
}

// Close the edit modal with Escape
const onKeydown = (e) => {
  if (e.key === 'Escape' && editingProduct.value) closeEditModal()
}

onMounted(() => {
  fetchProducts()
  fetchCategories()
  window.addEventListener('keydown', onKeydown)
})

onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKeydown)
})
</script>

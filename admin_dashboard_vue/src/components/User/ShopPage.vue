<template>
  <div class="min-h-screen bg-white flex flex-col text-neutral-900">
    <!-- ============ HEADER (2 rows) ============ -->
    <header class="bg-white sticky top-0 z-30 border-b border-neutral-200">
      <!-- Row 1: tabs | logo | search + icons -->
      <div
        class="max-w-[1400px] mx-auto px-4 sm:px-8 h-14 sm:h-[56px] flex items-center justify-between relative"
      >
        <nav class="hidden md:flex items-center gap-8">
          <button
            v-for="tab in topTabs"
            :key="tab"
            @click="activeTab = tab"
            :class="[
              activeTab === tab ? 'border-b-2 border-neutral-900' : 'border-b-2 border-transparent',
              tab === 'BEAUTY' ? 'text-pink-500' : '',
            ]"
            class="text-[17px] font-extrabold tracking-tight leading-tight pb-0.5"
          >
            {{ tab }}
          </button>
        </nav>

        <a
          href="#"
          class="absolute left-1/2 -translate-x-1/2 text-2xl sm:text-3xl font-black italic tracking-tighter"
        >
          ELECTRIC-SHOP
        </a>

        <div class="flex items-center gap-2 sm:gap-4">
          <div class="relative hidden sm:block">
            <svg
              class="w-5 h-5 text-neutral-500 absolute left-3 top-1/2 -translate-y-1/2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.8"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
              />
            </svg>
            <input
              v-model="searchQuery"
              @keyup.enter="scrollToProducts"
              type="text"
              placeholder="Search"
              class="w-60 lg:w-[300px] h-10 pl-10 pr-3 rounded-lg border border-neutral-200 text-[15px] placeholder-neutral-500 focus:border-neutral-900 focus:outline-none"
            />
          </div>

          <!-- Account -->
          <div class="relative">
            <button
              @click="userMenuOpen = !userMenuOpen"
              aria-label="Account"
              class="h-10 w-10 flex items-center justify-center hover:bg-neutral-100 rounded-full transition"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.8"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                />
              </svg>
            </button>

            <div
              v-if="userMenuOpen"
              class="absolute right-0 mt-2 w-56 bg-white border border-neutral-200 shadow-lg rounded-lg p-3 z-40"
            >
              <!-- Header Block (Clickable) -->
              <router-link
                :to="{ name: user.role === 'admin' ? 'AdminProfile' : 'UserProfile' }"
                @click="userMenuOpen = false"
                class="block p-1.5 -mx-1 -mt-1 rounded hover:bg-neutral-50 transition"
              >
                <p class="text-sm font-semibold truncate text-neutral-900">
                  {{ user.name || 'User' }}
                </p>
                <p class="text-xs text-neutral-500 truncate">{{ user.email }}</p>
              </router-link>

              <div class="my-2 border-t border-neutral-100"></div>

              <!-- Explicit View Profile Item -->
              <router-link
                :to="{ name: user.role === 'admin' ? 'AdminProfile' : 'UserProfile' }"
                @click="userMenuOpen = false"
                class="block w-full text-left text-sm text-neutral-700 hover:bg-neutral-50 rounded px-2 py-1.5 transition"
              >
                View Profile
              </router-link>

              <!-- Logout Button -->
              <button
                @click="handleLogout"
                class="w-full text-left text-sm text-red-600 hover:bg-red-50 rounded px-2 py-1.5 transition"
              >
                Log out
              </button>
            </div>
          </div>

          <!-- Cart -->
          <button
            @click="isCartOpen = true"
            aria-label="Open cart"
            class="relative h-10 w-10 flex items-center justify-center hover:bg-neutral-100 rounded-full transition"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.8"
                d="M6 8h12l1 12H5L6 8zm3 0V7a3 3 0 016 0v1"
              />
            </svg>
            <span
              v-if="cartTotalItems > 0"
              class="absolute top-0 right-0 min-w-[18px] h-[18px] px-1 bg-neutral-900 text-white text-[10px] font-bold rounded-full flex items-center justify-center"
              >{{ cartTotalItems }}</span
            >
          </button>
        </div>
      </div>

      <!-- Row 2: category menu loaded from backend (GET /api/categories) -->
      <div class="border-t border-neutral-200">
        <nav
          class="max-w-[1400px] mx-auto px-4 sm:px-8 h-[52px] flex items-center gap-7 overflow-x-auto whitespace-nowrap"
        >
          <!-- Category loading placeholders -->
          <template v-if="categoriesLoading">
            <span
              v-for="n in 5"
              :key="n"
              class="h-4 w-20 bg-neutral-100 animate-pulse shrink-0"
            ></span>
          </template>

          <template v-else>
            <button
              v-for="cat in categories"
              :key="cat"
              @click="selectCategory(cat)"
              :class="
                activeCategory === cat
                  ? 'font-bold border-b-2 border-neutral-900'
                  : 'text-neutral-700 hover:text-neutral-900 border-b-2 border-transparent'
              "
              class="text-[16px] py-1 transition"
            >
              {{ cat }}
            </button>
          </template>
          <button
            @click="onlyLowStock = !onlyLowStock"
            :class="
              onlyLowStock ? 'font-bold border-b-2 border-red-500' : 'border-b-2 border-transparent'
            "
            class="text-[16px] text-red-500 py-1"
          >
            Sale
          </button>
        </nav>
      </div>

      <!-- Mobile search -->
      <div class="sm:hidden px-4 pb-3">
        <input
          v-model="searchQuery"
          type="text"
          placeholder="Search"
          class="w-full h-10 px-4 rounded-lg border border-neutral-200 text-sm focus:border-neutral-900 focus:outline-none"
        />
      </div>
    </header>

    <!-- ============ BANNER CAROUSEL ============ -->
    <section
      class="relative overflow-hidden bg-neutral-200"
      @mouseenter="pauseSlider"
      @mouseleave="startSlider"
    >
      <div
        class="flex transition-transform duration-700 ease-out"
        :style="{ transform: `translateX(-${currentSlide * 100}%)` }"
      >
        <div
          v-for="(b, i) in banners"
          :key="i"
          class="relative w-full shrink-0 h-[240px] sm:h-[380px] lg:h-[520px]"
          :class="['bg-gradient-to-br', b.bg]"
        >
          <img
            v-if="b.image"
            :src="b.image"
            :alt="b.title"
            class="absolute inset-0 w-full h-full object-cover"
          />
          <div class="absolute inset-0 bg-black/15"></div>

          <div
            class="relative h-full max-w-[1400px] mx-auto px-6 sm:px-16 flex flex-col justify-center sm:justify-end sm:pb-16 items-center sm:items-start text-center sm:text-left text-white"
          >
            <h2
              class="text-3xl sm:text-5xl lg:text-6xl font-serif italic leading-tight drop-shadow"
            >
              {{ b.title }}
            </h2>
            <p class="mt-2 sm:mt-3 text-sm sm:text-lg drop-shadow">{{ b.subtitle }}</p>
            <button
              @click="scrollToProducts"
              class="mt-5 bg-white/90 hover:bg-white text-neutral-900 font-semibold text-base sm:text-lg px-8 py-2.5 transition"
            >
              SHOP NOW
            </button>
          </div>
        </div>
      </div>

      <!-- Arrows -->
      <button
        @click="prevSlide"
        aria-label="Previous banner"
        class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 h-12 w-12 sm:h-14 sm:w-14 rounded bg-neutral-700/70 hover:bg-neutral-800/80 text-white flex items-center justify-center transition"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M15 19l-7-7 7-7"
          />
        </svg>
      </button>
      <button
        @click="nextSlide"
        aria-label="Next banner"
        class="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 h-12 w-12 sm:h-14 sm:w-14 rounded bg-neutral-700/70 hover:bg-neutral-800/80 text-white flex items-center justify-center transition"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>

      <!-- Dots -->
      <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2">
        <button
          v-for="(b, i) in banners"
          :key="i"
          @click="goToSlide(i)"
          :aria-label="`Go to banner ${i + 1}`"
          :class="currentSlide === i ? 'bg-neutral-900' : 'bg-white/70'"
          class="h-2 w-2 rounded-full transition"
        ></button>
      </div>
    </section>

    <!-- ============ PRODUCTS (under banner) ============ -->
    <main
      ref="productsSection"
      class="flex-1 max-w-[1400px] w-full mx-auto px-4 sm:px-8 py-10 scroll-mt-32"
    >
      <div class="flex items-end justify-between mb-6 gap-4">
        <div>
          <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
            {{ activeCategory === 'All' ? 'All products' : activeCategory }}
          </h2>
          <p class="text-sm text-neutral-500 mt-1">{{ filteredProducts.length }} items</p>
        </div>
        <select
          v-model="sortBy"
          class="h-10 rounded-lg border border-neutral-200 bg-white px-3 text-sm focus:border-neutral-900 focus:outline-none"
        >
          <option value="default">Featured</option>
          <option value="price_asc">Price: Low to high</option>
          <option value="price_desc">Price: High to low</option>
          <option value="name">Name: A to Z</option>
        </select>
      </div>

      <!-- Skeleton -->
      <div v-if="loading" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-8">
        <div v-for="n in 8" :key="n" class="animate-pulse">
          <div class="aspect-[3/4] bg-neutral-100"></div>
          <div class="h-4 bg-neutral-100 mt-3 w-3/4"></div>
          <div class="h-4 bg-neutral-100 mt-2 w-1/3"></div>
        </div>
      </div>

      <!-- Load error -->
      <div
        v-else-if="errorMessage"
        class="border border-red-200 bg-red-50 p-5 text-sm text-red-700 flex items-center justify-between gap-4"
      >
        <span>{{ errorMessage }}</span>
        <button
          @click="fetchProducts()"
          class="px-3 py-1.5 bg-white border border-red-200 font-medium hover:bg-red-100 transition"
        >
          Try again
        </button>
      </div>

      <!-- Grid -->
      <div
        v-else-if="filteredProducts.length > 0"
        class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-8"
      >
        <article v-for="product in filteredProducts" :key="product._id || product.id" class="group">
          <div class="relative aspect-[3/4] bg-neutral-100 overflow-hidden">
            <img
              v-if="product.image"
              :src="product.image"
              :alt="product.name"
              class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
            />
            <div v-else class="w-full h-full flex items-center justify-center text-neutral-300">
              <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                />
              </svg>
            </div>

            <span
              v-if="product.stock <= 0"
              class="absolute top-2 left-2 bg-neutral-900 text-white text-xs font-semibold px-2.5 py-1"
              >Sold out</span
            >
            <span
              v-else-if="product.stock <= 5"
              class="absolute top-2 left-2 bg-red-500 text-white text-xs font-semibold px-2.5 py-1"
              >Only {{ product.stock }} left</span
            >

            <button
              @click="addToCart(product)"
              :disabled="product.stock <= 0 || addingId === (product._id || product.id)"
              class="absolute inset-x-0 bottom-0 bg-neutral-900 text-white text-sm font-semibold py-3 transition sm:translate-y-full sm:group-hover:translate-y-0 disabled:bg-neutral-300 disabled:text-neutral-500 disabled:cursor-not-allowed"
            >
              {{
                product.stock <= 0
                  ? 'Sold out'
                  : addingId === (product._id || product.id)
                    ? 'Adding...'
                    : 'Add to cart'
              }}
            </button>
          </div>

          <div class="pt-3">
            <p v-if="categoryNameOf(product)" class="text-xs text-neutral-500">
              {{ categoryNameOf(product) }}
            </p>
            <h3 class="text-[15px] font-medium line-clamp-1">{{ product.name }}</h3>
            <p class="text-xs text-neutral-500 mt-1 line-clamp-2 min-h-8">
              {{ product.description || 'No description available' }}
            </p>
            <p class="text-base font-bold mt-1.5">${{ Number(product.price).toFixed(2) }}</p>
          </div>
        </article>
      </div>

      <!-- Empty -->
      <div v-else class="text-center py-20 border border-neutral-200">
        <p class="font-semibold">No products found</p>
        <p class="text-sm text-neutral-500 mt-1">Try a different search or category.</p>
        <button
          @click="resetFilters"
          class="mt-4 px-5 py-2 bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-700 transition"
        >
          Clear filters
        </button>
      </div>
    </main>

    <footer class="border-t border-neutral-200 py-8 text-center text-xs text-neutral-500">
      SHOPHUB. Delivery across Cambodia. Pay with cash, card or KHQR.
    </footer>

    <!-- Toasts -->
    <div
      class="fixed bottom-4 left-1/2 -translate-x-1/2 sm:left-auto sm:right-4 sm:translate-x-0 z-[80] space-y-2 w-[calc(100%-2rem)] sm:w-80"
    >
      <div
        v-if="successMessage"
        role="status"
        class="bg-neutral-900 text-white text-sm px-4 py-3 shadow-lg"
      >
        {{ successMessage }}
      </div>
      <div v-if="toastError" role="alert" class="bg-red-600 text-white text-sm px-4 py-3 shadow-lg">
        {{ toastError }}
      </div>
    </div>

    <!-- ============ CART DRAWER ============ -->
    <div v-if="isCartOpen" class="fixed inset-0 z-50">
      <div class="absolute inset-0 bg-black/50" @click="isCartOpen = false"></div>

      <aside class="absolute inset-y-0 right-0 w-full max-w-md bg-white shadow-2xl flex flex-col">
        <div class="px-5 py-4 border-b border-neutral-200 flex items-center justify-between">
          <h2 class="text-lg font-extrabold">
            Shopping bag <span class="text-neutral-400 font-medium">({{ cartTotalItems }})</span>
          </h2>
          <button
            @click="isCartOpen = false"
            aria-label="Close cart"
            class="h-9 w-9 rounded-full hover:bg-neutral-100 flex items-center justify-center"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>

        <div
          v-if="cartItems.length > 0"
          class="px-5 py-3 bg-neutral-50 border-b border-neutral-200"
        >
          <p class="text-xs font-medium">
            <template v-if="amountToFreeShipping > 0"
              >Add ${{ amountToFreeShipping.toFixed(2) }} more for free delivery</template
            >
            <template v-else>You've unlocked free delivery</template>
          </p>
          <div class="mt-2 h-1 bg-neutral-200">
            <div
              class="h-full bg-neutral-900 transition-all"
              :style="{ width: shippingProgress + '%' }"
            ></div>
          </div>
        </div>

        <div class="flex-1 overflow-y-auto px-5">
          <div
            v-if="cartItems.length === 0"
            class="h-full flex flex-col items-center justify-center text-center text-neutral-500"
          >
            <p class="font-semibold text-neutral-900">Your bag is empty</p>
            <p class="text-sm mt-1">Items you add will show up here.</p>
            <button
              @click="isCartOpen = false"
              class="mt-4 px-5 py-2.5 bg-neutral-900 text-white text-sm font-semibold hover:bg-neutral-700 transition"
            >
              Continue shopping
            </button>
          </div>

          <ul v-else class="divide-y divide-neutral-100">
            <li v-for="item in cartItems" :key="item.product_id" class="py-4 flex gap-3">
              <div
                class="h-24 w-[72px] bg-neutral-100 overflow-hidden shrink-0 flex items-center justify-center"
              >
                <img
                  v-if="item.image"
                  :src="item.image"
                  :alt="item.name"
                  class="w-full h-full object-cover"
                />
                <span v-else class="text-[10px] text-neutral-400">No image</span>
              </div>
              <div class="flex-1 min-w-0 flex flex-col justify-between">
                <div>
                  <div class="flex justify-between gap-2">
                    <h4 class="text-sm font-semibold line-clamp-2">{{ item.name }}</h4>
                    <button
                      @click="removeFromCart(item)"
                      aria-label="Remove item"
                      class="text-neutral-400 hover:text-red-600 shrink-0"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"
                        />
                      </svg>
                    </button>
                  </div>
                  <p class="text-xs text-neutral-500 mt-0.5 line-clamp-2">
                    {{ descriptionFor(item) }}
                  </p>
                </div>
                <div class="flex items-center justify-between">
                  <div class="flex items-center border border-neutral-300">
                    <button
                      @click="updateQuantity(item, -1)"
                      class="h-8 w-8 hover:bg-neutral-100"
                      aria-label="Decrease quantity"
                    >
                      −
                    </button>
                    <span class="w-8 text-center text-sm font-semibold">{{ item.quantity }}</span>
                    <button
                      @click="updateQuantity(item, 1)"
                      :disabled="item.quantity >= stockFor(item.product_id)"
                      class="h-8 w-8 hover:bg-neutral-100 disabled:opacity-40"
                      aria-label="Increase quantity"
                    >
                      +
                    </button>
                  </div>
                  <span class="text-sm font-bold"
                    >${{ (item.price * item.quantity).toFixed(2) }}</span
                  >
                </div>
              </div>
            </li>
          </ul>
        </div>

        <div v-if="cartItems.length > 0" class="px-5 py-4 border-t border-neutral-200 space-y-3">
          <div class="flex justify-between text-base font-bold">
            <span>Total</span><span>${{ cartTotalPrice.toFixed(2) }}</span>
          </div>
          <button
            @click="checkoutOpen = true"
            class="w-full py-3.5 bg-neutral-900 hover:bg-neutral-700 text-white font-semibold transition"
          >
            CHECKOUT
          </button>
          <button
            @click="clearCart"
            class="w-full text-sm text-neutral-500 hover:text-red-600 transition"
          >
            Clear bag
          </button>
        </div>
      </aside>
    </div>

    <!-- ============ CHECKOUT MODAL ============ -->
    <div
      v-if="checkoutOpen"
      class="fixed inset-0 z-[55] flex items-end sm:items-center justify-center sm:p-4"
    >
      <div class="absolute inset-0 bg-black/60" @click="checkoutOpen = false"></div>

      <div class="relative w-full sm:max-w-lg bg-white shadow-2xl max-h-[92vh] flex flex-col">
        <div class="px-6 py-4 border-b border-neutral-200 flex items-center justify-between">
          <h3 class="text-lg font-extrabold">Checkout</h3>
          <button
            @click="checkoutOpen = false"
            aria-label="Close"
            class="h-9 w-9 rounded-full hover:bg-neutral-100 flex items-center justify-center"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>

        <form @submit.prevent="checkout" class="overflow-y-auto px-6 py-5 space-y-5">
          <div class="space-y-3">
            <h4 class="text-sm font-bold">Delivery details</h4>
            <div>
              <label class="mb-1 block text-sm text-neutral-600">Street address</label>
              <input
                v-model="shippingAddress.street"
                type="text"
                required
                placeholder="123 Street 51"
                class="block w-full border border-neutral-300 px-3.5 py-2.5 text-sm placeholder-neutral-400 focus:border-neutral-900 focus:outline-none"
              />
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="mb-1 block text-sm text-neutral-600">City</label>
                <input
                  v-model="shippingAddress.city"
                  type="text"
                  required
                  placeholder="Phnom Penh"
                  class="block w-full border border-neutral-300 px-3.5 py-2.5 text-sm placeholder-neutral-400 focus:border-neutral-900 focus:outline-none"
                />
              </div>
              <div>
                <label class="mb-1 block text-sm text-neutral-600">Phone</label>
                <input
                  v-model="shippingAddress.phone"
                  type="tel"
                  required
                  placeholder="012 345 678"
                  class="block w-full border border-neutral-300 px-3.5 py-2.5 text-sm placeholder-neutral-400 focus:border-neutral-900 focus:outline-none"
                />
              </div>
            </div>
          </div>

          <div>
            <h4 class="text-sm font-bold mb-3">Payment method</h4>
            <div class="space-y-2">
              <label
                v-for="opt in paymentOptions"
                :key="opt.value"
                :class="
                  paymentMethod === opt.value
                    ? 'border-neutral-900 ring-1 ring-neutral-900'
                    : 'border-neutral-200 hover:border-neutral-400'
                "
                class="flex items-center gap-3 border px-4 py-3 cursor-pointer transition"
              >
                <input
                  v-model="paymentMethod"
                  type="radio"
                  :value="opt.value"
                  class="accent-neutral-900"
                />
                <span>
                  <span class="block text-sm font-medium">{{ opt.label }}</span>
                  <span class="block text-xs text-neutral-500">{{ opt.hint }}</span>
                </span>
              </label>
            </div>
          </div>

          <div class="bg-neutral-50 p-4 text-sm space-y-1.5">
            <div class="flex justify-between text-neutral-500">
              <span>Items ({{ cartTotalItems }})</span><span>${{ cartTotalPrice.toFixed(2) }}</span>
            </div>
            <div
              class="flex justify-between font-bold text-base pt-1.5 border-t border-neutral-200"
            >
              <span>Total</span><span>${{ cartTotalPrice.toFixed(2) }}</span>
            </div>
          </div>

          <button
            type="submit"
            :disabled="isCheckoutSubmitting"
            class="w-full inline-flex items-center justify-center gap-2 bg-neutral-900 py-3.5 text-sm font-semibold text-white hover:bg-neutral-700 transition disabled:opacity-60"
          >
            <svg
              v-if="isCheckoutSubmitting"
              class="h-4 w-4 animate-spin"
              viewBox="0 0 24 24"
              fill="none"
            >
              <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
              />
              <path
                class="opacity-90"
                fill="currentColor"
                d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"
              />
            </svg>
            {{ isCheckoutSubmitting ? 'Placing order...' : 'PLACE ORDER' }}
          </button>
        </form>
      </div>
    </div>

    <!-- ============ INVOICE MODAL ============ -->
    <Teleport to="body">
      <div
        v-if="invoiceOpen && invoice"
        class="invoice-root fixed inset-0 z-[70] flex items-end sm:items-center justify-center sm:p-4"
      >
        <div class="absolute inset-0 bg-black/60 no-print" @click="invoiceOpen = false"></div>

        <div
          id="invoice-print"
          class="relative w-full sm:max-w-xl bg-white shadow-2xl max-h-[94vh] overflow-y-auto"
        >
          <!-- Success header -->
          <div class="px-6 pt-8 pb-6 text-center border-b border-neutral-200">
            <div
              class="mx-auto h-14 w-14 rounded-full bg-emerald-50 flex items-center justify-center no-print"
            >
              <svg
                class="w-7 h-7 text-emerald-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2.5"
                  d="M5 13l4 4L19 7"
                />
              </svg>
            </div>
            <h3 class="mt-3 text-xl font-extrabold">Thank you for your order!</h3>
            <p class="text-sm text-neutral-500 mt-1">Your order has been placed successfully.</p>
          </div>

          <div class="px-6 py-5 space-y-5">
            <!-- Invoice meta -->
            <div class="flex items-start justify-between gap-4">
              <div>
                <p class="text-xs uppercase tracking-wider text-neutral-400">Invoice</p>
                <p class="text-sm font-bold break-all">#{{ invoice.number }}</p>
              </div>
              <div class="text-right">
                <p class="text-xs uppercase tracking-wider text-neutral-400">Date</p>
                <p class="text-sm font-medium">{{ formatInvoiceDate(invoice.date) }}</p>
              </div>
            </div>

            <!-- Delivery + payment -->
            <div class="grid grid-cols-2 gap-4 bg-neutral-50 p-4 text-sm">
              <div>
                <p class="text-xs uppercase tracking-wider text-neutral-400 mb-1">Deliver to</p>
                <p class="font-medium">{{ invoice.address.street }}</p>
                <p class="text-neutral-600">{{ invoice.address.city }}</p>
                <p class="text-neutral-600">{{ invoice.address.phone }}</p>
              </div>
              <div>
                <p class="text-xs uppercase tracking-wider text-neutral-400 mb-1">Payment</p>
                <p class="font-medium">{{ paymentLabel(invoice.payment) }}</p>
              </div>
            </div>

            <!-- Items -->
            <div>
              <div
                class="grid grid-cols-12 gap-2 text-xs uppercase tracking-wider text-neutral-400 pb-2 border-b border-neutral-200"
              >
                <span class="col-span-6">Item</span>
                <span class="col-span-2 text-center">Qty</span>
                <span class="col-span-2 text-right">Price</span>
                <span class="col-span-2 text-right">Subtotal</span>
              </div>

              <ul class="divide-y divide-neutral-100">
                <li
                  v-for="item in invoice.items"
                  :key="item.product_id"
                  class="grid grid-cols-12 gap-2 items-center py-3 text-sm"
                >
                  <div class="col-span-6 flex items-center gap-3 min-w-0">
                    <div class="h-12 w-10 bg-neutral-100 overflow-hidden shrink-0">
                      <img
                        v-if="item.image"
                        :src="item.image"
                        :alt="item.name"
                        class="w-full h-full object-cover"
                      />
                    </div>
                    <span class="font-medium line-clamp-2">{{ item.name }}</span>
                  </div>
                  <span class="col-span-2 text-center">{{ item.quantity }}</span>
                  <span class="col-span-2 text-right text-neutral-600">
                    ${{ Number(item.price).toFixed(2) }}
                  </span>
                  <span class="col-span-2 text-right font-semibold">
                    ${{ (item.price * item.quantity).toFixed(2) }}
                  </span>
                </li>
              </ul>
            </div>

            <!-- Totals -->
            <div class="border-t border-neutral-200 pt-4 space-y-1.5 text-sm">
              <div class="flex justify-between text-neutral-500">
                <span>Items ({{ invoice.totalItems }})</span>
                <span>${{ invoice.total.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between text-neutral-500">
                <span>Delivery</span>
                <span>{{
                  invoice.total >= FREE_SHIPPING_THRESHOLD ? 'Free' : 'Calculated on delivery'
                }}</span>
              </div>
              <div
                class="flex justify-between text-lg font-extrabold pt-2 border-t border-neutral-200"
              >
                <span>Total</span>
                <span>${{ invoice.total.toFixed(2) }}</span>
              </div>
            </div>

            <p class="text-center text-xs text-neutral-400">
              Thank you for shopping with MAY-ELECTRIC-SHOP
            </p>
          </div>

          <!-- Actions -->
          <div class="px-6 pb-6 flex gap-3 no-print">
            <button
              @click="printInvoice"
              class="flex-1 py-3 border border-neutral-900 text-sm font-semibold hover:bg-neutral-100 transition"
            >
              Print / Save PDF
            </button>
            <button
              @click="invoiceOpen = false"
              class="flex-1 py-3 bg-neutral-900 text-white text-sm font-semibold hover:bg-neutral-700 transition"
            >
              Continue shopping
            </button>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRouter } from 'vue-router'
import api from '../../api/axios'

const router = useRouter()

// ---------- State ----------
const user = ref({})
const products = ref([])
const categoryList = ref([]) // loaded from GET /api/categories
const categoriesLoading = ref(true)
const cartItems = ref([])
const searchQuery = ref('')
const activeCategory = ref('All')
const activeTab = ref('')
const onlyLowStock = ref(false)
const sortBy = ref('default')
const loading = ref(true)
const errorMessage = ref('')
const successMessage = ref('')
const toastError = ref('')
const addingId = ref(null)
const userMenuOpen = ref(false)
const isCartOpen = ref(false)
const checkoutOpen = ref(false)
const isCheckoutSubmitting = ref(false)
const productsSection = ref(null)

// Invoice
const invoiceOpen = ref(false)
const invoice = ref(null)

const FREE_SHIPPING_THRESHOLD = 50

// Row 1 top tabs. Empty for now so the nav renders nothing.
// Fill this (or load it from the backend) if you want tabs there.
const topTabs = ref([])

const shippingAddress = reactive({ street: '', city: '', phone: '' })
const paymentMethod = ref('cash_on_delivery')
const paymentOptions = [
  { value: 'cash_on_delivery', label: 'Cash on delivery', hint: 'Pay when your order arrives' },
  { value: 'card', label: 'Card', hint: 'Visa or Mastercard' },
  { value: 'khqr', label: 'KHQR', hint: 'Scan with any Cambodian banking app' },
]

const paymentLabel = (value) => paymentOptions.find((o) => o.value === value)?.label || value

const formatInvoiceDate = (d) =>
  new Date(d).toLocaleString('en-GB', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })

const printInvoice = () => window.print()

// ---------- Banner carousel ----------
// Put your own images in /public/banners/ and set `image` (e.g. '/banners/1.jpg').
// If `image` is empty, the gradient background is shown instead.
const banners = [
  {
    image: 'https://i.pinimg.com/1200x/fb/d7/90/fbd7900bb055dd65d12949022fca5617.jpg',
    title: 'New Season',
    subtitle: 'Fresh styles just arrived',
    bg: 'from-stone-600 to-stone-400',
  },
  {
    image: 'https://i.pinimg.com/1200x/14/2a/8b/142a8be8c5b39411f9e50d626397fe25.jpg',
    title: 'Weekend Sale',
    subtitle: 'Up to 50% off selected items',
    bg: 'from-rose-700 to-rose-400',
  },
  {
    image: 'https://i.pinimg.com/736x/b9/7e/64/b97e643a5bcafb8ffd5add7ccd08daf9.jpg',
    title: 'Everyday Essentials',
    subtitle: 'Simple pieces you will wear on repeat',
    bg: 'from-slate-700 to-slate-400',
  },
  {
    image: 'https://i.pinimg.com/736x/a2/0c/16/a20c16e3fb493b3d5b37113392a7c6e1.jpg',
    title: 'Free Delivery',
    subtitle: 'On orders over $50 in Phnom Penh',
    bg: 'from-emerald-800 to-emerald-500',
  },
]
const currentSlide = ref(0)
let sliderTimer = null

const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % banners.length
}
const prevSlide = () => {
  currentSlide.value = (currentSlide.value - 1 + banners.length) % banners.length
}
const goToSlide = (i) => {
  currentSlide.value = i
}
const startSlider = () => {
  pauseSlider()
  sliderTimer = setInterval(nextSlide, 5000)
}
const pauseSlider = () => {
  if (sliderTimer) clearInterval(sliderTimer)
  sliderTimer = null
}

const scrollToProducts = () => {
  productsSection.value?.scrollIntoView({ behavior: 'smooth', block: 'start' })
}

// ---------- Toasts ----------
const showSuccess = (msg) => {
  successMessage.value = msg
  setTimeout(() => {
    successMessage.value = ''
  }, 3000)
}
const showError = (msg) => {
  toastError.value = msg
  setTimeout(() => {
    toastError.value = ''
  }, 4000)
}

// ---------- Lifecycle ----------
onMounted(async () => {
  startSlider()

  const storedUser = localStorage.getItem('user')
  if (storedUser) {
    try {
      user.value = JSON.parse(storedUser)
    } catch (e) {
      console.error('Failed to parse user session', e)
    }
  }

  // Load in parallel so the category menu doesn't wait on products
  await Promise.all([fetchCategories(), fetchProducts(), fetchCart()])
})

onBeforeUnmount(pauseSlider)

// ---------- API ----------
// GET /api/categories  ->  { success, data: [{ _id, name, slug, products_count }] }
const fetchCategories = async () => {
  categoriesLoading.value = true
  try {
    const response = await api.get('/categories')
    categoryList.value = response.data.data || []
  } catch (err) {
    console.error('Failed to load categories:', err)
    categoryList.value = []
  } finally {
    categoriesLoading.value = false
  }
}

// GET /api/products
const fetchProducts = async (silent = false) => {
  if (!silent) loading.value = true
  errorMessage.value = ''
  try {
    const response = await api.get('/products')
    products.value = response.data
  } catch (err) {
    errorMessage.value = err.response?.data?.message || err.message || 'Could not load products.'
  } finally {
    loading.value = false
  }
}

// GET /api/cart
const fetchCart = async () => {
  try {
    const response = await api.get('/cart')
    const payload = response.data.data || response.data
    cartItems.value = payload.items || []
  } catch (err) {
    if (err.response?.status !== 404) console.error('Failed to load cart:', err)
    cartItems.value = []
  }
}

const stockFor = (productId) => {
  const product = products.value.find((p) => (p._id || p.id) === productId)
  return product?.stock ?? 0
}

// Cart items from the API don't store a description, so read it from the product list
const descriptionFor = (item) => {
  if (item.description) return item.description
  const product = products.value.find((p) => (p._id || p.id) === item.product_id)
  return product?.description || 'No description available'
}

// ---------- Categories ----------
// Menu = "All" + every category name returned by the backend.
// Hide empty categories by adding: .filter((c) => c.products_count > 0)
const categories = computed(() => ['All', ...categoryList.value.map((c) => c.name)])

// Get a product's category NAME, whichever way the backend stores it:
//  - category: "Phones"                  (plain name)
//  - category: { name: "Phones" }        (populated object)
//  - category_id: "abc123"               (reference, looked up in categoryList)
const categoryNameOf = (product) => {
  if (!product) return ''
  if (typeof product.category === 'string' && product.category) return product.category
  if (product.category && typeof product.category === 'object') return product.category.name || ''
  if (product.category_id) {
    const match = categoryList.value.find((c) => (c._id || c.id) === product.category_id)
    return match?.name || ''
  }
  return ''
}

const selectCategory = (cat) => {
  activeCategory.value = cat
  scrollToProducts()
}

// ---------- Filters ----------
const filteredProducts = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()

  let list = products.value.filter((p) => {
    const categoryName = categoryNameOf(p)
    const matchesCategory = activeCategory.value === 'All' || categoryName === activeCategory.value
    const matchesLowStock = !onlyLowStock.value || (p.stock > 0 && p.stock <= 5)
    const matchesQuery =
      !query ||
      p.name?.toLowerCase().includes(query) ||
      p.description?.toLowerCase().includes(query) ||
      categoryName.toLowerCase().includes(query)
    return matchesCategory && matchesLowStock && matchesQuery
  })

  if (sortBy.value === 'price_asc') list = [...list].sort((a, b) => a.price - b.price)
  else if (sortBy.value === 'price_desc') list = [...list].sort((a, b) => b.price - a.price)
  else if (sortBy.value === 'name')
    list = [...list].sort((a, b) => (a.name || '').localeCompare(b.name || ''))

  return list
})

const resetFilters = () => {
  searchQuery.value = ''
  activeCategory.value = 'All'
  onlyLowStock.value = false
  sortBy.value = 'default'
}

// ---------- Cart computeds ----------
const cartTotalItems = computed(() => cartItems.value.reduce((sum, i) => sum + i.quantity, 0))
const cartTotalPrice = computed(() =>
  cartItems.value.reduce((sum, i) => sum + i.price * i.quantity, 0),
)
const amountToFreeShipping = computed(() =>
  Math.max(0, FREE_SHIPPING_THRESHOLD - cartTotalPrice.value),
)
const shippingProgress = computed(() =>
  Math.min(100, (cartTotalPrice.value / FREE_SHIPPING_THRESHOLD) * 100),
)

// ---------- Cart actions ----------
// POST /api/cart
const addToCart = async (product) => {
  const productId = product._id || product.id
  const existing = cartItems.value.find((i) => i.product_id === productId)
  const newQty = (existing ? existing.quantity : 0) + 1

  if (newQty > product.stock) {
    showError(`Only ${product.stock} in stock.`)
    return
  }

  addingId.value = productId
  try {
    const response = await api.post('/cart', { product_id: productId, quantity: 1 })
    cartItems.value = response.data.data.items || []
    showSuccess(`${product.name} added to bag`)
  } catch (err) {
    showError(err.response?.data?.message || 'Failed to add item to cart.')
  } finally {
    addingId.value = null
  }
}

// PUT /api/cart
const updateQuantity = async (item, delta) => {
  const newQty = item.quantity + delta
  if (newQty <= 0) return removeFromCart(item)
  if (newQty > stockFor(item.product_id)) return

  try {
    const response = await api.put('/cart', { product_id: item.product_id, quantity: newQty })
    cartItems.value = response.data.data.items || []
  } catch (err) {
    showError(err.response?.data?.message || 'Failed to update cart.')
  }
}

// DELETE /api/cart/item/{productId}
const removeFromCart = async (item) => {
  try {
    await api.delete(`/cart/item/${item.product_id}`)
    cartItems.value = cartItems.value.filter((i) => i.product_id !== item.product_id)
    showSuccess('Item removed')
  } catch (err) {
    showError(err.response?.data?.message || 'Failed to remove item.')
  }
}

// DELETE /api/cart
const clearCart = async () => {
  if (!confirm('Remove all items from your bag?')) return
  try {
    await api.delete('/cart')
    cartItems.value = []
    showSuccess('Bag cleared')
  } catch (err) {
    showError(err.response?.data?.message || 'Failed to clear cart.')
  }
}

// POST /api/orders/checkout
const checkout = async () => {
  if (cartItems.value.length === 0) return
  isCheckoutSubmitting.value = true

  try {
    const response = await api.post('/orders/checkout', {
      shipping_address: shippingAddress,
      payment_method: paymentMethod.value,
    })

    // ---- snapshot invoice BEFORE clearing anything ----
    const order = response.data?.order || response.data?.data || {}
    invoice.value = {
      number:
        order.order_number || order._id || order.id || `INV-${Date.now().toString().slice(-8)}`,
      date: new Date(),
      items: cartItems.value.map((i) => ({ ...i })),
      totalItems: cartTotalItems.value,
      total: cartTotalPrice.value,
      address: { ...shippingAddress },
      payment: paymentMethod.value,
    }

    cartItems.value = []
    checkoutOpen.value = false
    isCartOpen.value = false
    shippingAddress.street = ''
    shippingAddress.city = ''
    shippingAddress.phone = ''
    paymentMethod.value = 'cash_on_delivery'

    invoiceOpen.value = true
    showSuccess(response.data.message || 'Order placed successfully!')
    fetchProducts(true)
  } catch (err) {
    showError(err.response?.data?.message || 'Failed to place order.')
  } finally {
    isCheckoutSubmitting.value = false
  }
}

// POST /api/logout
const handleLogout = async () => {
  try {
    await api.post('/logout')
  } catch (err) {
    console.error('Logout error:', err)
  } finally {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user')
    router.push({ name: 'Login' })
  }
}
</script>

<!-- Not scoped: print rules must target elements outside this component's scope -->
<style>
@media print {
  @page {
    size: A4;
    margin: 12mm;
  }

  /* remove the whole app from the printout (no blank pages) */
  body > *:not(.invoice-root) {
    display: none !important;
  }

  .invoice-root {
    position: static !important;
    display: block !important;
    padding: 0 !important;
  }

  #invoice-print {
    position: static !important;
    width: 100% !important;
    max-width: 100% !important;
    max-height: none !important;
    overflow: visible !important;
    box-shadow: none !important;
    break-inside: avoid;
  }

  .no-print {
    display: none !important;
  }
}
</style>

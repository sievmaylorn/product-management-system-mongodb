import { createRouter, createWebHistory } from 'vue-router'

// Auth Components
import LoginView from '../components/Auth/LoginView.vue'
import RegisterView from '../components/Auth/RegisterView.vue'

// Admin Components
import AdminDashboard from '../components/Admin/AdminDashboard.vue'
import AddProduct from '../components/Admin/AddProduct.vue'
import AdminProfile from '../components/Admin/AdminProfile.vue'
import UserManagement from '../components/Admin/UserManagement.vue'
import CheckoutManagement from '../components/Admin/CheckoutManagement.vue'
import CartManagement from '../components/Admin/CartManagement.vue'

// User Component
import UserPage from '../components/User/ShopPage.vue'
import UserProfile from '../components/User/UserProfile.vue'

const routes = [
  {
    path: '/',
    redirect: '/login'
  },
  {
    path: '/login',
    name: 'Login',
    component: LoginView,
    meta: { requiresGuest: true }
  },
  {
    path: '/register',
    name: 'Register',
    component: RegisterView,
    meta: { requiresGuest: true }
  },
  // ------User page------
  {
    path: '/userpage',
    name: 'UserHome',
    component: UserPage,
    meta: { requiresAuth: true }
  },
  // ------User page------
  {
    path: '/admin/dashboard',
    name: 'Dashboard',
    component: AdminDashboard,
    meta: { requiresAuth: true, requiresAdmin: true }
  },
  {
    path: '/admin/add-product',
    name: 'AddProduct',
    component: AddProduct,
    meta: { requiresAuth: true, requiresAdmin: true }
  },
   {
    path: '/admin/user-management',
    name: 'UserManagement',
    component: UserManagement,
    meta: { requiresAuth: true, requiresAdmin: true }
  },
  // 
  {
    path: '/admin/cart-management',
    name: 'CartManagement',
    component: CartManagement,
    meta: { requiresAuth: true, requiresAdmin: true }
  },
  // 
  {
    path: '/admin/checkout-management',
    name: 'Checkout Management',
    component: CheckoutManagement,
    meta: { requiresAuth: true, requiresAdmin: true }
  },
 
  {
    path: '/admin/profile',
    name: 'AdminProfile',
    component: AdminProfile,
    meta: { requiresAuth: true, requiresAdmin: true }
  },

  // User profile page : 
  {
  path: '/user/profile',
  name: 'UserProfile',
  component: UserProfile,
  meta: { requiresAuth: true }
},
  {
    path: '/:pathMatch(.*)*',
    redirect: '/'
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to) => {
  const token = localStorage.getItem('auth_token')
  let user = null

  try {
    const storedUser = localStorage.getItem('user')
    user = storedUser ? JSON.parse(storedUser) : null
  } catch (e) {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user')
  }

  const isAuthenticated = !!token && !!user

  // 1. Guest visiting auth-required routes -> redirect to Login
  if (to.meta.requiresAuth && !isAuthenticated) {
    return { name: 'Login' }
  }

  // 2. Logged-in user visiting guest-only routes (Login / Register)
  if (to.meta.requiresGuest && isAuthenticated) {
    if (user.role === 'admin') {
      return { name: 'Dashboard' }
    }
    return { name: 'UserHome' }
  }

  // 3. Regular user visiting admin-only routes -> redirect to UserHome
  if (to.meta.requiresAdmin && user?.role !== 'admin') {
    return { name: 'UserHome' }
  }

  return true
})

// Catch component loading errors
router.onError((error) => {
  console.error('Router execution error:', error)
})

export default router
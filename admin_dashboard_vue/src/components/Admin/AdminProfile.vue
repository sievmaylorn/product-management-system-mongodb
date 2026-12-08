<template>
  <div class="max-w-2xl mx-auto my-8 p-6 bg-white rounded-xl shadow-md font-sans">
    
    <!-- Header -->
    <div class="border-b pb-4 mb-6 flex justify-between items-center">
      <div>
        <h2 class="text-2xl font-bold text-gray-800">Admin Profile</h2>
        <p class="text-sm text-gray-500">Manage your account credentials & details</p>
      </div>
      <button 
        @click="handleLogout" 
        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm font-medium transition"
      >
        Logout
      </button>
    </div>

    <!-- Alert Notifications -->
    <div v-if="successMessage" class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg text-sm">
      {{ successMessage }}
    </div>
    <div v-if="errorMessage" class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
      {{ errorMessage }}
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-8 text-gray-500">
      Loading profile details...
    </div>

    <!-- Form Section -->
    <form v-else @submit.prevent="updateProfile" class="space-y-5">
      
      <!-- Role Badge -->
      <div class="flex items-center space-x-2">
        <span class="text-sm text-gray-600 font-medium">Role:</span>
        <span class="px-2.5 py-0.5 text-xs font-semibold uppercase rounded-full bg-indigo-100 text-indigo-800">
          {{ user.role || 'user' }}
        </span>
      </div>

      <!-- User ID (Read-only) -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">User ID / MongoDB ID</label>
        <input 
          type="text" 
          :value="user.id || user._id" 
          disabled 
          class="w-full px-3 py-2 bg-gray-100 border border-gray-300 rounded-lg text-gray-500 text-sm cursor-not-allowed"
        />
      </div>

      <!-- Name Field -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
        <input 
          v-model="user.name" 
          type="text" 
          required 
          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm"
          placeholder="Enter name"
        />
      </div>

      <!-- Email Field -->
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
        <input 
          v-model="user.email" 
          type="email" 
          required 
          class="w-full px-3 py-2 border border-gray-300 rounded-lg text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm"
          placeholder="Enter email"
        />
      </div>

      <!-- Submit Button -->
      <div class="pt-2 flex justify-end">
        <button 
          type="submit" 
          :disabled="updating" 
          class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg text-sm shadow-sm transition disabled:opacity-50"
        >
          {{ updating ? 'Saving Changes...' : 'Save Profile' }}
        </button>
      </div>

    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const API_BASE_URL = 'http://localhost:8000/api'; // Replace with your Laravel API base URL

const user = ref({
  id: '',
  _id: '', // for MongoDB compat
  name: '',
  email: '',
  role: ''
});

const loading = ref(true);
const updating = ref(false);
const successMessage = ref('');
const errorMessage = ref('');

// Get Auth Token from LocalStorage
const getToken = () => localStorage.getItem('auth_token');

// Axios or Fetch Request Helper
const fetchWithAuth = async (endpoint, options = {}) => {
  const token = getToken();
  
  const headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
    ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
    ...options.headers
  };

  const response = await fetch(`${API_BASE_URL}${endpoint}`, {
    ...options,
    headers
  });

  if (response.status === 401) {
    // Unauthorized / Expired Token
    localStorage.removeItem('auth_token');
    window.location.href = '/login';
    throw new Error('Unauthorized');
  }

  const data = await response.json();
  if (!response.ok) {
    throw new Error(data.message || 'Something went wrong');
  }

  return data;
};

// 1. Fetch Profile Data on Mount
const fetchProfile = async () => {
  loading.value = true;
  errorMessage.value = '';
  try {
    // GET /api/welcome (Returns currently logged-in user details)
    const data = await fetchWithAuth('/welcome');
    user.value = data.user;
  } catch (err) {
    errorMessage.value = err.message || 'Failed to load profile details.';
  } finally {
    loading.value = false;
  }
};

// 2. Update Profile Data
const updateProfile = async () => {
  updating.value = true;
  successMessage.value = '';
  errorMessage.value = '';

  const userId = user.value.id || user.value._id;

  try {
    // PUT /api/users/{id}
    const data = await fetchWithAuth(`/users/${userId}`, {
      method: 'PUT',
      body: JSON.stringify({
        name: user.value.name,
        email: user.value.email
      })
    });

    successMessage.value = 'Profile updated successfully!';
  } catch (err) {
    errorMessage.value = err.message || 'Failed to update profile.';
  } finally {
    updating.value = false;
  }
};

// 3. Logout
const handleLogout = async () => {
  try {
    // POST /api/logout
    await fetchWithAuth('/logout', { method: 'POST' });
  } catch (err) {
    console.error('Logout error:', err);
  } finally {
    localStorage.removeItem('auth_token');
    window.location.href = '/login';
  }
};

onMounted(() => {
  fetchProfile();
});
</script>
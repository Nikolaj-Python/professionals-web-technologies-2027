import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '../api'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('token') || null)

  const isAuthenticated = computed(() => !!token.value)

  function setToken(newToken) {
    token.value = newToken
    if (newToken) {
      localStorage.setItem('token', newToken)
    } else {
      localStorage.removeItem('token')
    }
  }

  async function login(email, password) {
    const { data } = await api.post('/auth', { email, password })
    setToken(data.token)
    return data
  }

  async function register(payload) {
    const { data } = await api.post('/register', payload)
    return data
  }

  function logout() {
    setToken(null)
  }

  return {
    token,
    isAuthenticated,
    login,
    register,
    logout,
    setToken
  }
})

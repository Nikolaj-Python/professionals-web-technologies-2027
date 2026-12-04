<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()

const form = ref({
  email: '',
  name: '',
  password: '',
  password_confirmation: ''
})
const errors = ref({})
const loading = ref(false)

async function submit() {
  errors.value = {}
  loading.value = true

  try {
    await auth.register(form.value)
    router.push({ name: 'login' })
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors || {}
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="auth-page">
    <form class="auth-card" @submit.prevent="submit">
      <h1>Регистрация</h1>

      <div class="form-group" :class="{ 'has-error': errors.email }">
        <label>E-mail</label>
        <input v-model="form.email" type="email" required>
        <span v-if="errors.email" class="error">{{ errors.email[0] }}</span>
      </div>

      <div class="form-group" :class="{ 'has-error': errors.name }">
        <label>Имя</label>
        <input v-model="form.name" type="text" required>
        <span v-if="errors.name" class="error">{{ errors.name[0] }}</span>
      </div>

      <div class="form-group" :class="{ 'has-error': errors.password }">
        <label>Пароль</label>
        <input v-model="form.password" type="password" required>
        <span v-if="errors.password" class="error">{{ errors.password[0] }}</span>
      </div>

      <div class="form-group">
        <label>Повтор пароля</label>
        <input v-model="form.password_confirmation" type="password" required>
      </div>

      <button type="submit" class="btn" :disabled="loading">
        {{ loading ? 'Регистрация...' : 'Зарегистрироваться' }}
      </button>

      <p class="link">
        Уже есть аккаунт? <router-link to="/login">Войти</router-link>
      </p>
    </form>
  </div>
</template>

<style scoped>
.auth-page { display: flex; justify-content: center; padding: 3rem 1rem; }
.auth-card { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); width: 100%; max-width: 400px; }
h1 { margin-bottom: 1.5rem; text-align: center; }
.form-group { margin-bottom: 1.1rem; }
.form-group label { display: block; margin-bottom: 0.35rem; font-weight: 500; }
.form-group input { width: 100%; padding: 0.7rem 1rem; border: 1px solid #ddd; border-radius: 8px; font-size: 1rem; }
.form-group.has-error input { border-color: #e74c3c; }
.error { color: #e74c3c; font-size: 0.85rem; margin-top: 0.3rem; display: block; }
.btn { width: 100%; padding: 0.8rem; background: #1a5f7a; color: #fff; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; margin-top: 0.5rem; }
.btn:disabled { opacity: 0.7; }
.link { text-align: center; margin-top: 1.25rem; font-size: 0.95rem; }
</style>

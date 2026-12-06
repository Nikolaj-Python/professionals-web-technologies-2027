<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()
const auth = useAuthStore()
const router = useRouter()

const form = ref({ email: '', name: '', password: '' })
const fieldErrors = ref({})
const formError = ref('')
const loading = ref(false)

async function submit() {
  fieldErrors.value = {}
  formError.value = ''
  loading.value = true
  try {
    await auth.register(form.value)
    router.push({ name: 'login' })
  } catch (e) {
    const data = e.response?.data
    if (data?.errors) fieldErrors.value = data.errors
    else formError.value = data?.message || 'Ошибка регистрации'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="card">
    <h1>{{ t('nav.register') }}</h1>
    <p v-if="formError" class="error">{{ formError }}</p>
    <form @submit.prevent="submit">
      <label>
        {{ t('auth.email') }}
        <input v-model="form.email" type="email" required :class="{ invalid: fieldErrors.email }" />
        <span v-if="fieldErrors.email" class="hint">{{ fieldErrors.email[0] }}</span>
      </label>
      <label>
        {{ t('auth.name') }}
        <input v-model="form.name" type="text" />
      </label>
      <label>
        {{ t('auth.password') }}
        <input v-model="form.password" type="password" required :class="{ invalid: fieldErrors.password }" />
        <span v-if="fieldErrors.password" class="hint">{{ fieldErrors.password[0] }}</span>
        <small>мин. 5, a–z, A–Z, спецсимвол # _ - $</small>
      </label>
      <button type="submit" :disabled="loading">{{ t('auth.submitRegister') }}</button>
    </form>
    <p class="foot">Уже есть аккаунт? <router-link to="/login">{{ t('nav.login') }}</router-link></p>
  </div>
</template>

<style scoped>
.card { max-width: 400px; margin: 2rem auto; background: #fff; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
label { display: block; margin-bottom: 1rem; font-size: 0.9rem; }
input { display: block; width: 100%; margin-top: 0.3rem; padding: 0.55rem 0.75rem; border: 1px solid #ccc; border-radius: 6px; }
input.invalid { border-color: #c0392b; background: #fdf2f1; }
.hint, .error { color: #c0392b; font-size: 0.8rem; }
small { display: block; color: #777; margin-top: 0.25rem; }
button { width: 100%; padding: 0.7rem; background: #1a5f7a; color: #fff; border: none; border-radius: 8px; cursor: pointer; }
.foot { margin-top: 1rem; font-size: 0.9rem; text-align: center; }
</style>

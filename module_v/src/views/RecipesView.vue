<script setup>
import { ref, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'
import RecipeCard from '../components/RecipeCard.vue'
import { useAuthStore } from '../stores/auth'
import { useI18n } from 'vue-i18n'

const { t } = useI18n()
const auth = useAuthStore()
const router = useRouter()

const items = ref([])
const loading = ref(false)
const error = ref('')
const page = ref(1)
const lastPage = ref(1)
const sort = ref('newest_desc')
const difficulty = ref('')

async function load() {
  if (!auth.isAuthenticated) {
    error.value = 'Войдите, чтобы видеть рецепты с сервера'
    items.value = []
    return
  }
  loading.value = true
  error.value = ''
  try {
    const { data } = await api.get('/recipes', {
      params: {
        page: page.value,
        per_page: 5,
        sort: sort.value,
        difficulty: difficulty.value || undefined,
      },
    })
    items.value = data.data || data
    lastPage.value = data.last_page || 1
  } catch (e) {
    error.value = e.response?.data?.message || 'Ошибка загрузки'
  } finally {
    loading.value = false
  }
}

onMounted(load)
watch([page, sort, difficulty], load)
</script>

<template>
  <div>
    <div class="toolbar">
      <h1>{{ t('nav.recipes') }}</h1>
      <div class="filters">
        <select v-model="sort">
          <option value="newest_desc">Сначала новые</option>
          <option value="newest_asc">Сначала старые</option>
          <option value="time_asc">Время ↑</option>
          <option value="time_desc">Время ↓</option>
        </select>
        <select v-model="difficulty">
          <option value="">Сложность</option>
          <option value="легко">Легко</option>
          <option value="средне">Средне</option>
          <option value="сложно">Сложно</option>
        </select>
      </div>
    </div>

    <p v-if="!auth.isAuthenticated" class="hint">
      <router-link to="/login">Войдите</router-link>, чтобы загрузить каталог.
    </p>
    <p v-if="loading">{{ t('app.loading') }}</p>
    <p v-if="error" class="error">{{ error }}</p>

    <div class="grid">
      <RecipeCard v-for="r in items" :key="r.id" :recipe="r" />
    </div>

    <div v-if="lastPage > 1" class="pager">
      <button :disabled="page <= 1" @click="page--">←</button>
      <span>{{ page }} / {{ lastPage }}</span>
      <button :disabled="page >= lastPage" @click="page++">→</button>
    </div>
  </div>
</template>

<style scoped>
.toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
.filters { display: flex; gap: 0.5rem; }
select { padding: 0.4rem 0.6rem; border-radius: 6px; border: 1px solid #ccc; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem; }
.error { color: #c0392b; }
.hint { background: #eef6fa; padding: 0.75rem 1rem; border-radius: 8px; }
.pager { display: flex; gap: 1rem; align-items: center; margin-top: 1.25rem; }
button { padding: 0.35rem 0.75rem; cursor: pointer; }
</style>

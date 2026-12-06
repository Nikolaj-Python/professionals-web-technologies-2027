<script setup>
import { ref, onMounted } from 'vue'
import api from '../api'
import RecipeCard from '../components/RecipeCard.vue'

const items = ref([])
const loading = ref(true)
const error = ref('')

async function load() {
  loading.value = true
  try {
    const { data } = await api.get('/favorites')
    items.value = data
  } catch (e) {
    error.value = e.response?.data?.message || 'Ошибка'
  } finally {
    loading.value = false
  }
}

async function remove(id) {
  await api.delete(`/favorites/${id}`)
  items.value = items.value.filter((r) => r.id !== id)
}

onMounted(load)
</script>

<template>
  <div>
    <h1>Избранное</h1>
    <p v-if="loading">Загрузка...</p>
    <p v-if="error" class="error">{{ error }}</p>
    <div class="grid">
      <div v-for="r in items" :key="r.id" class="wrap">
        <RecipeCard :recipe="r" />
        <button class="rm" @click="remove(r.id)">Убрать</button>
      </div>
    </div>
    <p v-if="!loading && !items.length">Пока пусто</p>
  </div>
</template>

<style scoped>
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem; }
.wrap { position: relative; }
.rm {
  margin-top: 0.5rem; width: 100%;
  background: #c0392b; color: #fff; border: none; padding: 0.4rem; border-radius: 6px; cursor: pointer;
}
.error { color: #c0392b; }
</style>

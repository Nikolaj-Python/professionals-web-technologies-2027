<script setup>
import { ref, onMounted, watch } from 'vue'
import api from '../api'
import RecipeCard from '../components/RecipeCard.vue'

const recipes = ref([])
const loading = ref(true)
const sort = ref('newest_desc')

const sortOptions = [
  { value: 'newest_desc', label: 'Сначала новые' },
  { value: 'newest_asc', label: 'Сначала старые' },
  { value: 'time_asc', label: 'Время ↑' },
  { value: 'time_desc', label: 'Время ↓' },
  { value: 'calories_asc', label: 'Калорийность ↑' },
  { value: 'calories_desc', label: 'Калорийность ↓' }
]

async function fetchRecipes() {
  loading.value = true
  try {
    const { data } = await api.get('/recipes', {
      params: { sort: sort.value, per_page: 20 }
    })
    recipes.value = data.data || data
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

onMounted(fetchRecipes)
watch(sort, fetchRecipes)
</script>

<template>
  <div class="container">
    <div class="toolbar">
      <h1>Рецепты</h1>
      <select v-model="sort">
        <option v-for="opt in sortOptions" :key="opt.value" :value="opt.value">
          {{ opt.label }}
        </option>
      </select>
    </div>

    <div v-if="loading" class="loading">Загрузка...</div>

    <div v-else class="grid">
      <RecipeCard
        v-for="recipe in recipes"
        :key="recipe.id"
        :recipe="recipe"
      />
    </div>

    <p v-if="!loading && recipes.length === 0" class="empty">
      Рецептов пока нет
    </p>
  </div>
</template>

<style scoped>
.toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}
.toolbar select {
  padding: 0.5rem 1rem;
  border-radius: 8px;
  border: 1px solid #ddd;
}
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 1.5rem;
}
.loading, .empty {
  text-align: center;
  padding: 3rem;
  color: #666;
}
</style>

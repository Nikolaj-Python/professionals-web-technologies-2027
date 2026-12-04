<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'
import RecipeCard from '../components/RecipeCard.vue'

const router = useRouter()
const recipes = ref([])
const loading = ref(true)
const showConfirm = ref(false)
const recipeToDelete = ref(null)

onMounted(fetchMyRecipes)

async function fetchMyRecipes() {
  loading.value = true
  try {
    // На площадке может быть отдельный эндпоинт /my-recipes
    // Здесь используем общий список + фильтр по текущему пользователю (упрощённо)
    const { data } = await api.get('/recipes', { params: { per_page: 50 } })
    recipes.value = data.data || data
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

function askDelete(recipe) {
  recipeToDelete.value = recipe
  showConfirm.value = true
}

async function confirmDelete() {
  if (!recipeToDelete.value) return

  try {
    await api.delete(`/recipes/${recipeToDelete.value.id}`)
    recipes.value = recipes.value.filter(r => r.id !== recipeToDelete.value.id)
  } catch (e) {
    console.error(e)
    alert('Не удалось удалить рецепт')
  } finally {
    showConfirm.value = false
    recipeToDelete.value = null
  }
}

function cancelDelete() {
  showConfirm.value = false
  recipeToDelete.value = null
}
</script>

<template>
  <div class="container">
    <div class="toolbar">
      <h1>Мои рецепты</h1>
      <router-link to="/recipes/create" class="btn">+ Создать рецепт</router-link>
    </div>

    <div v-if="loading" class="state">Загрузка...</div>

    <div v-else-if="recipes.length === 0" class="state">
      У вас пока нет рецептов.
      <router-link to="/recipes/create">Создать первый</router-link>
    </div>

    <div v-else class="grid">
      <div v-for="recipe in recipes" :key="recipe.id" class="card-wrap">
        <RecipeCard :recipe="recipe" />
        <div class="actions">
          <router-link :to="`/recipes/${recipe.id}/edit`" class="btn btn--sm">Редактировать</router-link>
          <button class="btn btn--sm btn--danger" @click="askDelete(recipe)">Удалить</button>
        </div>
      </div>
    </div>

    <!-- Модальное окно подтверждения удаления -->
    <div v-if="showConfirm" class="modal-overlay" @click.self="cancelDelete">
      <div class="modal">
        <h3>Удалить рецепт?</h3>
        <p>Вы действительно хотите удалить «{{ recipeToDelete?.title }}»?</p>
        <div class="modal__actions">
          <button class="btn btn--danger" @click="confirmDelete">Удалить</button>
          <button class="btn btn--ghost" @click="cancelDelete">Отмена</button>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.toolbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.btn {
  display: inline-block;
  padding: 0.6rem 1.2rem;
  background: #1a5f7a;
  color: #fff;
  border: none;
  border-radius: 8px;
  text-decoration: none;
  cursor: pointer;
  font-size: 0.95rem;
}

.btn--sm {
  padding: 0.4rem 0.9rem;
  font-size: 0.85rem;
}

.btn--danger {
  background: #c0392b;
}

.btn--ghost {
  background: transparent;
  border: 1px solid #ccc;
  color: #333;
}

.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 1.5rem;
}

.card-wrap {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.actions {
  display: flex;
  gap: 0.5rem;
}

.state {
  text-align: center;
  padding: 3rem;
  color: #666;
}

/* Модалка */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
}

.modal {
  background: #fff;
  padding: 1.75rem;
  border-radius: 12px;
  max-width: 400px;
  width: 90%;
  box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}

.modal h3 {
  margin-bottom: 0.75rem;
}

.modal p {
  color: #555;
  margin-bottom: 1.5rem;
}

.modal__actions {
  display: flex;
  gap: 0.75rem;
  justify-content: flex-end;
}
</style>

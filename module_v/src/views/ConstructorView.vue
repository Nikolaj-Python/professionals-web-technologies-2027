<script setup>
import { ref } from 'vue'
import api from '../api'
import RecipeCard from '../components/RecipeCard.vue'

// Заглушка ингредиентов (на площадке будут приходить с API)
const allIngredients = ref([
  { id: 1, title: 'Свекла' },
  { id: 2, title: 'Картофель' },
  { id: 3, title: 'Морковь' },
  { id: 4, title: 'Лук' },
  { id: 5, title: 'Капуста' },
  { id: 6, title: 'Мясо' },
  { id: 7, title: 'Рис' },
  { id: 8, title: 'Курица' }
])

const selected = ref([])
const results = ref([])
const loading = ref(false)

function addIngredient(ing) {
  if (!selected.value.find(i => i.id === ing.id)) {
    selected.value.push(ing)
    search()
  }
}

function removeIngredient(id) {
  selected.value = selected.value.filter(i => i.id !== id)
  search()
}

async function search() {
  if (selected.value.length === 0) {
    results.value = []
    return
  }

  loading.value = true
  try {
    // На площадке будет реальный эндпоинт
    const ids = selected.value.map(i => i.id).join(',')
    const { data } = await api.get('/recipes', {
      params: { ingredients: ids }
    })
    results.value = data.data || data
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
}

// Drag and drop
function onDragStart(e, ing) {
  e.dataTransfer.setData('ingredient', JSON.stringify(ing))
}

function onDrop(e) {
  e.preventDefault()
  const ing = JSON.parse(e.dataTransfer.getData('ingredient'))
  addIngredient(ing)
}

function onDragOver(e) {
  e.preventDefault()
}
</script>

<template>
  <div class="container">
    <h1>Конструктор рецептов</h1>
    <p class="hint">Перетащите ингредиенты в область справа</p>

    <div class="constructor">
      <!-- Список всех ингредиентов -->
      <div class="panel">
        <h3>Ингредиенты</h3>
        <ul class="ingredient-list">
          <li
            v-for="ing in allIngredients"
            :key="ing.id"
            draggable="true"
            @dragstart="onDragStart($event, ing)"
            @click="addIngredient(ing)"
          >
            {{ ing.title }}
          </li>
        </ul>
      </div>

      <!-- Выбранные -->
      <div
        class="panel drop-zone"
        @drop="onDrop"
        @dragover="onDragOver"
      >
        <h3>Выбранные ингредиенты</h3>
        <div v-if="selected.length === 0" class="placeholder">
          Перетащите сюда ингредиенты
        </div>
        <ul v-else class="selected-list">
          <li v-for="ing in selected" :key="ing.id">
            {{ ing.title }}
            <button @click="removeIngredient(ing.id)">×</button>
          </li>
        </ul>
      </div>
    </div>

    <!-- Результаты -->
    <section v-if="selected.length" class="results">
      <h2>Найденные рецепты</h2>
      <div v-if="loading">Поиск...</div>
      <div v-else class="grid">
        <RecipeCard
          v-for="recipe in results"
          :key="recipe.id"
          :recipe="recipe"
        />
      </div>
      <p v-if="!loading && results.length === 0">Ничего не найдено</p>
    </section>
  </div>
</template>

<style scoped>
.hint { color: #666; margin-bottom: 1.5rem; }
.constructor {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
  margin-bottom: 2rem;
}
.panel {
  background: #fff;
  border-radius: 12px;
  padding: 1.25rem;
  box-shadow: 0 2px 12px rgba(0,0,0,0.06);
  min-height: 280px;
}
.drop-zone {
  border: 2px dashed #1a5f7a;
}
.ingredient-list, .selected-list {
  list-style: none;
  margin-top: 1rem;
}
.ingredient-list li {
  padding: 0.6rem 0.9rem;
  background: #f0f7fa;
  margin-bottom: 0.5rem;
  border-radius: 8px;
  cursor: grab;
  user-select: none;
}
.ingredient-list li:active { cursor: grabbing; }
.selected-list li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0.6rem 0.9rem;
  background: #e3f2fd;
  margin-bottom: 0.5rem;
  border-radius: 8px;
}
.selected-list button {
  background: transparent;
  border: none;
  font-size: 1.2rem;
  cursor: pointer;
  color: #c0392b;
}
.placeholder {
  color: #999;
  text-align: center;
  margin-top: 3rem;
}
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 1.25rem;
  margin-top: 1rem;
}
@media (max-width: 700px) {
  .constructor { grid-template-columns: 1fr; }
}
</style>

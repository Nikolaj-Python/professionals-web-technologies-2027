<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../api'

const route = useRoute()
const recipe = ref(null)
const loading = ref(true)
const error = ref(null)

onMounted(async () => {
  try {
    const { data } = await api.get(`/recipes/${route.params.id}`)
    recipe.value = data
  } catch (e) {
    error.value = e.response?.data?.message || 'Рецепт не найден'
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="container">
    <div v-if="loading" class="state">Загрузка...</div>
    <div v-else-if="error" class="state error">{{ error }}</div>

    <article v-else class="recipe">
      <div class="recipe__header">
        <img
          :src="recipe.default_image || recipe.images?.[0]?.path || '/placeholder.jpg'"
          :alt="recipe.title"
          class="recipe__img"
        >
        <div class="recipe__info">
          <h1>{{ recipe.title }}</h1>
          <p class="desc">{{ recipe.description }}</p>

          <div class="meta">
            <span v-if="recipe.formatted_time">⏱ {{ recipe.formatted_time }}</span>
            <span v-if="recipe.difficulty">Сложность: {{ recipe.difficulty }}</span>
            <span v-if="recipe.calories">🔥 {{ recipe.calories }} ккал</span>
            <span v-if="recipe.price > 0">💰 {{ recipe.price }} ₽</span>
            <span v-else class="free">Бесплатно</span>
          </div>

          <p v-if="recipe.category" class="category">
            Категория: {{ recipe.category.name }}
          </p>
        </div>
      </div>

      <!-- Ингредиенты -->
      <section v-if="recipe.ingredients?.length" class="section">
        <h2>Ингредиенты</h2>
        <ul class="ingredients">
          <li v-for="ing in recipe.ingredients" :key="ing.id">
            {{ ing.title }}
            <span v-if="ing.pivot">
              — {{ ing.pivot.quantity }} {{ ing.pivot.unit || ing.unit }}
            </span>
          </li>
        </ul>
      </section>

      <!-- Шаги -->
      <section v-if="recipe.steps?.length" class="section">
        <h2>Приготовление</h2>
        <ol class="steps">
          <li v-for="step in recipe.steps" :key="step.id">
            <strong>{{ step.title }}</strong>
            <p>{{ step.description }}</p>
          </li>
        </ol>
      </section>
    </article>
  </div>
</template>

<style scoped>
.state {
  text-align: center;
  padding: 4rem 1rem;
  color: #666;
}
.state.error { color: #c0392b; }

.recipe__header {
  display: grid;
  grid-template-columns: 1fr 1.2fr;
  gap: 2rem;
  margin-bottom: 2.5rem;
}

.recipe__img {
  width: 100%;
  border-radius: 12px;
  object-fit: cover;
  max-height: 360px;
}

.recipe__info h1 {
  font-size: 1.8rem;
  margin-bottom: 0.75rem;
}

.desc {
  color: #555;
  margin-bottom: 1rem;
  line-height: 1.6;
}

.meta {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  font-size: 0.95rem;
  color: #666;
  margin-bottom: 0.75rem;
}

.free {
  color: #27ae60;
  font-weight: 600;
}

.category {
  font-size: 0.9rem;
  color: #1a5f7a;
}

.section {
  margin-bottom: 2rem;
}

.section h2 {
  font-size: 1.3rem;
  margin-bottom: 1rem;
  color: #1a5f7a;
}

.ingredients {
  list-style: none;
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 0.5rem;
}

.ingredients li {
  background: #f0f7fa;
  padding: 0.6rem 1rem;
  border-radius: 8px;
}

.steps {
  padding-left: 1.25rem;
}

.steps li {
  margin-bottom: 1.25rem;
}

.steps li p {
  margin-top: 0.3rem;
  color: #555;
}

@media (max-width: 768px) {
  .recipe__header {
    grid-template-columns: 1fr;
  }
}
</style>

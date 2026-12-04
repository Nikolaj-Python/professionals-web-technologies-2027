<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import api from '../api'

const route = useRoute()
const router = useRouter()

const isEdit = computed(() => !!route.params.id)

const form = ref({
  title: '',
  description: '',
  cooking_time: '',
  calories: '',
  difficulty: 'средне',
  category_id: '',
  price: 0,
  ingredients: [],
  image: null
})

const errors = ref({})
const loading = ref(false)
const pageLoading = ref(false)

onMounted(async () => {
  if (isEdit.value) {
    pageLoading.value = true
    try {
      const { data } = await api.get(`/recipes/${route.params.id}`)
      form.value = {
        title: data.title,
        description: data.description,
        cooking_time: data.cooking_time,
        calories: data.calories || '',
        difficulty: data.difficulty,
        category_id: data.category_id || data.category?.id,
        price: data.price,
        ingredients: data.ingredients || [],
        image: null
      }
    } catch (e) {
      alert('Не удалось загрузить рецепт')
      router.push('/my-recipes')
    } finally {
      pageLoading.value = false
    }
  }
})

function onFileChange(e) {
  form.value.image = e.target.files[0] || null
}

async function submit() {
  errors.value = {}
  loading.value = true

  const payload = new FormData()
  payload.append('title', form.value.title)
  payload.append('description', form.value.description)
  payload.append('cooking_time', form.value.cooking_time)
  payload.append('calories', form.value.calories || 0)
  payload.append('difficulty', form.value.difficulty)
  payload.append('category_id', form.value.category_id)
  payload.append('price', form.value.price)

  if (form.value.image) {
    payload.append('image', form.value.image)
  }

  try {
    if (isEdit.value) {
      await api.post(`/recipes/${route.params.id}?_method=PUT`, payload)
    } else {
      await api.post('/recipes', payload)
    }
    router.push('/my-recipes')
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors || {}
    } else {
      alert('Ошибка сохранения')
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="container">
    <h1>{{ isEdit ? 'Редактирование рецепта' : 'Новый рецепт' }}</h1>

    <div v-if="pageLoading" class="state">Загрузка...</div>

    <form v-else class="form" @submit.prevent="submit">
      <div class="form-group" :class="{ 'has-error': errors.title }">
        <label>Название *</label>
        <input v-model="form.title" type="text" required maxlength="20">
        <span v-if="errors.title" class="error">{{ errors.title[0] }}</span>
      </div>

      <div class="form-group" :class="{ 'has-error': errors.description }">
        <label>Описание *</label>
        <textarea v-model="form.description" rows="4" required></textarea>
        <span v-if="errors.description" class="error">{{ errors.description[0] }}</span>
      </div>

      <div class="row">
        <div class="form-group" :class="{ 'has-error': errors.cooking_time }">
          <label>Время приготовления (мин) *</label>
          <input v-model="form.cooking_time" type="number" min="1" required>
          <span v-if="errors.cooking_time" class="error">{{ errors.cooking_time[0] }}</span>
        </div>

        <div class="form-group">
          <label>Калорийность</label>
          <input v-model="form.calories" type="number" min="0">
        </div>
      </div>

      <div class="row">
        <div class="form-group">
          <label>Сложность</label>
          <select v-model="form.difficulty">
            <option value="легко">Легко</option>
            <option value="средне">Средне</option>
            <option value="сложно">Сложно</option>
          </select>
        </div>

        <div class="form-group">
          <label>Цена (0 = бесплатно)</label>
          <input v-model="form.price" type="number" min="0" step="0.01">
        </div>
      </div>

      <div class="form-group">
        <label>Изображение</label>
        <input type="file" accept="image/*" @change="onFileChange">
      </div>

      <div class="actions">
        <button type="submit" class="btn" :disabled="loading">
          {{ loading ? 'Сохранение...' : (isEdit ? 'Сохранить' : 'Создать') }}
        </button>
        <router-link to="/my-recipes" class="btn btn--ghost">Отмена</router-link>
      </div>
    </form>
  </div>
</template>

<style scoped>
.state {
  text-align: center;
  padding: 3rem;
  color: #666;
}

.form {
  background: #fff;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 2px 16px rgba(0,0,0,0.06);
  max-width: 640px;
}

.form-group {
  margin-bottom: 1.25rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.35rem;
  font-weight: 500;
}

.form-group input,
.form-group textarea,
.form-group select {
  width: 100%;
  padding: 0.7rem 1rem;
  border: 1px solid #ddd;
  border-radius: 8px;
  font-size: 1rem;
  font-family: inherit;
}

.form-group.has-error input,
.form-group.has-error textarea {
  border-color: #e74c3c;
}

.error {
  color: #e74c3c;
  font-size: 0.85rem;
  margin-top: 0.3rem;
  display: block;
}

.row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.actions {
  display: flex;
  gap: 0.75rem;
  margin-top: 1.5rem;
}

.btn {
  padding: 0.75rem 1.5rem;
  background: #1a5f7a;
  color: #fff;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1rem;
  text-decoration: none;
  display: inline-block;
}

.btn:disabled {
  opacity: 0.7;
}

.btn--ghost {
  background: transparent;
  border: 1px solid #ccc;
  color: #333;
}

@media (max-width: 600px) {
  .row {
    grid-template-columns: 1fr;
  }
}
</style>

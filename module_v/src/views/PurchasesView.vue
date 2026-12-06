<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../api'

const router = useRouter()
const items = ref([])
const loading = ref(true)

async function load() {
  loading.value = true
  try {
    const { data } = await api.get('/purchases')
    items.value = data
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>

<template>
  <div>
    <h1>Мои покупки</h1>
    <p v-if="loading">Загрузка...</p>
    <table v-else class="table">
      <thead>
        <tr>
          <th>Рецепт</th>
          <th>Сумма</th>
          <th>Статус</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="p in items" :key="p.id">
          <td>{{ p.recipe?.title }}</td>
          <td>{{ p.total_amount }} ₽</td>
          <td><span class="badge">{{ p.status }}</span></td>
          <td>
            <button v-if="p.status === 'paid'" @click="router.push(`/purchase/${p.id}`)">Открыть</button>
            <a v-else-if="p.payment_link" :href="p.payment_link" target="_blank">Оплатить</a>
          </td>
        </tr>
        <tr v-if="!items.length">
          <td colspan="4">Покупок нет</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
.table { width: 100%; border-collapse: collapse; background: #fff; }
th, td { padding: 0.65rem 0.75rem; border-bottom: 1px solid #eee; text-align: left; }
.badge { background: #eee; padding: 0.15rem 0.45rem; border-radius: 4px; font-size: 0.8rem; }
button { cursor: pointer; }
</style>

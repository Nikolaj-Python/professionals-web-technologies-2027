<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const notifications = ref([])
let socket = null

onMounted(() => {
  // Подключение к WebSocket (адрес будет на площадке)
  const wsUrl = import.meta.env.VITE_WS_URL || 'ws://localhost:6001'

  try {
    socket = new WebSocket(wsUrl)

    socket.onmessage = (event) => {
      const data = JSON.parse(event.data)
      if (data.type === 'new_recipe') {
        showNotification(data.recipe)
      }
    }
  } catch (e) {
    console.warn('WebSocket недоступен', e)
  }
})

onUnmounted(() => {
  socket?.close()
})

function showNotification(recipe) {
  const id = Date.now()
  notifications.value.push({ id, recipe })

  // Автозакрытие через 5 секунд
  setTimeout(() => {
    notifications.value = notifications.value.filter(n => n.id !== id)
  }, 5000)
}

function close(id) {
  notifications.value = notifications.value.filter(n => n.id !== id)
}
</script>

<template>
  <div class="notifications">
    <div
      v-for="n in notifications"
      :key="n.id"
      class="notification"
    >
      <div class="notification__content">
        <strong>Новый рецепт!</strong>
        <router-link :to="`/recipes/${n.recipe.id}`">
          {{ n.recipe.title }}
        </router-link>
      </div>
      <button @click="close(n.id)" class="close">×</button>
    </div>
  </div>
</template>

<style scoped>
.notifications {
  position: fixed;
  top: 80px;
  right: 20px;
  z-index: 1000;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}
.notification {
  background: #1a5f7a;
  color: #fff;
  padding: 1rem 1.25rem;
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.15);
  display: flex;
  align-items: flex-start;
  gap: 1rem;
  min-width: 280px;
  animation: slideIn 0.3s ease;
}
.notification a {
  color: #a5d8ff;
  display: block;
  margin-top: 0.25rem;
}
.close {
  background: transparent;
  border: none;
  color: #fff;
  font-size: 1.3rem;
  cursor: pointer;
  line-height: 1;
}
@keyframes slideIn {
  from { transform: translateX(100%); opacity: 0; }
  to { transform: translateX(0); opacity: 1; }
}
</style>

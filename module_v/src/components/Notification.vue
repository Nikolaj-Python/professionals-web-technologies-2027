<script setup>
import { useWebSocket } from '../composables/useWebSocket'

const { notifications, closeNotification } = useWebSocket()
</script>

<template>
  <div class="notifications">
    <TransitionGroup name="slide">
      <div
        v-for="n in notifications"
        :key="n.id"
        class="notification"
      >
        <div class="notification__content">
          <strong>Новый рецепт!</strong>
          <router-link :to="`/recipes/${n.recipe.id}`" @click="closeNotification(n.id)">
            {{ n.recipe.title }}
          </router-link>
          <p v-if="n.recipe.description" class="desc">{{ n.recipe.description }}</p>
        </div>
        <button @click="closeNotification(n.id)" class="close" aria-label="Закрыть">×</button>
      </div>
    </TransitionGroup>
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
  max-width: 340px;
}

.notification {
  background: #1a5f7a;
  color: #fff;
  padding: 1rem 1.25rem;
  border-radius: 10px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.2);
  display: flex;
  align-items: flex-start;
  gap: 1rem;
}

.notification a {
  color: #a5d8ff;
  display: block;
  margin-top: 0.25rem;
  font-weight: 600;
}

.desc {
  font-size: 0.85rem;
  opacity: 0.85;
  margin-top: 0.3rem;
}

.close {
  background: transparent;
  border: none;
  color: #fff;
  font-size: 1.3rem;
  cursor: pointer;
  line-height: 1;
  flex-shrink: 0;
}

.slide-enter-active,
.slide-leave-active {
  transition: all 0.3s ease;
}
.slide-enter-from {
  transform: translateX(100%);
  opacity: 0;
}
.slide-leave-to {
  transform: translateX(100%);
  opacity: 0;
}
</style>

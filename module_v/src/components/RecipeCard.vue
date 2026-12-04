<script setup>
defineProps({
  recipe: { type: Object, required: true }
})
</script>

<template>
  <router-link :to="`/recipes/${recipe.id}`" class="card">
    <img
      :src="recipe.default_image || recipe.image || '/placeholder.jpg'"
      :alt="recipe.title"
      class="card__img"
    >
    <div class="card__body">
      <h3>{{ recipe.title }}</h3>
      <p class="desc">{{ recipe.description?.slice(0, 80) }}...</p>
      <div class="meta">
        <span v-if="recipe.formatted_time">⏱ {{ recipe.formatted_time }}</span>
        <span v-if="recipe.calories">🔥 {{ recipe.calories }} ккал</span>
      </div>
    </div>
  </router-link>
</template>

<style scoped>
.card {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 2px 12px rgba(0,0,0,0.06);
  text-decoration: none;
  color: inherit;
  transition: transform 0.2s, box-shadow 0.2s;
  display: flex;
  flex-direction: column;
}
.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}
.card__img {
  width: 100%;
  height: 160px;
  object-fit: cover;
}
.card__body {
  padding: 1rem;
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  gap: 0.4rem;
}
h3 {
  font-size: 1.1rem;
  margin: 0;
}
.desc {
  font-size: 0.9rem;
  color: #666;
  flex-grow: 1;
}
.meta {
  display: flex;
  gap: 1rem;
  font-size: 0.85rem;
  color: #888;
}
</style>

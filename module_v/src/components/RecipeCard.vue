<script setup>
defineProps({
  recipe: { type: Object, required: true },
})
</script>

<template>
  <router-link :to="`/recipes/${recipe.id}`" class="card">
    <div class="img-wrap">
      <img
        v-if="recipe.default_image"
        :src="recipe.default_image"
        :alt="recipe.title"
      />
      <div v-else class="placeholder">Нет фото</div>
    </div>
    <div class="body">
      <h3>{{ recipe.title }}</h3>
      <p class="desc">{{ recipe.description }}</p>
      <div class="meta">
        <span>{{ recipe.formatted_time || recipe.cooking_time + ' мин' }}</span>
        <span>{{ recipe.difficulty }}</span>
        <span>{{ recipe.price > 0 ? recipe.price + ' ₽' : 'Бесплатно' }}</span>
      </div>
    </div>
  </router-link>
</template>

<style scoped>
.card {
  display: block; background: #fff; border-radius: 10px; overflow: hidden;
  text-decoration: none; color: inherit; box-shadow: 0 2px 8px rgba(0,0,0,.06);
  transition: transform .15s;
}
.card:hover { transform: translateY(-2px); }
.img-wrap { height: 140px; background: #eee; }
.img-wrap img { width: 100%; height: 100%; object-fit: cover; }
.placeholder { height: 100%; display: flex; align-items: center; justify-content: center; color: #999; }
.body { padding: 0.75rem 1rem 1rem; }
h3 { margin: 0 0 0.35rem; font-size: 1.05rem; }
.desc {
  margin: 0 0 0.5rem; font-size: 0.85rem; color: #555;
  display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.meta { display: flex; flex-wrap: wrap; gap: 0.4rem 0.75rem; font-size: 0.8rem; color: #1a5f7a; }
</style>

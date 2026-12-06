import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
  { path: '/', name: 'recipes', component: () => import('../views/RecipesView.vue') },
  { path: '/login', name: 'login', component: () => import('../views/LoginView.vue'), meta: { guest: true } },
  { path: '/register', name: 'register', component: () => import('../views/RegisterView.vue'), meta: { guest: true } },
  { path: '/recipes/:id', name: 'recipe-detail', component: () => import('../views/RecipeDetailView.vue') },
  { path: '/favorites', name: 'favorites', component: () => import('../views/FavoritesView.vue'), meta: { requiresAuth: true } },
  { path: '/purchases', name: 'purchases', component: () => import('../views/PurchasesView.vue'), meta: { requiresAuth: true } },
  { path: '/my-recipes', name: 'my-recipes', component: () => import('../views/MyRecipesView.vue'), meta: { requiresAuth: true } },
  { path: '/recipes/create', name: 'recipe-create', component: () => import('../views/RecipeFormView.vue'), meta: { requiresAuth: true } },
  { path: '/recipes/:id/edit', name: 'recipe-edit', component: () => import('../views/RecipeFormView.vue'), meta: { requiresAuth: true } },
  { path: '/constructor', name: 'constructor', component: () => import('../views/ConstructorView.vue') },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  const auth = useAuthStore()
  if (to.meta.requiresAuth && !auth.isAuthenticated) return { name: 'login', query: { redirect: to.fullPath } }
  if (to.meta.guest && auth.isAuthenticated) return { name: 'recipes' }
})

export default router

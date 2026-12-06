<script setup>
import { useAuthStore } from './stores/auth'
import { useRouter } from 'vue-router'
import Notification from './components/Notification.vue'
import LocaleSwitcher from './components/LocaleSwitcher.vue'
import { useI18n } from 'vue-i18n'

const auth = useAuthStore()
const router = useRouter()
const { t } = useI18n()

function logout() {
  auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <div class="app">
    <header class="header">
      <router-link to="/" class="logo">{{ t('app.title') }}</router-link>
      <nav class="nav">
        <router-link to="/">{{ t('nav.recipes') }}</router-link>
        <router-link to="/constructor">Конструктор</router-link>
        <template v-if="auth.isAuthenticated">
          <router-link to="/favorites">{{ t('nav.favorites') }}</router-link>
          <router-link to="/purchases">Покупки</router-link>
          <router-link to="/my-recipes">{{ t('nav.myRecipes') }}</router-link>
          <router-link to="/recipes/create">+ Рецепт</router-link>
          <button type="button" class="linkish" @click="logout">{{ t('nav.logout') }}</button>
        </template>
        <template v-else>
          <router-link to="/login">{{ t('nav.login') }}</router-link>
          <router-link to="/register">{{ t('nav.register') }}</router-link>
        </template>
        <LocaleSwitcher />
      </nav>
    </header>

    <main class="main">
      <router-view />
    </main>

    <Notification />
  </div>
</template>

<style scoped>
.header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem 1.25rem;
  background: #1a5f7a;
  color: #fff;
  flex-wrap: wrap;
  gap: 0.75rem;
}
.logo { color: #fff; font-weight: 700; text-decoration: none; font-size: 1.15rem; }
.nav { display: flex; flex-wrap: wrap; gap: 0.75rem 1rem; align-items: center; }
.nav a { color: #cce5ff; text-decoration: none; font-size: 0.9rem; }
.nav a.router-link-active { color: #fff; font-weight: 600; }
.linkish {
  background: none; border: none; color: #cce5ff; cursor: pointer; font: inherit; padding: 0;
}
.main { max-width: 1100px; margin: 0 auto; padding: 1.25rem; }
</style>

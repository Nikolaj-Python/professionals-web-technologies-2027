<script setup>
import { RouterView } from 'vue-router'
import Notification from './components/Notification.vue'
</script>

<template>
  <div class="app">
    <header class="header">
      <div class="container header__inner">
        <router-link to="/" class="logo">Кухни мира</router-link>

        <nav class="nav">
          <router-link to="/">Рецепты</router-link>
          <router-link to="/constructor">Конструктор</router-link>
          <router-link to="/my-recipes">Мои рецепты</router-link>
          <router-link to="/login" v-if="!isAuth">Вход</router-link>
          <router-link to="/register" v-if="!isAuth">Регистрация</router-link>
          <button v-if="isAuth" @click="logout" class="btn-logout">Выйти</button>
        </nav>
      </div>
    </header>

    <main class="main">
      <RouterView />
    </main>

    <Notification />
  </div>
</template>

<script>
import { computed } from 'vue'
import { useAuthStore } from './stores/auth'
import { useRouter } from 'vue-router'

const auth = useAuthStore()
const router = useRouter()

const isAuth = computed(() => auth.isAuthenticated)

function logout() {
  auth.logout()
  router.push('/login')
}
</script>

<style scoped>
.header {
  background: #1a5f7a;
  color: #fff;
  padding: 1rem 0;
}
.header__inner {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.logo {
  font-size: 1.4rem;
  font-weight: 700;
  color: #fff;
  text-decoration: none;
}
.nav {
  display: flex;
  gap: 1.25rem;
  align-items: center;
}
.nav a {
  color: #e0f2fe;
  text-decoration: none;
}
.nav a.router-link-active {
  color: #fff;
  font-weight: 600;
}
.btn-logout {
  background: transparent;
  border: 1px solid #fff;
  color: #fff;
  padding: 0.35rem 0.9rem;
  border-radius: 6px;
  cursor: pointer;
}
.main {
  min-height: calc(100vh - 64px);
  padding: 2rem 0;
}
.container {
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 1rem;
}
</style>

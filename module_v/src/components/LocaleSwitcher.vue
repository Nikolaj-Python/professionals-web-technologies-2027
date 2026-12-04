<script setup>
import { useI18n } from 'vue-i18n'
import { setLocale } from '../i18n'

const { locale } = useI18n()

function change(lang) {
  setLocale(lang)
}
</script>

<template>
  <div class="locale-switcher">
    <button
      :class="{ active: locale === 'ru' }"
      @click="change('ru')"
      type="button"
    >RU</button>
    <button
      :class="{ active: locale === 'en' }"
      @click="change('en')"
      type="button"
    >EN</button>
  </div>
</template>

<style scoped>
.locale-switcher {
  display: inline-flex;
  gap: 0.25rem;
}
button {
  border: 1px solid #ccc;
  background: #fff;
  padding: 0.25rem 0.5rem;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.8rem;
}
button.active {
  background: #1a5f7a;
  color: #fff;
  border-color: #1a5f7a;
}
</style>

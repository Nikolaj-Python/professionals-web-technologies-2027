import { createI18n } from 'vue-i18n'
import ru from './locales/ru.json'
import en from './locales/en.json'

const saved = localStorage.getItem('locale') || 'ru'

export const i18n = createI18n({
  legacy: false,
  locale: saved,
  fallbackLocale: 'ru',
  messages: { ru, en },
})

export function setLocale(locale) {
  i18n.global.locale.value = locale
  localStorage.setItem('locale', locale)
}

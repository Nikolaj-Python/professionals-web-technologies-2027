# Модуль В — Vue 3 SPA «Кухни мира»

**Версия:** 1.5.0

## Стек
Vue 3 + Vue Router + Pinia + Axios + vue-i18n

## Запуск

```bash
cd module_v
cp .env.example .env
npm install
npm run dev
```

Сборка: `npm run build` → `dist/`

## Требования ТЗ

- Токен только в localStorage
- Заголовок `Client: <логин>` на всех запросах
- `Authorization: Bearer <token>`
- Валидация через ответ сервера, подсветка полей
- Роутер, WebSocket-уведомления
- Конструктор с drag-and-drop ингредиентов

## Страницы

| Путь | Описание |
|------|----------|
| `/` | Список рецептов + сортировка |
| `/login`, `/register` | Auth |
| `/recipes/:id` | Просмотр |
| `/favorites` | Избранное |
| `/purchases` | Покупки |
| `/my-recipes` | Мои рецепты + модалка удаления |
| `/recipes/create`, `/edit` | Форма |
| `/constructor` | DnD конструктор |

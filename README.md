# Веб-технологии — «Профессионалы» 2027

Репозиторий для подготовки к региональному этапу чемпионата по профессиональному мастерству «Профессионалы» (компетенция **Веб-технологии**).

**Квалификационный отбор:** 07.12.2026  
**Место:** ГБПОУ КБТ, Москва

## Структура репозитория

```
professionals-web-technologies-2027/
├── README.md
├── module_a/                 # Модуль А — вёрстка «Открой Оренбуржье» (HTML + CSS)
│   ├── index.html + 6 страниц
│   ├── css/style.css
│   └── img/
├── module_b/                 # Модуль Б — Админ-панель + REST API (Laravel)
│   ├── README.md
│   ├── app/Models/
│   ├── database/migrations/
│   └── routes/api.php
└── module_v/                 # Модуль В — SPA (Vue 3 + Pinia + Vue Router)
    ├── README.md
    ├── src/
    │   ├── api/
    │   ├── components/
    │   ├── views/
    │   ├── stores/
    │   └── router/
    ├── package.json
    └── vite.config.js
```

---

## Модуль А — Вёрстка (приоритет сейчас)

**Стек:** только HTML + CSS. **Запрещены** JavaScript и CSS-фреймворки.  
Проверка в Chrome **с отключённым JavaScript**.

Уже сделано:
- Все 7 страниц с правильными именами и `id`
- Бургер-меню на CSS
- Слайдер на `radio` + `transform`
- Адаптив 360→1920
- Тёмная тема (`index_dark.html`)
- Форма «Предложить исправление»

Что доделать:
1. Реальные картинки и логотип → `module_a/img/`
2. Цвета из `colors.png` в CSS-переменные
3. Шрифты из `media/fonts/`
4. Форму «Предложить исправление» максимально близко к макету
5. Идеальный `@media print`
6. Ещё 3–4 осмысленных коммита

---

## Модуль Б — Сервер (Laravel)

**Стек:** Laravel 11/12 + MySQL + Sanctum + Intervention Image

Уже есть:
- Полный набор миграций (categories, ingredients, recipes, images, steps, favorites, purchases)
- Модель `Recipe` с `formatted_time` и связями
- Заготовка `routes/api.php` со всеми нужными маршрутами
- Подробный README с чек-листом

Что делать:
```bash
cd module_b
composer create-project laravel/laravel .
# скопировать миграции и модели
php artisan migrate
php artisan db:seed
```

Обязательные пользователи:
- `admin@champ2026.lan` / `champ2026`
- `user@champ2026.lan` / `Champ2026`

---

## Модуль В — SPA (Vue 3)

**Стек:** Vue 3 + Vue Router + Pinia + Axios + Vite

Уже есть готовый скелет:
- Авторизация / регистрация с обработкой ошибок 422
- Список рецептов + сортировки
- Конструктор с **drag-and-drop**
- WebSocket-уведомления
- Обязательный заголовок `Client: ...`
- Роутер с защитой маршрутов

Запуск:
```bash
cd module_v
npm install
npm run dev
```

Не забудь поменять `VITE_CLIENT_LOGIN` в `.env` на свой логин.

---

## Полезные ссылки

- [MDN HTML/CSS](https://developer.mozilla.org)
- [W3C Validator](https://validator.w3.org)
- [Laravel Docs](https://laravel.com/docs)
- [Vue 3 Docs](https://vuejs.org)

---

**Важно:** все работы проверяются **на сервере**. Локальные файлы не смотрят.  
Коммить часто и по смыслу.

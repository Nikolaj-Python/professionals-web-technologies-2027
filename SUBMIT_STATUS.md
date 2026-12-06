# Прогон SUBMIT — статус (2026-12-06)

Легенда: ✅ есть в репо / ⚠️ доделать на площадке или медиа / ❌ нет

---

## Общее

| Пункт | Статус | Комментарий |
|-------|--------|-------------|
| Структура module_a / module_b / module_v | ✅ | |
| ≥4 осмысленных коммита | ✅ | История GitHub |
| Секреты не в git | ⚠️ | Проверь, что `.env` в `.gitignore` на площадке |

---

## Модуль А

| Пункт | Статус | Комментарий |
|-------|--------|-------------|
| 7 HTML-файлов с нужными именами | ✅ | |
| Без JS / без CSS-фреймворков | ✅ | |
| id: logo, main-nav, nav-login, nav-register, nav-profile, nav-catalog, go-to-search | ✅ | index.html |
| search-section, search-input, search-button | ✅ | |
| advantages-section (4 пункта) | ✅ | |
| popular-section, 5× landmark-card | ✅ | |
| slider-section, ≥4 слайда, slider-indicators | ✅ | CSS radio |
| partners-section ≥3 | ✅ | |
| footer + контакты ТЗ | ✅ | |
| Бургер CSS | ✅ | |
| Адаптив 360–1920, ≥4 структурных изменения | ✅ | 1100/768/360 + desktop |
| index_dark / тёмная тема | ⚠️ | Файл есть; подставь `body class="theme-dark"` и медиа с площадки |
| Print landmark: «Добро пожаловать!» + название + ч/б img | ✅ | print-only + @media print |
| Форма исправления | ✅ | correction-form |
| ≥3 комментария | ✅ | |
| Реальные img/fonts с площадки | ⚠️ | Сейчас заглушки в img/ |
| Chrome с отключённым JS | ⚠️ | Проверить руками |

---

## Модуль Б (Laravel)

| Пункт | Статус | Комментарий |
|-------|--------|-------------|
| admin@champ2026.lan / champ2026 | ✅ | DatabaseSeeder |
| user@champ2026.lan / Champ2026 | ✅ | DatabaseSeeder |
| /admin только admin | ✅ | middleware admin |
| «Неправильный логин или пароль» | ✅ | LoginController |
| Рецепты CRUD + soft/force | ✅ | |
| Пагинация 5, фильтры | ✅ | |
| Миниатюра 350×200 + водяной знак | ⚠️ | Код в Admin\RecipeController — нужен Intervention Image на сервере |
| Категории / ингредиенты / заказы | ✅ | |
| /recipe-api/ | ✅ | routes/api.php |
| 401 / 403 / 422 форматы | ✅ | Handler + middleware |
| Webhook md5(purchase_id) | ✅ | |
| Оплата 1 минута | ✅ | expires_at +1 min |
| Admin без API-токена | ✅ | |
| php artisan migrate --seed | ✅ | Seeder готов |

```bash
cd module_b
php artisan migrate:fresh --seed
```

---

## Модуль В (Vue)

| Пункт | Статус | Комментарий |
|-------|--------|-------------|
| Client header | ✅ | api/index.js |
| Token only в localStorage | ✅ | auth store |
| Роутер: список, login, register, detail, my, constructor | ✅ | |
| Favorites / purchases | ✅ | |
| Ошибки у полей | ✅ | Login/Register |
| Модалка удаления | ⚠️ | Проверь MyRecipesView на площадке |
| WebSocket notify | ⚠️ | Зависит от бэка; FastAPI WS есть, Laravel — отдельный echo/ws при необходимости |
| DnD конструктор | ✅ | ConstructorView |
| Сборка npm run build | ⚠️ | На сервере площадки |
| Выданный HTML-шаблон | ⚠️ | Подключить media с площадки |

---

## Приоритет до сдачи

1. Медиа модуля A (logo, фото, fonts) с диска площадки  
2. `migrate --seed` + проверка admin/API  
3. Intervention Image / GD для миниатюр  
4. Сборка Vue + `Client: <твой логин>`  
5. Прогон Chrome без JS для модуля A  

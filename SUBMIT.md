# Чеклист сдачи — Профессионалы 2027 (Веб-технологии)

**Версия репозитория:** 1.7.0

Работы проверяют **на сервере площадки**. Статусы ниже — по состоянию репозитория (не заменяют проверку на площадке).

Легенда: ✅ есть в репо · ⚠️ доделать на площадке/локально · ❌ нет

---

## Общее

| Пункт | Статус |
|-------|--------|
| Структура `module_a/`, `module_b/`, `module_v/` | ✅ |
| Git, осмысленные коммиты (≥4 на модуль — контролируй историю) | ⚠️ |
| Секреты не в git (только `.env.example`) | ✅ |

---

## Модуль А (HTML/CSS)

| Пункт | Статус |
|-------|--------|
| 7 HTML-файлов с нужными именами | ✅ |
| Без JS и CSS-фреймворков | ✅ |
| Id: logo, main-nav, search-section, advantages, popular, slider, partners, footer, nav-* | ✅ |
| CSS-слайдер + бургер `:checked` | ✅ |
| Адаптив 360–1920, ≥4 структурных изменения | ✅ (1100/768/360) |
| Тёмная тема (index_dark + CSS vars) | ✅ |
| Print: «Добро пожаловать!», название, ч/б картинка, без шапки/футера/формы | ✅ |
| Медиа (logo, фото) из выданного пакета | ⚠️ подставь с площадки |
| Chrome с отключённым JS | ⚠️ проверь сам |
| W3C | ⚠️ по возможности |

---

## Модуль Б (Laravel)

| Пункт | Статус |
|-------|--------|
| Seed: admin@champ2026.lan / champ2026 | ✅ DatabaseSeeder |
| Seed: user@champ2026.lan / Champ2026 | ✅ |
| Админка `/admin`, только admin | ✅ |
| Ошибка входа: «Неправильный логин или пароль» | ✅ |
| Рецепты CRUD, soft/force, paginate 5, фильтры | ✅ код |
| Миниатюры 350×200 webp + водяной знак | ✅ Admin RecipeController |
| Категории / ингредиенты / заказы | ✅ |
| API `/recipe-api/` | ✅ |
| 401 / 403 / 422 форматы | ✅ Handler + middleware |
| Webhook md5(purchase_id) | ✅ |
| Оплата 1 минута | ✅ PurchaseController |
| Админ без API-токена | ✅ AuthController |
| `php artisan migrate --seed` на сервере | ⚠️ |
| Intervention Image / GD на сервере | ⚠️ |

---

## Модуль В (Vue)

| Пункт | Статус |
|-------|--------|
| Заголовок `Client:` | ✅ api/index.js |
| localStorage только token | ✅ auth store |
| Роутер: список, login, register, detail, my, constructor, favorites | ✅ |
| Валидация с сервера + подсветка полей | ✅ Login/Register |
| Модалка удаления | ✅ MyRecipesView |
| WebSocket уведомления | ✅ composable + Notification |
| DnD конструктор | ✅ ConstructorView |
| Сборка на сервере, `Client` = твой логин | ⚠️ |
| Связка с реальным API площадки | ⚠️ |

---

## Команды

```bash
# Laravel seed
cd module_b
php artisan migrate --seed

# Vue
cd module_v && npm install && npm run build

# Docker
docker compose up --build
```

## Не сдавать как основной B

`module_b_fastapi/` — не из разрешённого списка фреймворков.

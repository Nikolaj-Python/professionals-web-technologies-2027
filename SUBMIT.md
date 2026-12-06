# Чеклист сдачи — Профессионалы 2027 (Веб-технологии)

**Версия репозитория:** 1.6.0

Работы проверяют **на сервере площадки**, не с ноутбука. Перед сдачей пройди пункты ниже.

---

## Общее

- [ ] Репозиторий на сервере, структура `module_a/`, `module_b/`, `module_v/`
- [ ] Git: **не меньше 4 осмысленных коммитов** на модуль
- [ ] Нет лишних секретов в `.env` в git (только `.env.example`)

---

## Модуль А (HTML/CSS)

- [ ] Файлы: `index.html`, `login.html`, `register.html`, `profile.html`, `landmark.html`, `admin.html`, `index_dark.html`
- [ ] **Без JavaScript** и без CSS-фреймворков
- [ ] Id: `logo`, `main-nav`, `slider-section`, и др. по ТЗ
- [ ] Слайдер и бургер только на CSS
- [ ] Адаптив 360–1920, ≥4 структурных изменения
- [ ] Тёмная тема (≥4 отличия), print-стили для landmark
- [ ] Проверка в Chrome **с отключённым JS**
- [ ] W3C HTML/CSS по возможности

---

## Модуль Б (Laravel)

- [ ] Пользователи в БД:
  - `admin@champ2026.lan` / `champ2026`
  - `user@champ2026.lan` / `Champ2026`
- [ ] Админка: `{site}/admin` — только admin
- [ ] Сообщение при ошибке входа: «Неправильный логин или пароль»
- [ ] Рецепты: CRUD, soft/force delete, пагинация 5, фильтры
- [ ] Миниатюры **350×200 webp** + водяной знак (название)
- [ ] Категории / ингредиенты / заказы по правилам ТЗ
- [ ] API: `{site}/recipe-api/`
- [ ] Ошибки:
  - 401 `{"message":"Unauthenticated"}`
  - 403 `{"message":"Forbidden for you"}`
  - 422 `{"message":"Invalid fields","errors":{...}}`
- [ ] Webhook: `purchase_id` = **md5(id заказа)**
- [ ] Окно оплаты **1 минута**
- [ ] Админ **не** получает API-токен через `/auth`

---

## Модуль В (Vue)

- [ ] Сборка на сервере, исходники в `source` (если требуют)
- [ ] Заголовок **`Client: <твой_логин>`** на всех запросах
- [ ] В localStorage **только token**
- [ ] Роутер: список, вход, регистрация, деталь, мои, конструктор
- [ ] Валидация через ответ сервера + подсветка полей
- [ ] Удаление через **модальное окно**
- [ ] WebSocket-уведомление о новом рецепте
- [ ] Drag-and-drop конструктор ингредиентов

---

## Локальный прогон перед площадкой

```bash
# Laravel
cd module_b && composer install && php artisan migrate --seed && php artisan serve

# Vue
cd module_v && npm install && npm run dev

# или Docker
docker compose up --build
```

| Сервис | URL |
|--------|-----|
| Laravel | http://localhost:8080 |
| API | http://localhost:8080/recipe-api |
| Vue | http://localhost:5173 |
| Статика A | открыть `module_a/index.html` |

---

## Не сдавать как основной Б

`module_b_fastapi/` — **не** в списке разрешённых фреймворков. Только Laravel / Django / Yii.

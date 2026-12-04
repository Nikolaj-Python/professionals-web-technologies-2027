# Модуль Б — Админ-панель + REST API «Кухни мира»

**Стек:** Laravel 11/12 + MySQL  
**Время:** 4 часа  
**Проверка:** `{site-url}/admin` и `{site-url}/recipe-api/`

## Быстрый старт

```bash
cd module_b
composer create-project laravel/laravel .
cp .env.example .env
php artisan key:generate

# Настрой .env под выданные реквизиты MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

php artisan migrate
php artisan db:seed
php artisan serve
```

## Обязательные пользователи

| Роль          | Email                  | Пароль     |
|---------------|------------------------|------------|
| Администратор | admin@champ2026.lan    | champ2026  |
| Пользователь  | user@champ2026.lan     | Champ2026  |

## Что нужно реализовать

### 1. Админ-панель (`/admin`)
- Использовать **выданный HTML-шаблон**
- Авторизация только для роли `admin`
- После входа → список рецептов
- CRUD:
  - Рецепты (название ≤20, описание 50–250, время, сложность, категория, цена)
  - Ингредиенты (название уникальное ≤20, единица)
  - Категории (название уникальное ≤40, нельзя удалить если есть рецепты)
  - Шаги (название ≤40, описание ≤255)
- Минимум 1 ингредиент и 1 шаг на рецепт
- Фото: ≥2 шт, ≤2 МБ, ≥500px, jpg/png/webp
- Миниатюра **350×200 webp** + водяной знак (название рецепта) в правом нижнем углу
- При смене названия — пересоздавать водяной знак
- Список: пагинация по 5, фильтры (сложность, время, категория, цена), сортировка
- Время в человекочитаемом виде: «2 часа», «1 час 20 минут»
- Мягкое удаление + окончательное удаление (файлы тоже удалять)
- Заказы: список + пагинация, удаление только при статусах «ошибка оплаты» / «истекло время»

### 2. REST API (`/recipe-api/` или `/api/`)

**Публичные:**
- `POST /register`
- `POST /auth`
- `POST /webhook`

**Только user (Bearer token):**
- `GET /recipes` + фильтры + пагинация
- `GET /recipes/{id}`
- `POST /favorites`, `GET /favorites`, `DELETE /favorites/{id}`
- `POST /purchase`
- `GET /purchases`, `GET /purchase/{id}`, `GET /purchase/{id}/progress`
- `POST /steps/{stepId}/complete`

**Ошибки строго:**
- 401 → `{"message": "Unauthenticated"}`
- 403 → `{"message": "Forbidden for you"}`
- 422 → `{"message": "Invalid fields", "errors": {...}}`

**Важно:**
- Через API нельзя получить токен администратора
- Время на оплату = **1 минута**
- Валидная карта для webhook: `123456789`
- `purchase_id` в webhook приходит как **MD5** от номера заказа

## Структура моделей (рекомендуемая)

```
User
Recipe (softDeletes)
Category
Ingredient
RecipeIngredient (pivot)
Step
RecipeImage
Favorite
Purchase
```

## Полезные пакеты

```bash
composer require laravel/sanctum          # токены
composer require intervention/image       # миниатюры + водяной знак
```

## Чек-лист перед сдачей
- [ ] Админ заходит только с admin@champ2026.lan
- [ ] Все CRUD работают
- [ ] Миниатюры 350×200 + водяной знак
- [ ] API отдаёт правильные статус-коды и JSON
- [ ] Webhook обрабатывает MD5 и статусы
- [ ] Код по архитектуре Laravel (контроллеры, Form Request, Resources)
- [ ] Есть осмысленные названия классов/методов

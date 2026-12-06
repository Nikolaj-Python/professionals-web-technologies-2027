# Модуль Б — Laravel «Кухни мира»

**Версия проекта:** 1.4.0  
Основной стек для сдачи (Laravel 10/11/12 + MySQL).

## Запуск

```bash
cd module_b
cp .env.example .env   # настрой DB_*
composer install
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

- Админка: http://localhost:8000/admin  
- API: http://localhost:8000/recipe-api/  

## Учётки

| Роль | Email | Пароль |
|------|-------|--------|
| admin | admin@champ2026.lan | champ2026 |
| user | user@champ2026.lan | Champ2026 |

## API (Bearer token)

| Метод | Путь | Доступ |
|-------|------|--------|
| POST | /recipe-api/register | public |
| POST | /recipe-api/auth | public |
| POST | /recipe-api/webhook | public |
| GET | /recipe-api/recipes | user |
| GET | /recipe-api/recipes/{id} | user |
| POST/GET | /recipe-api/favorites | user |
| DELETE | /recipe-api/favorites/{id} | user |
| POST | /recipe-api/purchase | user |
| GET | /recipe-api/purchases | user |
| GET | /recipe-api/purchase/{id} | user |
| GET | /recipe-api/purchase/{id}/progress | user |
| POST | /recipe-api/steps/{id}/complete | user |

### Ошибки (строго по ТЗ)

- 401 `{"message":"Unauthenticated"}`
- 403 `{"message":"Forbidden for you"}`
- 422 `{"message":"Invalid fields","errors":{...}}`

## Админка

- Рецепты: CRUD, soft/force delete, фильтры, пагинация 5, миниатюры 350×200 + водяной знак
- Категории / Ингредиенты / Заказы
- Вход только для admin

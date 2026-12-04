# Техническая документация / Technical Documentation

**Проект:** Кухни мира  
**Чемпионат:** Профессионалы 2027 — Веб-технологии  
**Версия:** см. [`VERSION`](../VERSION)

---

## 1. Архитектура

```
professionals-web-technologies-2027/
├── module_a/          # Frontend (HTML/CSS only)
├── module_b/          # Backend Laravel (основной, для сдачи)
├── module_b_fastapi/  # Backend FastAPI (альтернатива, на свой риск)
├── module_v/          # SPA Vue 3
├── docs/              # Документация
└── docker-compose.yml
```

### Стек по модулям

| Модуль | Технологии |
|--------|------------|
| **A** | HTML5, CSS3 (Flex/Grid, CSS-переменные, :checked, @media print) |
| **B (Laravel)** | PHP 8.2+, Laravel 10/11/12, MySQL, Blade, Sanctum/Bearer |
| **B (FastAPI)** | Python 3.12, FastAPI, Uvicorn, Pydantic, SQLAlchemy async, Jinja2 |
| **V** | Vue 3, Vue Router, Pinia, WebSocket, JavaScript |

---

## 2. API (REST)

Базовый URL (FastAPI): `http://localhost:8000`  
Базовый URL (Laravel): `http://localhost:8080/api`

### Auth

| Метод | Путь | Тело | Ответ |
|-------|------|------|-------|
| POST | `/register` | `{email, password, name?}` | `201 {success}` |
| POST | `/auth` | `{email, password}` | `200 {token}` |

### Recipes

| Метод | Путь | Описание |
|-------|------|----------|
| GET | `/recipes` | Список (page, filters, sort) |
| GET | `/recipes/{id}` | Детали |
| POST | `/recipes` | Создать (multipart) |
| PUT | `/recipes/{id}` | Обновить |
| DELETE | `/recipes/{id}` | Soft-delete |

### Favorites / Purchase

| Метод | Путь |
|-------|------|
| POST/GET/DELETE | `/favorites` |
| POST | `/purchase` |
| GET | `/purchases` |
| GET | `/purchase/{id}` |
| GET | `/purchase/{id}/progress` |
| POST | `/steps/{id}/complete` |
| POST | `/webhook` |

### WebSocket

- Endpoint: `ws://localhost:8000/ws`
- Событие: `{ type: "new_recipe", recipe: { id, title, description } }`
- Keep-alive: клиент шлёт `ping`, сервер отвечает `pong`

---

## 3. База данных (3NF)

Основные таблицы:

- `users` (role: user | admin)
- `categories`, `ingredients`
- `recipes` (soft delete), `recipe_images`, `steps`
- `recipe_ingredients` (pivot)
- `favorites`, `purchases`, `step_completions`

---

## 4. Безопасность

- Пароли: bcrypt (passlib / Laravel Hash)
- API: Bearer JWT (python-jose / Sanctum)
- Админ API-токен не выдаётся через `/auth`
- Rate limit: 100 req/min (slowapi)
- Валидация: Pydantic / Form Request

---

## 5. Запуск

```bash
# Всё через Docker
docker compose up --build

# FastAPI локально
cd module_b_fastapi && uvicorn app.main:app --reload

# Laravel
cd module_b && php artisan serve

# Vue
cd module_v && npm run dev
```

Подробнее: [module_b_fastapi/README.md](../module_b_fastapi/README.md)

---

## 6. Тесты

```bash
cd module_b_fastapi
pytest tests/ -v
```

CI: `.github/workflows/ci.yml`

---

## 7. Версионирование

Файл [`VERSION`](../VERSION) — текущая semver-версия.  
История: [`CHANGELOG.md`](../CHANGELOG.md)

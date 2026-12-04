# Changelog

Все значимые изменения проекта документируются в этом файле.

Формат основан на [Keep a Changelog](https://keepachangelog.com/ru/1.1.0/),
проект следует [Semantic Versioning](https://semver.org/lang/ru/).

## [1.3.0] — 2026-12-04

### Добавлено

**Админка FastAPI (Jinja2)**
- Страница создания рецепта с загрузкой изображений: `/admin/recipes/create`
- Кнопка «+ Добавить рецепт» в списке рецептов
- Валидация: название ≤20, описание 50–250, минимум 2 фото
- Миниатюры 350×200 и водяной знак при создании из админки

**WebSocket**
- Вызов `notify_new_recipe` при создании рецепта через API (`POST /recipes`)
- Вызов `notify_new_recipe` при создании рецепта из админки
- Рассылка подключённым клиентам события `new_recipe`

**Vue i18n**
- Локали `ru` / `en` (`src/locales/`)
- Модуль `src/i18n.js` + сохранение языка в `localStorage`
- Компонент `LocaleSwitcher.vue` (переключатель RU | EN)

**Тесты**
- `tests/test_favorites_purchase.py` — favorites, purchase, webhook (401/422/404)

**Документация и wiki**
- Папка `wiki/`: Home, Getting Started, Modules, FAQ, Enable-GitHub-Wiki
- `RELEASE_NOTES_v1.3.0.md` — текст для GitHub Release
- `CONTRIBUTING.md`, `memory.md`, issue templates (Bug / Feature)
- `docs/TECHNICAL.md`, `docs/VERSION_INFO.md`, `docs/i18n.md`

**Ветки** (не слиты в main)
- `feature/fastapi-admin-ui`
- `feature/vue-i18n`
- `feature/websocket-notifications`

## [1.2.0] — 2026-12-04

### Добавлено
- Админ-панель на **Jinja2** для FastAPI (`/admin` — login, recipes, categories, ingredients, orders)
- Усиленный **WebSocket** (reconnect, ping/pong, `ConnectionManager`)
- Vue: `Notification.vue` + composable `useWebSocket.js`
- Полный CRUD рецептов в FastAPI API (POST / PUT / DELETE)
- Обработка изображений: миниатюры 350×200 + водяной знак (Pillow)
- Эндпоинты: favorites, purchase, purchases, progress, steps/complete, webhook
- Alembic (`alembic.ini`, `env.py`), seed-скрипт (`app/seed.py`)
- pytest: auth, recipes
- Rate limiting (`slowapi`), HTTP-логирование
- Корневой `docker-compose.yml` (FastAPI + Laravel + Vue + MySQL)
- CI (GitHub Actions), `.pre-commit-config.yaml`
- Blade-шаблоны админки Laravel
- `CHANGELOG.md`, `VERSION`, техническая документация

### Исправлено
- CI workflow («No jobs were run») — добавлен `workflow_dispatch`, упрощены jobs
- `requirements.txt`: asyncpg, httpx, pytest, passlib, python-jose, slowapi

## [1.1.0] — 2026-12-04

### Добавлено
- Альтернативный бэкенд **FastAPI + Uvicorn + Pydantic + SQLAlchemy**
- Docker для FastAPI-модуля
- Form Request классы (Laravel)
- Admin-контроллеры Laravel: recipes, categories, ingredients, orders
- Seeders с тестовыми данными (admin/user, категории, ингредиенты, Борщ, Плов)
- Прогресс по шагам: таблица `step_completions` + модель

## [1.0.0] — 2026-12-04

### Добавлено
- Монорепозиторий: `module_a/`, `module_b/`, `module_v/`
- Модуль А: HTML5 + CSS3 (слайдер, бургер, тёмная тема, print)
- Модуль Б: Laravel-скелет (модели, миграции, API-контроллеры)
- Модуль В: Vue 3 SPA (router, Pinia, views)
- Корневой README с планом и чеклистом

---

[1.3.0]: https://github.com/Nikolaj-Python/professionals-web-technologies-2027/compare/v1.2.0...v1.3.0
[1.2.0]: https://github.com/Nikolaj-Python/professionals-web-technologies-2027/compare/v1.1.0...v1.2.0
[1.1.0]: https://github.com/Nikolaj-Python/professionals-web-technologies-2027/compare/v1.0.0...v1.1.0
[1.0.0]: https://github.com/Nikolaj-Python/professionals-web-technologies-2027/releases/tag/v1.0.0

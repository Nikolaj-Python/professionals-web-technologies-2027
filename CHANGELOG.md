# Changelog

Все значимые изменения проекта документируются в этом файле.

Формат основан на [Keep a Changelog](https://keepachangelog.com/ru/1.1.0/),
проект следует [Semantic Versioning](https://semver.org/lang/ru/).

## [1.3.0] — 2026-12-04

### Добавлено
- Раздел **Wiki** в репозитории (`wiki/`): Home, Getting Started, Modules, FAQ
- Ветки: `feature/fastapi-admin-ui`, `feature/vue-i18n`, `feature/websocket-notifications`
- Документация: CONTRIBUTING, Bug Report / Feature templates, memory.md, i18n

## [1.2.0] — 2026-12-04

### Добавлено
- Админ-панель на **Jinja2** для FastAPI (`/admin`)
- Усиленный **WebSocket** (reconnect, ping/pong, уведомления о новых рецептах)
- Vue-компонент `Notification.vue` + composable `useWebSocket.js`
- Полный CRUD рецептов в FastAPI API
- Обработка изображений: миниатюры 350×200 + водяной знак
- Favorites, Purchase, Webhook, Progress по шагам
- Alembic, seed-скрипт, pytest
- Rate limiting (slowapi), логирование
- Docker-compose (FastAPI + Laravel + Vue + MySQL)
- CI (GitHub Actions), pre-commit hooks
- Blade-шаблоны админки (Laravel)
- Документация: CHANGELOG, CONTRIBUTING, VERSION, tech docs

### Исправлено
- CI workflow («No jobs were run») — добавлен `workflow_dispatch`
- Зависимости FastAPI: asyncpg, httpx, pytest, passlib, python-jose

## [1.1.0] — 2026-12-04

### Добавлено
- Альтернативный бэкенд **FastAPI + Uvicorn + Pydantic + SQLAlchemy**
- Docker для FastAPI
- Form Request классы (Laravel)
- Admin-контроллеры (Laravel): recipes, categories, ingredients, orders
- Seeders с тестовыми данными
- Прогресс по шагам (таблица `step_completions`)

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

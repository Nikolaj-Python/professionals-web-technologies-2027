# Changelog

Все значимые изменения проекта документируются в этом файле.

Формат основан на [Keep a Changelog](https://keepachangelog.com/ru/1.1.0/),
проект следует [Semantic Versioning](https://semver.org/lang/ru/).

## [1.4.0] — 2026-12-06

### Добавлено / доработано (Laravel по ТЗ)

**API**
- Префикс `/recipe-api/` (+ дубль `/api/`)
- Форматы ошибок: 401 Unauthenticated, 403 Forbidden for you, 422 Invalid fields
- Middleware `api.user` — админ с токеном получает 403
- Auth: register/login по правилам пароля из ТЗ; админу токен не выдаётся
- Recipes: фильтры, сортировка, пагинация, структурированный JSON
- Webhook: MD5 purchase_id, статусы paid/failed/expired, коды 408/409/419

**Админка**
- Страница входа с текстом «Неправильный логин или пароль»
- LoginController — только role=admin
- Редактирование рецепта (edit.blade.php): поля, default image, upload
- Маршруты web: login/logout + полный admin CRUD

**Инфра**
- `bootstrap/app.php` — alias middleware admin / api.user
- Exception Handler под форматы API
- README модуля B обновлён

## [1.3.0] — 2026-12-04

### Добавлено
- Jinja2 admin create recipe + upload
- WebSocket notify_new_recipe
- vue-i18n ru/en, LocaleSwitcher
- Тесты favorites/purchase/webhook
- wiki/, CONTRIBUTING, issue templates, memory.md
- Feature branches (не слиты)

## [1.2.0] — 2026-12-04

### Добавлено
- FastAPI admin Jinja2, WebSocket, CRUD API, images, favorites/purchase
- Docker-compose, CI, pre-commit, Blade admin (Laravel)

### Исправлено
- CI workflow_dispatch

## [1.1.0] — 2026-12-04

### Добавлено
- FastAPI skeleton, Laravel admin controllers, Form Requests, seeders, step_completions

## [1.0.0] — 2026-12-04

### Добавлено
- Монорепо module_a / module_b / module_v

---

[1.4.0]: https://github.com/Nikolaj-Python/professionals-web-technologies-2027/compare/v1.3.0...v1.4.0
[1.3.0]: https://github.com/Nikolaj-Python/professionals-web-technologies-2027/compare/v1.2.0...v1.3.0

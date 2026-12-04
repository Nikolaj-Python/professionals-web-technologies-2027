# Modules

## Module A — Frontend (HTML/CSS)

- Папка: `module_a/`
- Только HTML5 + CSS3, **без JavaScript**
- Слайдер, бургер-меню (`:checked`), тёмная тема, print-стили
- Адаптив: 1920 → 360 px

## Module B — Backend

### Основной (для сдачи): Laravel

- Папка: `module_b/`
- Admin CRUD, REST API, webhook, soft-delete
- Blade-шаблоны админки

### Альтернатива (на свой риск): FastAPI

- Папка: `module_b_fastapi/`
- FastAPI + Uvicorn + Pydantic + SQLAlchemy
- Jinja2-админка: `/admin`
- WebSocket: `/ws`

> В регламенте разрешены только Laravel, Django, Yii.

## Module V — SPA (Vue 3)

- Папка: `module_v/`
- Vue Router, Pinia, drag-and-drop constructor
- WebSocket-уведомления о новых рецептах
- Auth через Bearer token

# Release v1.3.0

**Дата:** 2026-12-04

## Как создать Release на GitHub

1. https://github.com/Nikolaj-Python/professionals-web-technologies-2027/releases/new
2. **Choose a tag** → введите `v1.3.0` → Create new tag
3. **Target:** `main`
4. **Title:** `v1.3.0`
5. Вставьте описание ниже → **Publish release**

---

## What's Changed

### Added
- Jinja2 admin: создание рецепта с upload изображений (`/admin/recipes/create`)
- WebSocket `notify_new_recipe` при создании рецепта (API + admin)
- vue-i18n (ru / en) + LocaleSwitcher
- Тесты: favorites, purchase, webhook
- Wiki-страницы в `wiki/`
- Feature branches: fastapi-admin-ui, vue-i18n, websocket-notifications
- Полный пакет документации (CHANGELOG, CONTRIBUTING, issue templates)

### Stack
- Laravel (primary) + FastAPI (alternative)
- Vue 3 SPA
- Docker Compose

**Full Changelog:** https://github.com/Nikolaj-Python/professionals-web-technologies-2027/blob/main/CHANGELOG.md

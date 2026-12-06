# Release v2.0.0

**Competition-ready monorepo** — Профессионалы 2027, Веб-технологии.

## Publish on GitHub

1. https://github.com/Nikolaj-Python/professionals-web-technologies-2027/releases/new
2. Tag: `v2.0.0` (create on publish), target `main`
3. Title: `v2.0.0 — Competition ready`
4. Paste this body → Publish

---

## Highlights

- **Module A:** 7 pages, required ids, CSS slider/burger, responsive, dark theme, print landmark
- **Module B (Laravel):** `/admin`, `/recipe-api/`, seed users, webhook MD5, error formats per TZ
- **Module V (Vue 3):** auth, Client header, catalog, favorites, purchases, constructor, i18n
- **Ops:** Docker Compose, SUBMIT checklist, wiki, CI workflow
- **Optional:** FastAPI under `module_b_fastapi/` (not for official grading)

## Accounts

| Role | Email | Password |
|------|-------|----------|
| admin | admin@champ2026.lan | champ2026 |
| user | user@champ2026.lan | Champ2026 |

## Before venue

1. Copy media/fonts from competition disk into `module_a/`
2. `php artisan migrate --seed` on venue MySQL
3. Install image library for 350×200 thumbs + watermark
4. Set `VITE_CLIENT_LOGIN` to your login; `npm run build`
5. Test Module A in Chrome with JavaScript disabled

See [SUBMIT_STATUS.md](SUBMIT_STATUS.md).

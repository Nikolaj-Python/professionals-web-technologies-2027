# Кухни мира / Открой Оренбуржье

Региональный этап **«Профессионалы» 2027** — компетенция **Веб-технологии**.

**Версия:** 1.7.0  
**Репозиторий:** https://github.com/Nikolaj-Python/professionals-web-technologies-2027

---

## Структура

```
├── module_a/           # Модуль А — HTML/CSS (без JS)
├── module_b/           # Модуль Б — Laravel (сдача)
├── module_b_fastapi/   # FastAPI (учебный)
├── module_v/           # Модуль В — Vue 3 SPA
├── docs/
├── wiki/
├── SUBMIT.md           # Чеклист сдачи
├── CHANGELOG.md
├── VERSION             # 1.7.0
└── docker-compose.yml
```

---

## Быстрый старт

```bash
docker compose up --build
```

| Сервис | URL |
|--------|-----|
| Laravel / admin | http://localhost:8080/admin |
| API | http://localhost:8080/recipe-api |
| Vue | http://localhost:5173 |

Учётки: `admin@champ2026.lan` / `champ2026` · `user@champ2026.lan` / `Champ2026`

Перед сдачей: **[SUBMIT.md](SUBMIT.md)**  
Релиз: **[RELEASE_NOTES_v1.7.0.md](RELEASE_NOTES_v1.7.0.md)**

---

## Версии 1.0 → 1.7

| Версия | Суть |
|--------|------|
| **1.7.0** | Полировка A (print/dark/adaptive), release notes |
| 1.6.0 | Docker, SUBMIT, README |
| 1.5.0 | Vue auth/favorites/purchases |
| 1.4.0 | Laravel API/admin по ТЗ |
| 1.3.0 | Wiki, WS, docs |
| 1.0–1.2 | Каркас + FastAPI |

Полный список: [CHANGELOG.md](CHANGELOG.md)

---

## Важно

На площадке для модуля B — только **Laravel / Django / Yii**.  
`module_b_fastapi/` не является основным вариантом сдачи.

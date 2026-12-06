# Кухни мира / Открой Оренбуржье

Региональный этап **«Профессионалы» 2027** — компетенция **Веб-технологии**.

**Версия:** 1.6.0  
**Репозиторий:** https://github.com/Nikolaj-Python/professionals-web-technologies-2027

---

## Структура

```
├── module_a/           # Модуль А — HTML/CSS (без JS)
├── module_b/           # Модуль Б — Laravel (сдача)
├── module_b_fastapi/   # FastAPI (учебный, на свой риск)
├── module_v/           # Модуль В — Vue 3 SPA
├── docs/               # Техдокументация
├── wiki/               # Wiki-страницы
├── SUBMIT.md           # Чеклист сдачи
├── CHANGELOG.md
├── VERSION
└── docker-compose.yml
```

---

## Быстрый старт

### Docker (Laravel + MySQL + Vue)

```bash
docker compose up --build
```

| Сервис | URL |
|--------|-----|
| Laravel / admin | http://localhost:8080/admin |
| API | http://localhost:8080/recipe-api |
| Vue | http://localhost:5173 |

FastAPI (опционально): `docker compose --profile fastapi up --build` → :8000

### Учётки

| Роль | Email | Пароль |
|------|-------|--------|
| admin | admin@champ2026.lan | champ2026 |
| user | user@champ2026.lan | Champ2026 |

---

## Модули

| Модуль | Стек | Документация |
|--------|------|----------------|
| **A** | HTML5 + CSS3 | `module_a/` |
| **B** | Laravel + MySQL | [module_b/README.md](module_b/README.md) |
| **V** | Vue 3 + Pinia | [module_v/README.md](module_v/README.md) |

Перед сдачей: **[SUBMIT.md](SUBMIT.md)** — полный чеклист.

---

## Версии

См. [CHANGELOG.md](CHANGELOG.md) и файл [VERSION](VERSION).

| Версия | Суть |
|--------|------|
| 1.6.0 | Docker, SUBMIT, корневой README |
| 1.5.0 | Vue: auth, favorites, purchases, Client header |
| 1.4.0 | Laravel API/admin по ТЗ |
| 1.3.0 | Wiki, WS, i18n skeleton |
| 1.0.0–1.2.0 | Каркас монорепо + FastAPI |

---

## Важно

Для модуля B на площадке разрешены только **Laravel, Django, Yii**.  
Каталог `module_b_fastapi/` — запасной/учебный.

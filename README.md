# Кухни мира / Открой Оренбуржье

**Версия 2.0.0** · Профессионалы 2027 · Веб-технологии

https://github.com/Nikolaj-Python/professionals-web-technologies-2027

---

## Модули

| | Папка | Стек | Сдача |
|---|--------|------|--------|
| **A** | `module_a/` | HTML5 + CSS3 | ✅ основной |
| **B** | `module_b/` | Laravel + MySQL | ✅ основной |
| **V** | `module_v/` | Vue 3 | ✅ основной |
| — | `module_b_fastapi/` | FastAPI | ❌ учебный |

---

## Быстрый старт

```bash
git clone https://github.com/Nikolaj-Python/professionals-web-technologies-2027.git
cd professionals-web-technologies-2027
docker compose up --build
```

| URL | Что |
|-----|-----|
| http://localhost:8080/admin | Laravel админка |
| http://localhost:8080/recipe-api | REST API |
| http://localhost:5173 | Vue SPA |

```
admin@champ2026.lan / champ2026
user@champ2026.lan  / Champ2026
```

Laravel локально:

```bash
cd module_b && composer install && php artisan migrate --seed && php artisan serve
```

Vue:

```bash
cd module_v && cp .env.example .env && npm install && npm run dev
```

---

## Документы

| Файл | Назначение |
|------|------------|
| [SUBMIT.md](SUBMIT.md) | Чеклист сдачи |
| [SUBMIT_STATUS.md](SUBMIT_STATUS.md) | Что уже закрыто / что добить |
| [CHANGELOG.md](CHANGELOG.md) | История версий |
| [RELEASE_NOTES_v2.0.0.md](RELEASE_NOTES_v2.0.0.md) | Как сделать GitHub Release |
| [docs/TECHNICAL.md](docs/TECHNICAL.md) | Техдокументация |

---

## Важно

На площадке для модуля B разрешены только **Laravel, Django, Yii**.  
Работы проверяют **на сервере**, нужен Git и осмысленные коммиты.

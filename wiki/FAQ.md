# FAQ

## Можно ли сдавать на FastAPI?

Официально — **нет**. В задании указаны Laravel, Django, Yii.  
FastAPI лежит в `module_b_fastapi/` как учебный/запасной вариант.

## Где версия проекта?

Файл [`VERSION`](../VERSION) в корне. Сейчас: **1.3.0**.  
История: [`CHANGELOG.md`](../CHANGELOG.md).

## Как запустить админку FastAPI?

http://localhost:8000/admin/login  
Логин: `admin@champ2026.lan` / `champ2026`

## Почему CI писал «No jobs were run»?

При первом добавлении workflow или если Actions выключены в Settings.  
Исправлено в 1.2.0 (`workflow_dispatch`).

## Где Wiki на GitHub?

Страницы лежат в папке [`wiki/`](../wiki/).  
Чтобы появилась вкладка Wiki: **Settings → Features → Wikis**.

## Какие ветки есть?

- `main` — основная
- `feature/fastapi-admin-ui`
- `feature/vue-i18n`
- `feature/websocket-notifications`

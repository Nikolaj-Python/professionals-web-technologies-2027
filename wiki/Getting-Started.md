# Getting Started

## Требования

- Docker + Docker Compose *(рекомендуется)*
- или: Python 3.12, Node 20, PHP 8.2+, MySQL 8

## Запуск всего стека

```bash
git clone https://github.com/Nikolaj-Python/professionals-web-technologies-2027.git
cd professionals-web-technologies-2027
docker compose up --build
```

| Сервис | URL |
|--------|-----|
| FastAPI | http://localhost:8000 |
| FastAPI Docs | http://localhost:8000/docs |
| FastAPI Admin | http://localhost:8000/admin/login |
| Laravel | http://localhost:8080 |
| Vue SPA | http://localhost:5173 |

## Учётки

| Роль | Email | Пароль |
|------|-------|--------|
| admin | admin@champ2026.lan | champ2026 |
| user | user@champ2026.lan | Champ2026 |

## Только FastAPI

```bash
cd module_b_fastapi
pip install -r requirements.txt
cp .env.example .env
python -m app.seed
uvicorn app.main:app --reload
```

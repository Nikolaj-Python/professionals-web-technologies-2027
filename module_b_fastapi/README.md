# Модуль Б — FastAPI (альтернативный стек)

> ⚠️ **На свой страх и риск**  
> В задании разрешены только Laravel / Django / Yii. FastAPI может не приняться.

## Стек

- **FastAPI** + **Uvicorn** (ASGI)
- **Pydantic** — валидация
- **SQLAlchemy 2.0** (async) + **asyncpg** / **aiomysql**
- **python-jose** + **passlib** — JWT и пароли
- **Pillow** — миниатюры + водяной знак
- **pytest** + **httpx** — тесты
- **slowapi** — rate limiting

## Быстрый старт

### Docker (рекомендуется)

```bash
cd module_b_fastapi
docker compose up --build
```

- API: http://localhost:8000  
- Docs: http://localhost:8000/docs  

### Локально

```bash
python -m venv venv
source venv/bin/activate   # Windows: venv\Scripts\activate
pip install -r requirements.txt

cp .env.example .env
# отредактируй DATABASE_URL

# миграции
alembic upgrade head

# сидер
python -m app.seed

# запуск
uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
```

## Пользователи

| Роль  | Email               | Пароль    |
|-------|---------------------|-----------|
| admin | admin@champ2026.lan | champ2026 |
| user  | user@champ2026.lan  | Champ2026 |

## Эндпоинты

| Метод | Путь | Доступ |
|-------|------|--------|
| POST | /register | публичный |
| POST | /auth | публичный |
| POST | /webhook | публичный |
| GET | /recipes | user |
| GET | /recipes/{id} | user |
| POST | /recipes | user (CRUD) |
| PUT | /recipes/{id} | user (CRUD) |
| DELETE | /recipes/{id} | user (CRUD) |
| POST/GET/DELETE | /favorites | user |
| POST | /purchase | user |
| GET | /purchases | user |
| GET | /purchase/{id} | user |
| GET | /purchase/{id}/progress | user |
| POST | /steps/{id}/complete | user |

## Тесты

```bash
pytest tests/ -v
```

## Переменные окружения (.env)

```
DATABASE_URL=mysql+aiomysql://user:password@localhost:3306/recipes
# или PostgreSQL:
# DATABASE_URL=postgresql+asyncpg://user:password@localhost:5432/recipes
SECRET_KEY=change-me-in-production
ACCESS_TOKEN_EXPIRE_MINUTES=1440
ALGORITHM=HS256
```

# Модуль Б — FastAPI (альтернативный стек)

> ⚠️ **На свой страх и риск**  
> В официальном задании разрешены только Laravel, Django и Yii.  
> FastAPI **не входит** в список. Используй только если готов к возможным рискам при проверке.

**Стек:** FastAPI + Uvicorn + Pydantic + SQLAlchemy + Alembic + MySQL

## Быстрый старт

```bash
cd module_b_fastapi

# Через Docker (рекомендуется)
docker compose up --build

# Или локально
python -m venv venv
source venv/bin/activate  # Windows: venv\Scripts\activate
pip install -r requirements.txt

# Настрой .env
cp .env.example .env

alembic upgrade head
python -m app.seed
uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
```

API docs: http://localhost:8000/docs

## Структура

```
module_b_fastapi/
├── app/
│   ├── main.py
│   ├── config.py
│   ├── database.py
│   ├── models/
│   ├── schemas/
│   ├── api/
│   ├── services/
│   └── seed.py
├── alembic/
├── requirements.txt
├── Dockerfile
└── docker-compose.yml
```

## Пользователи

| Роль  | Email                 | Пароль    |
|-------|-----------------------|---------|
| admin | admin@champ2026.lan   | champ2026 |
| user  | user@champ2026.lan    | Champ2026 |

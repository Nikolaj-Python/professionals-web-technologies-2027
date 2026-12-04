# Contributing / Участие в разработке

Спасибо, что хотите улучшить проект «Кухни мира» (чемпионат «Профессионалы» 2027, компетенция Веб-технологии).

## Языки проекта

| Часть | Язык |
|-------|------|
| Модуль А | HTML, CSS |
| Модуль Б (основной) | PHP (Laravel) |
| Модуль Б (альтернатива) | **Python** (FastAPI) |
| Модуль В | **JavaScript** (Vue 3) |
| Документация | Markdown (RU / EN) |
| CI / скрипты | YAML, Bash, **Python**, **JavaScript** |

## Как начать

1. Форкните репозиторий
2. Создайте ветку: `git checkout -b feature/my-feature`
3. Внесите изменения
4. Закоммитьте осмысленно: `git commit -m "feat: add recipe filter"`
5. Запушьте: `git push origin feature/my-feature`
6. Откройте Pull Request

## Стиль коммитов

Используем [Conventional Commits](https://www.conventionalcommits.org/):

- `feat:` — новая функциональность
- `fix:` — исправление бага
- `docs:` — документация
- `style:` — форматирование
- `refactor:` — рефакторинг
- `test:` — тесты
- `chore:` — сборка, CI, зависимости

## Проверки перед PR

```bash
# FastAPI
cd module_b_fastapi
pytest tests/ -v
ruff check app/

# Vue
cd module_v
npm run build
```

## Структура PR

- Краткое описание **что** и **зачем**
- Скриншоты (если UI)
- Ссылка на issue (если есть)

## Сообщения об ошибках

Используйте шаблон **Bug Report** (`.github/ISSUE_TEMPLATE/bug_report.md`).

## Вопросы

Открывайте Discussion или Issue с меткой `question`.

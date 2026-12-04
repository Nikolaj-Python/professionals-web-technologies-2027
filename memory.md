# Project Memory

Краткий контекст проекта для быстрой ориентировки (и для AI-ассистентов).

## Цель

Подготовка к региональному этапу чемпионата «Профессионалы» 2027, компетенция **Веб-технологии**.  
Три модуля: A (HTML/CSS), B (backend + admin + API), V (Vue SPA).

## Важные ограничения

- Модуль A: **без JavaScript**, только HTML + CSS
- Модуль B: разрешены только **Laravel, Django, Yii**  
  → FastAPI добавлен **на свой страх и риск** как параллельный стек
- Точные id элементов, форматы ошибок API, миниатюры 350×200 + водяной знак

## Текущая версия

`1.2.0` (см. `VERSION`, `CHANGELOG.md`)

## Структура

- `module_a/` — статика
- `module_b/` — Laravel (основной)
- `module_b_fastapi/` — FastAPI (альтернатива)
- `module_v/` — Vue 3
- `docs/` — техническая документация

## Учётки

| Роль | Email | Пароль |
|------|-------|--------|
| admin | admin@champ2026.lan | champ2026 |
| user | user@champ2026.lan | Champ2026 |

## Языки кода

- **Python** — FastAPI, тесты, seed, CI
- **JavaScript** — Vue 3, WebSocket-клиент
- PHP — Laravel
- HTML/CSS — Модуль A

## Последние крупные добавления

- Jinja2-админка FastAPI
- WebSocket + уведомления
- Docker-compose на весь стек
- CHANGELOG / CONTRIBUTING / Issue templates

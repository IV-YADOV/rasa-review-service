# Сервис «Оставьте отзыв» (PHP) — Docker Edition

Мини-сервис на PHP 8.3 + Apache, MySQL 8.0. Оценка 1–5 + необязательный комментарий.

## Быстрый старт в Docker
1. Установи Docker Desktop.
2. В корне проекта проверь `.env` (уже заполнен).
3. Запусти:
```bash
docker compose up --build
```
4. Открой:
- Форма: http://localhost:8000/?id=1001
- Заглушка: http://localhost:8000/?id=9999
- Adminer: http://localhost:8080 (Server: `db`, User: `reviews_user`, Pass: из `.env`, DB: `reviews`)

Отключить:
```bash
docker compose down
```
Сбросить БД:
```bash
docker compose down -v
```

## Что внутри
- PHP 8.3 + Apache (контейнер `app`), расширение `pdo_mysql`
- MySQL 8.0 (контейнер `db`) + автоинициализация `schema.sql` и `seed.sql`
- Adminer (контейнер `adminer`) для удобного просмотра БД

## Архитектура
- Модули: Config, Database, Repositories (Client/Review), Services (ReviewService), Validation, Security (CSRF)
- Простые шаблоны: `templates/*`
- Проверка клиента по `?id` → если нет — заглушка
- Сохранение оценки + комментария + IP/UA


MIT

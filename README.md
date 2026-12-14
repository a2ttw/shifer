# ТреЛоЛо

Я собрал учебное веб-приложение в стиле Trello. В нём есть регистрация и вход,
доски, колонки на доске и карточки в колонках. Фронтенд — SPA на React,
бэкенд — PHP + PostgreSQL, всё запускается в Docker.

## Запуск

Нужны Docker Desktop и Node.js. Из папки проекта в PowerShell:

```powershell
Copy-Item .env.example .env
docker compose up -d --build
docker compose exec -u www-data php composer install --no-cache
docker compose exec -u www-data php php ./src/console/build-backend.php
cd frontend; npm install; npm run build; cd ..
```

Адреса:

- приложение — http://127.0.0.1:8080
- PostgreSQL — 127.0.0.1:5433
- Prometheus — http://127.0.0.1:9090
- Grafana — http://127.0.0.1:3000 (`admin` / `admin`)

Мониторинг поднимается отдельно:

```powershell
docker compose -f compose.yaml -f compose.monitoring.yaml up -d
```

## Что реализовано

- Единое окружение на Docker: nginx, php-fpm, PostgreSQL, cron внутри php-контейнера.
- Eloquent, миграции и модели `users`, `boards`, `board_columns`, `cards`, `sessions`.
- Статический конфиг с зашифрованными значениями; ключ шифрования берётся из
  `CONFIG_CIPHER`. Перешифровать значение можно командой
  `php src/console/config-encrypt.php <значение>` внутри контейнера.
- Сессии хранятся в PostgreSQL, есть задача очистки старых сессий по крону.
- Monolog пишет логи; каждый HTTP-запрос попадает в канал `requests` вместе с
  телом ответа. Логи лежат в `/tmp/vyatgu-logs-<uid>/` внутри php-контейнера.
- API: пользователь ( register / login / logout / user ), доски, колонки,
  карточки. Все методы, кроме register и login, требуют авторизации.
  Колонки можно двигать влево/вправо, карточки — между колонками.
- Фронтенд: React Router, AuthProvider, страницы досок и колонок, создание
  досок/колонок/карточек, перетаскивание карточек, Zustand-сторы в `entities`.
- Prometheus собирает метрики запросов и операций с досками, в Grafana настроен
  дашборд «Обзор сервиса» и алерты.

## API

Все методы находятся под `/api/frontend/`, данные передаются JSON-ом.

| Метод | URL | Параметры |
| --- | --- | --- |
| GET | `/user` | — |
| POST | `/register` | `name`, `email`, `password` |
| POST | `/login` | `email`, `password` |
| GET | `/logout` | — |
| GET | `/boards` | — |
| POST | `/create-board` | `title`, `is_public` |
| POST | `/edit-board` | `board_id`, `title`, `is_public` |
| POST | `/delete-board` | `board_id` |
| GET | `/board-columns` | `board_id` |
| POST | `/create-board-column` | `board_id`, `title`, `color` |
| POST | `/edit-board-column` | `board_id`, `column_id`, `title`, `color` |
| POST | `/delete-board-column` | `board_id`, `column_id` |
| POST | `/move-board-column` | `board_id`, `column_id`, `direction` |
| GET | `/cards` | `board_id`, `column_id` (необязательно) |
| POST | `/create-card` | `board_id`, `column_id`, `title`, `content`, `color` |
| POST | `/edit-card` | `board_id`, `card_id`, `title`, `content`, `color` |
| POST | `/delete-card` | `board_id`, `card_id` |
| POST | `/move-card` | `board_id`, `card_id`, `column_id`, `sort_index` |

Пример вызова:

```powershell
Invoke-RestMethod -Uri 'http://127.0.0.1:8080/api/frontend/boards' -WebSession $s
```

## Тесты и проверки

```powershell
docker compose exec -u www-data php php ./vendor/bin/phpunit -c ./phpunit.xml
cd frontend; npm run lint; npm run arch; npm run build; cd ..
```

`$s` в примере выше — кука сессии, полученная через
`Invoke-RestMethod ... /api/frontend/login -SessionVariable s`.

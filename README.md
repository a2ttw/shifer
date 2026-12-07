# ТреЛоЛо

Учебное приложение: PHP + PostgreSQL на бэкенде, React (Vite) на фронтенде.
Есть регистрация/вход, доски и колонки, логирование запросов и мониторинг.

## Запуск

Нужны Docker Desktop и Node.js. В PowerShell из папки проекта:

```powershell
Copy-Item .env.example .env
docker compose up -d --build
docker compose exec -u www-data php composer install --no-cache
docker compose exec -u www-data php php ./src/console/build-backend.php
cd frontend; npm install; npm run build; cd ..
```

Если установлен `make`, то вместо этих команд: `make init && make up && make composer && make bb`.

Адреса:

- приложение — http://127.0.0.1:8080
- PostgreSQL — 127.0.0.1:5433
- Prometheus — http://127.0.0.1:9090
- Grafana — http://127.0.0.1:3000 (`admin` / `admin`)

Мониторинг поднимается отдельно:

```powershell
docker compose -f compose.yaml -f compose.monitoring.yaml up -d
```

Правки конфигов Prometheus применяются командой `make mon-reload`
или `docker compose -f compose.yaml -f compose.monitoring.yaml exec -T prometheus wget -qO- --post-data= http://127.0.0.1:9090/-/reload`.

## API

Все методы под `/api/frontend/`, нужен вход в аккаунт.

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
| POST | `/move-board-column` | `board_id`, `column_id`, `direction` (`left` / `right`) |

Пример:

```powershell
Invoke-RestMethod -Uri 'http://127.0.0.1:8080/api/frontend/register' -Method Post `
  -ContentType 'application/json' -Body '{"name":"Иван","email":"ivan@example.com","password":"password123"}'
```

## Конфиг и логи

`APPLICATION_ENV` задаёт окружение, `CONFIG_CIPHER` — ключ шифрования.
Значения в `app/src/config/database.php` зашифрованы этим ключом;
перешифровать значение можно через `php src/console/config-encrypt.php <значение>`
внутри контейнера.

Логи запросов пишутся внутри php-контейнера в `/tmp/vyatgu-logs-<uid>/requests.log`:

```powershell
docker compose exec php sh -c 'find /tmp -name requests.log -exec tail -n 20 {} \;'
```

## Мониторинг

Метрики приложения отдаёт `/metrics.php` (снаружи закрыт, доступен только
Prometheus через nginx:8081). Собираются HTTP-запросы, время ответа и
операции с досками/колонками. В Prometheus настроены алерты `TargetDown`,
`HighErrorRate`, `HighLatency`, `BoardsActivityStopped`; в Grafana есть
дашборд «Обзор сервиса». Проверка метрик:

```
http://127.0.0.1:9090/api/v1/query?query=boards_created_total
```

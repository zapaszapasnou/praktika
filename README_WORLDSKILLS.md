# WorldSkills Event Platform (Laravel 12)

## Запуск
```bash
# 1. БД и дамп (ВАЖНО: дамп до миграций — он создаёт таблицы events, sessions, registrations ...)
mysql -u root -e "CREATE DATABASE worldskills CHARACTER SET utf8 COLLATE utf8_general_ci"
mysql -u root worldskills < files/database/db-dump.sql

# 2. .env уже настроен (DB_DATABASE=worldskills, SESSION_DRIVER=file, CACHE_STORE=file, QUEUE_CONNECTION=sync)
php artisan migrate          # event_ratings, session_ratings (+ users, cache, jobs, sanctum)
php artisan db:seed          # пароли demo1/demo2 (bcrypt)
php artisan route:list
php artisan serve
```
Админка: http://localhost:8000/login — `demo1@worldskills.org / demopass1`, `demo2@worldskills.org / demopass2`.
API: http://localhost:8000/api/v1/events

## Что важно знать
* **Таблица `sessions` из дампа конфликтует с таблицей сессий Laravel.** Поэтому `SESSION_DRIVER=file`,
  а создание Laravel-таблицы `sessions` убрано из миграции `0001_01_01_000000_create_users_table.php`.
* `attendees.login_token` уже есть в дампе — отдельная миграция для токена не нужна. Пустая строка/NULL = токен не активен.
* 3НФ: `event_ratings.registration_id` и `session_ratings.session_registration_id` — участник и мероприятие/сессия
  определяются через регистрацию, поэтому не дублируются. Один рейтинг на регистрацию (UNIQUE), `rating` 1–5 (CHECK).
* Мультитенантность: любое мероприятие ищется только среди `$organizer->events()`, чужое → **404**. Сессии/комнаты/каналы
  проверяются через мероприятие. Guard `organizers`, hash в колонке `password_hash`.
* Заголовки `Cache-Control: no-store, no-cache, must-revalidate` на всех страницах админки (middleware `nocache`).
* `GET /api/v1/events`: даты в дампе — 2018–2020, поэтому по умолчанию отдаются **все** мероприятия по возрастанию даты.
  Чтобы отдавать только `date >= сегодня`: `API_ONLY_UPCOMING=true` в `.env`.
* Пересечение сессий в комнате: `existing.start < new.end AND existing.end > new.start` (встык — разрешено).
* Билет `amount`: «доступно» пока число регистраций на этот билет меньше лимита; регистрация идёт в транзакции с `lockForUpdate`.
* В регистрацию попадают только `session_ids` этого же мероприятия, остальные игнорируются.

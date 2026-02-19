# Submission Service — Платформа «Сбор работ на конкурс»

Laravel 12 приложение для управления конкурсными работами с ролями участников, жюри и администратора.

---

## Требования

- PHP 8.2+
- Composer
- SQLite или другая СУБД
- S3-совместимое хранилище (S3 / MinIO / Beget Cloud)
- SMTP-сервер для отправки email (опционально)

---

## Быстрый старт

### 1. Клонировать репозиторий и установить зависимости

```bash
git clone <repo-url> submission-service
cd submission-service
composer install
```

### 2. Настройка окружения (.env)

```bash
cp .env.example .env
php artisan key:generate
```

Отредактируйте `.env`:

#### База данных (SQLite по умолчанию)

```ini
DB_CONNECTION=sqlite
# Файл базы создаётся автоматически: database/database.sqlite
```

Для MySQL/PostgreSQL:

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=submission_service
DB_USERNAME=root
DB_PASSWORD=secret
```

#### S3 / MinIO

```ini
FILESYSTEM_DISK=s3

# Beget Cloud S3
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=
AWS_BUCKET=
AWS_ENDPOINT=
AWS_USE_PATH_STYLE_ENDPOINT=
```

Для локального **MinIO**:

```ini
FILESYSTEM_DISK=s3

AWS_ACCESS_KEY_ID=minioadmin
AWS_SECRET_ACCESS_KEY=minioadmin
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=submissions
AWS_ENDPOINT=http://localhost:9000
AWS_USE_PATH_STYLE_ENDPOINT=true
```

> MinIO должен быть запущен, бакет создан и доступен для записи.

#### Очередь

```ini
QUEUE_CONNECTION=database
```

#### Email (SMTP)

```ini
MAIL_MAILER=
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_ENCRYPTION=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME=
```

Для отладки без реальной отправки замените на:

```ini
MAIL_MAILER=log
```

---

### 3. Миграции и сидирование

```bash
# Создать файл SQLite (только для SQLite)
touch database/database.sqlite

# Запустить все миграции
php artisan migrate

# Создать тестовых пользователей
php artisan db:seed
```

---

### 4. Запуск очереди

Очередь обрабатывает два типа заданий:
- **ScanAttachmentJob** — проверяет загруженные файлы (тип, размер, расширение), ставит статус `scanned` или `rejected`
- **NotifyStatusChangedJob** — отправляет email при смене статуса submission

```bash
# Запуск воркера (оставить работать в отдельном терминале)
php artisan queue:work

# Или с параметрами
php artisan queue:work --tries=3 --timeout=60
```

> Без запущенного воркера загруженные файлы останутся в статусе `pending` и отправить submission будет невозможно.

---

### 5. Запуск приложения

#### Через Laravel Herd

Приложение автоматически доступно по адресу:
**http://submission-service.test**

#### Через встроенный сервер PHP

```bash
php artisan serve
```

Приложение будет доступно по адресу: **http://localhost:8000**

---

## Тестовые пользователи

После `php artisan db:seed`:

| Email | Пароль | Роль |
|-------|--------|------|
| `admin@example.com` | `password` | Администратор |
| `jury@example.com` | `password` | Жюри |
| `participant@example.com` | `password` | Участник |

Новые пользователи, зарегистрированные через форму, получают роль `participant` автоматически. Роль меняется администратором через раздел «Manage Users».

---

## Роли и возможности

| Действие | Участник | Жюри | Администратор |
|----------|:--------:|:----:|:-------------:|
| Просмотр конкурсов | ✓ | ✓ | ✓ |
| Создание submission | ✓ | — | — |
| Загрузка файлов | ✓ | — | — |
| Просмотр submissions | только свои | все | все |
| Смена статуса submission | — | ✓ | ✓ |
| Комментарии | ✓ | ✓ | ✓ |
| Управление конкурсами | — | — | ✓ |
| Управление ролями пользователей | — | — | ✓ |

---

## Статусы submission и переходы

```
draft ──(участник: submit)──► submitted ──► needs_fix
                                  │
                                  ├──────────► accepted
                                  └──────────► rejected

needs_fix ──(участник: submit)──► submitted
```

- Редактировать submission можно только в статусах `draft` и `needs_fix`
- Отправка на проверку требует минимум одного файла со статусом `scanned`
- Переводить статус может только жюри или администратор, только из `submitted`

---

## Файлы и S3

- Все файлы хранятся только в S3-совместимом хранилище
- В базе данных хранятся только метаданные и `storage_key`
- Максимум **3 файла** на одну submission
- Максимальный размер одного файла: **10 MB**
- Разрешённые форматы: `pdf`, `zip`, `png`, `jpg`
- Скачивание через временный signed URL (действителен 5 минут)

После загрузки файл помещается в очередь (`ScanAttachmentJob`). Статус файла меняется с `pending` на `scanned` или `rejected` после обработки воркером.

---

## Запуск тестов

```bash
php artisan test --compact
```

---

## Структура проекта

```
app/
├── Enums/
│   ├── AttachmentStatus.php     # pending | scanned | rejected
│   ├── SubmissionStatus.php     # draft | submitted | needs_fix | accepted | rejected
│   └── UserRole.php             # participant | jury | admin
├── Http/
│   ├── Controllers/
│   │   ├── Admin/UserController.php
│   │   ├── Auth/LoginController.php
│   │   ├── Auth/RegisterController.php
│   │   ├── AttachmentController.php
│   │   ├── CommentController.php
│   │   ├── ContestController.php
│   │   └── SubmissionController.php
│   ├── Middleware/EnsureUserHasRole.php
│   └── Requests/                # 9 FormRequest классов
├── Jobs/
│   ├── NotifyStatusChangedJob.php
│   └── ScanAttachmentJob.php
├── Mail/SubmissionStatusChanged.php
├── Models/
│   ├── Attachment.php
│   ├── Contest.php
│   ├── Submission.php
│   ├── SubmissionComment.php
│   └── User.php
├── Policies/
│   ├── ContestPolicy.php
│   └── SubmissionPolicy.php
└── Services/
    ├── AttachmentService.php    # upload, markScanned, reject, temporaryDownloadUrl
    └── SubmissionService.php    # create, update, submit, changeStatus, addComment
```
# submission-service

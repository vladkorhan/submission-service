# Submission Service — Платформа «Сбор работ на конкурс»

Веб-приложение на Laravel для управления конкурсными работами с ролями участников, жюри и администратора.

---

## Требования

- PHP 8.2+
- Composer
- SQLite (по умолчанию) или другая СУБД
- S3-совместимое хранилище (S3 / MinIO)
- Очереди Laravel

---

## Установка и запуск

### 1. Установка зависимостей

```bash
composer install
```

### 2. Настройка окружения

```bash
cp .env.example .env
php artisan key:generate
```

Для SQLite:

```ini
DB_CONNECTION=sqlite
```

Создать файл базы:

```bash
touch database/database.sqlite
```

---

### 3. Миграции и тестовые данные

```bash
php artisan migrate
php artisan db:seed
```

---

### 4. Очередь

Очередь обрабатывает:

- ScanAttachmentJob — проверка файлов
- NotifyStatusChangedJob — уведомление о смене статуса

Запуск:

```bash
php artisan queue:work
```

---

### 5. Запуск приложения

```bash
php artisan serve
```

Приложение будет доступно по адресу:

```
http://localhost:8000
```

---

## Тестовые пользователи

После выполнения `db:seed` доступны:

| Email | Пароль | Роль |
|-------|--------|------|
| admin@example.com | password | admin |
| jury@example.com | password | jury |
| participant@example.com | password | participant |

---

## Роли

### Участник
- Создаёт submission
- Загружает до 3 файлов
- Редактирует submission в статусах `draft` и `needs_fix`
- Видит только свои работы

### Жюри
- Видит все submissions
- Меняет статус (`submitted → needs_fix / accepted / rejected`)
- Оставляет комментарии

### Администратор
- Управляет конкурсами
- Управляет пользователями и ролями
- Имеет доступ ко всем submissions

---

## Статусы submission

```
draft → submitted → needs_fix
                 → accepted
                 → rejected
```

Правила:

- Отправка возможна только при наличии хотя бы одного файла со статусом `scanned`
- Редактирование доступно только в `draft` и `needs_fix`
- Смена статуса доступна только жюри или администратору

---

## Работа с файлами

- Хранение — только в S3-совместимом хранилище
- В базе сохраняется только metadata и storage_key
- Максимум 3 файла
- До 10 MB
- Разрешённые форматы: pdf, zip, png, jpg
- Скачивание через временный signed URL

---

## Архитектура

- Тонкие контроллеры
- Валидация через FormRequest
- Сервисный слой:
  - SubmissionService
  - AttachmentService
- Jobs:
  - ScanAttachmentJob
  - NotifyStatusChangedJob
- Политики доступа
- Enum для ролей и статусов

---

## Запуск тестов

```bash
php artisan test
```

---

## Структура проекта

```
app/
├── Http/
├── Models/
├── Services/
├── Jobs/
├── Policies/
└── Enums/
```
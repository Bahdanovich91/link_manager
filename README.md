# Link Manager

Приложение для создания коротких ссылок и отслеживания переходов.

## Возможности

- Регистрация и авторизация пользователей (Filament)
- Создание коротких ссылок
- Перенаправление по короткой ссылке
- Сохранение статистики переходов
- Просмотр своих ссылок
- Просмотр количества переходов и истории посещений
- Удаление ссылок

## Стек

- PHP 8.3
- Laravel 13
- Filament v3
- MySQL 8
- Docker
- Nginx

## Запуск проекта

Склонировать репозиторий:

```bash
git clone https://github.com/Bahdanovich91/link_manager.git
cd link_manager
```

Запустить контейнеры:

```bash
docker compose up -d --build
```

Выполнить миграции:

```bash
docker compose exec app php artisan migrate
```

Открыть приложение:

```
http://localhost:8080
```

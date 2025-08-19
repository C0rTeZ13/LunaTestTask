## Описание
Проект реализован с использованием Docker и Laravel. Для запуска используется Docker Compose.

## Настройка окружения
Перед запуском создайте файл `.env` на основе `.env.example` и при необходимости настройте параметры окружения.

## Запуск проекта
Команда для сборки и запуска проекта:
```bash
docker compose up -d --build
```

В результате будет поднято три контейнера:
- **mkk-app-1**,
- **mkk-webserver-1**,
- **mkk-db-1**

Выполнить миграции и заполнить БД данными для ручного тестирования:
```bash
docker exec mkk-app-1 php artisan migrate
docker exec mkk-app-1 php artisan db:seed
```

## Интерактивная документация Swagger
Доступна по адресу:
```bash
http://localhost:8000/api-docs
```

## Тесты
Для запуска:
```bash
docker exec mkk-app-1 php artisan migrate --env=testing
docker exec mkk-app-1 composer test
```
Для реализации фабрик используется пакет Ensi: [laravel-test-factories](https://github.com/ensi-platform/laravel-test-factories/tree/master).

Для реализации пагинации и расширения возможности spatie/laravel-query-builder также используются расширения Ensi.
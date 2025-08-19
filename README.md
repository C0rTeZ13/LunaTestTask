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
- **luna-app-1**,
- **luna-webserver-1**,
- **luna-db-1**

Выполнить миграции и заполнить БД данными для ручного тестирования:
```bash
docker exec luna-app-1 php artisan migrate
docker exec luna-app-1 php artisan db:seed
```

## Интерактивная документация Swagger
Доступна по адресу:
```bash
http://localhost:8000/api-docs
```

## Описание ключевых эндпоинтов по требованиям
### 1. POST /organizations:search
Реализует согласно требованиям поиск по:
- списку всех организаций находящихся в конкретном здании;
- списку всех организаций, которые относятся к указанному или дочернему виду деятельности вплоть до 3-х;
- названию организации (частичному и полному).
Примеры для поиска:
- "sort": ["created_at", "name", "-id"]
- "filter": {"building_id": 1, "activity_id": 6, "name": "ООО"}
### 2. POST /organizations:in-region
Реализует согласно требованиям поиск по заданной прямоугольной области.
### 3. GET /organizations/{id}
Реализует согласно требованиям вывод информации об организации по её идентификатору.

## Тесты
Для запуска:
```bash
docker exec luna-app-1 php artisan migrate --env=testing
docker exec luna-app-1 composer test
```
Для реализации фабрик используется пакет Ensi: [laravel-test-factories](https://github.com/ensi-platform/laravel-test-factories/tree/master).

Для реализации пагинации и расширения возможности spatie/laravel-query-builder также используются расширения Ensi.
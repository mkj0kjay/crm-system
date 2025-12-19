# CRM-система

Простая CRM для работы с заявками клиентов.

## Требования

- PHP 8.4+
- Composer
- SQLite или MySQL

## Установка

```bash
git clone <repo>
cd crm-system
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Откройте http://localhost:8000

## Docker

```bash
docker-compose up -d
docker-compose exec app php artisan migrate --seed
```

Откройте http://localhost:8080

## Вход в админку

- **Email:** admin@example.com
- **Пароль:** password
- **URL:** http://localhost:8000/admin/tickets

## Виджет обратной связи

Виджет доступен по адресу `/widget`. Для встраивания на сайт используйте iframe:

```html
<iframe src="http://localhost:8000/widget" width="100%" height="500"></iframe>
```

## API

Создать заявку:

```
POST /api/tickets

{
    "name": "Иван",
    "email": "ivan@example.com",
    "subject": "Тема",
    "message": "Текст сообщения"
}
```

Статистика: `GET /api/tickets/statistics`

Документация по API (Swagger yaml) /api.yaml

## Тесты

```bash
php artisan test
```

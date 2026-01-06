# Products Manager API

RESTful API for managing products with multi-currency support built with Laravel.

## Features

- CRUD operations for products
- Multi-currency product pricing
- Real-time currency exchange rate synchronization
- Repository pattern with DTOs

## Setup

1. Install dependencies:
```bash
composer install
```

2. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

Add to `.env`:
```env
EXCHANGERATE_API_BASE_URL=https://v6.exchangerate-api.com/v6
EXCHANGERATE_API_KEY=your-api-key-here
```

3. Run migrations:
```bash
php artisan migrate
```

4. Sync currencies:
```bash
php artisan currencies:sync
```

5. Start server:
```bash
php artisan serve
```

## API Documentation

Import `postman_collection.json` into Postman for complete API documentation and examples.

## Currency Sync

Sync exchange rates daily (automated) or manually:
```bash
php artisan currencies:sync
```

## Testing

Run tests:
```bash
php artisan test
```

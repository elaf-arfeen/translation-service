# Translation API

## Requirements

- Docker
- Docker Compose

---

## Setup & Run

### 1. Clone & configure environment

```bash
cp .env.example .env
```

Update these in `.env`:

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=translation_service
DB_USERNAME=root
DB_PASSWORD=root

CACHE_DRIVER=redis
REDIS_HOST=redis
REDIS_PORT=6379
```

---

### 2. Build Docker containers

```bash
docker compose build --no-cache
```

---

### 3. Start containers

```bash
docker compose up -d
```

Verify all containers are running:

```bash
docker compose ps
```

### 4. Install dependencies

```bash
docker compose exec app composer install
```

---

### 5. Generate app key

```bash
docker compose exec app php artisan key:generate
```

---

### 6. Run migrations

```bash
docker compose exec app php artisan migrate
```

---

### 7. Seed database (100k+ records)

```bash
docker compose exec app php artisan db:seed --class=TranslationSeeder
```

> This seeds 100,000 translations with tags and languages. Takes time.

---

### 8. Run tests

```bash
# All tests
docker compose exec app php artisan test

# Unit tests only
docker compose exec app php artisan test --testsuite=Unit

# Feature tests only
docker compose exec app php artisan test --testsuite=Feature

# Performance tests only
docker compose exec app php artisan test --filter=TranslationPerformanceTest

# With coverage report
docker compose exec app php artisan test --coverage
```

---

## API Endpoints

### Resource Transation for CRUD Operation

```bash
GET/PUT/POST/DELETE /api/v1/translations
```


### Search Translations

```bash
GET /api/v1/translation
```

| Param      | Type   | Description                     |
|------------|--------|---------------------------------|
| key        | string | Exact key match                 |
| content    | string | Fulltext search in content      |
| tags[]     | array  | Filter by tag names             |
| per_page   | int    | Results per page (10-100)       |
| cursor     | string | Cursor for next/prev page       |

**Example:**

```bash
curl -X GET "http://localhost:8000/api/v1/translation?tags[]=web&per_page=25" \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Accept: application/json"
```

---




### Export Translations

```bash
GET /api/v1/translation/export
```

| Param    | Type   | Description                |
|----------|--------|----------------------------|
| key      | string | Filter by exact key        |
| content  | string | Filter by content          |
| tags[]   | array  | Filter by tag names        |

**Example:**

```bash
curl -X GET "http://localhost:8000/api/v1/translation/export" \
     -H "Authorization: Bearer YOUR_TOKEN" \
     -H "Accept: application/json"
```

---

## Useful Docker Commands

```bash
# Stop all containers
docker compose down

# View app logs
docker compose logs app

# Tail logs in real time
docker compose logs -f app

# Access app container shell
docker compose exec app bash

# Access MySQL shell
docker compose exec mysql mysql -u root -psecret translation_db

# Clear all caches
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:clear

# Fresh migration with seeder
docker compose exec app php artisan migrate:fresh --seed --seeder=TranslationSeeder
```

---

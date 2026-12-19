## English summary

**CMS REST API** built with Laravel 13 and SQLite as a **modular monolith**, using the Repository pattern and Laravel Actions. It exposes CRUD endpoints for users, categories and articles, with token-based authentication (Laravel Sanctum) and user roles (admin, editor).

### Architecture overview

```
app/Modules/
  IAM/        users and authentication: Actions, Contracts, DataObjects, Models, Repositories, Routes, Providers, tests
  Content/    categories and articles: Actions, Contracts, DataObjects, Models, Repositories, Routes, Providers, tests
```

- Each module owns its Actions (one per use case), repository contracts and implementations, DTOs, models, routes and service provider.
- Authentication uses Laravel Sanctum bearer tokens (`POST /api/auth/login`).
- Tests are written with Pest (`php vendor/bin/pest`).

*The original documentation (setup, credentials, endpoints) continues below in Spanish.*

---

# CMS API

Laravel 13 + SQLite. Monolito modular con Repository Pattern y Laravel Actions.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

## Correr

```bash
php artisan serve
```

## Tests

```bash
php vendor/bin/pest
```

## Credenciales

| Email | Password | Rol |
|---|---|---|
| admin@devactiva.com | password | admin |
| editor@devactiva.com | password | editor |

## Ver la base de datos

El archivo de la DB es `database/database.sqlite`. Para abrirlo con DBeaver: nueva conexión, elegir SQLite, y apuntar al archivo. Desde ahí se pueden ver las tablas y datos después de correr las migraciones y el seeder.

## Probar la API

Los endpoints se pueden probar desde Postman. Para los que requieren autenticación, primero hacer POST a `/api/auth/login` con el body `{"email":"...","password":"..."}`, copiar el token que devuelve y usarlo en el header `Authorization: Bearer <token>`.

## Endpoints

```
POST   /api/auth/login
POST   /api/auth/logout

GET    /api/users
POST   /api/users
GET    /api/users/{id}
PUT    /api/users/{id}
DELETE /api/users/{id}

GET    /api/categories
POST   /api/categories
GET    /api/categories/{id}
PUT    /api/categories/{id}
DELETE /api/categories/{id}

GET    /api/articles
POST   /api/articles
GET    /api/articles/{id}
PUT    /api/articles/{id}
DELETE /api/articles/{id}
```

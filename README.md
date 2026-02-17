# Event Booking System (Backend)

## Overview
A robust backend system for an Event Booking platform, built with Laravel 10+. This system manages users, events, tickets, bookings, and payments, featuring Role-Based Access Control (RBAC), atomic transactions, and automated testing.

## Docker Support (Optional but Recommended)

This project includes a `docker-compose.yml` (via Laravel Sail) for easy setup.

1. **Start Containers**
   ```bash
   ./vendor/bin/sail up -d
   ```

2. **Run Migrations & Seed**
   ```bash
   ./vendor/bin/sail artisan migrate --seed
   ```

3. **Run Tests**
   ```bash
   ./vendor/bin/sail test
   ```

## CI/CD
A GitHub Actions workflow is included in `.github/workflows/laravel.yml` to automatically run tests and code style checks (Pint) on every push/PR.

## Tech Stack
- **Framework:** Laravel 12.x
- **Language:** PHP 8.2+
- **Database:** SQLite (default) / MySQL
- **Authentication:** Laravel Sanctum
- **Architecture:** Clean Architecture principles, SOLID
- **Testing:** PHPUnit (Feature & Unit tests)

## Features
- **Authentication:** Register, Login, Logout, Me (Sanctum)
- **RBAC:** Roles for Admin, Organizer, Customer
- **Events:** Create, List (Cache + Filters), Update, Delete
- **Tickets:** Manage tickets per event
- **Bookings:** Prevent double booking (Atomic Locks + DB Transactions), Cancel
- **Payments:** Mock payment service, Transaction handling
- **Notifications:** Queued notifications for confirmed bookings

## Setup Instructions

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd test-developer-lavarel
   ```

2. **Install Dependencies**
   ```bash
   composer install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database & Migrations**
   Ensure your database configuration in `.env` is correct. For SQLite (default):
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```
   *The seeder populates the database with:*
   - 2 Admins
   - 3 Organizers
   - 10 Customers
   - 5 Events
   - 15 Tickets
   - 20 Bookings

5. **Run Queue Worker** (for notifications)
   ```bash
   php artisan queue:work
   ```

6. **Serve the Application**
   ```bash
   php artisan serve
   ```

## Running Tests
Run the full test suite (Feature and Unit tests):
```bash
php artisan test
```

## API Endpoints

### Auth
- `POST /api/register`
- `POST /api/login`
- `POST /api/logout` (Auth)
- `GET /api/me` (Auth)

### Events
- `GET /api/events` (Filter by `date`, `title`)
- `GET /api/events/{id}`
- `POST /api/events` (Auth: Organizer/Admin)
- `PUT /api/events/{id}` (Auth: Organizer/Admin)
- `DELETE /api/events/{id}` (Auth: Organizer/Admin)

### Tickets
- `POST /api/events/{event_id}/tickets` (Auth: Organizer/Admin)
- `PUT /api/tickets/{id}` (Auth: Organizer/Admin)
- `DELETE /api/tickets/{id}` (Auth: Organizer/Admin)

### Bookings
- `POST /api/tickets/{id}/bookings` (Auth)
- `GET /api/bookings` (Auth)
- `PUT /api/bookings/{id}/cancel` (Auth)

### Payments
- `POST /api/bookings/{id}/payment` (Auth)
- `GET /api/payments/{id}` (Auth)

## Architecture Decisions
- **Middleware:** `RoleMiddleware` for RBAC, `PreventDoubleBookingMiddleware` for concurrency control.
- **Traits:** `CommonQueryScopes` for reusable query logic.
- **Services:** `PaymentService` isolated for payment logic (mocked).
- **Concurrency:** Uses `Cache::lock` and DB `lockForUpdate` to prevent race conditions during booking.
- **Caching:** Event listing is cached with 60s TTL; cleared on modifications.

## Postman Collection
Import `postman_collection.json` into Postman to test the API endpoints.

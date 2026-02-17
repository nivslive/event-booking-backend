# Backend Developer Skill Test – Set 2 (Solution)

This repository contains the solution for the **Backend Developer Skill Test – Set 2**.
It is a complete **Event Booking System** API built with **Laravel 12**, designed to demonstrate backend proficiency, architectural patterns, and testing strategies within a 4-hour timeline.

## 📋 Task Brief & Compliance

The system was built following the strict requirements of the test. Below is a breakdown of how each section was implemented:

### ✅ Section 1: Database & Models (20%)
- **Models**: `User`, `Event`, `Ticket`, `Booking`, `Payment` created with correct relationships.
- **Schema**:
  - `User`: Includes `role` (admin/organizer/customer) and `phone`.
  - `Event`: Linked to Organizer (`created_by`).
  - `Booking`: Status management (pending/confirmed/cancelled).
  - `Payment`: Linked to Booking with status tracking.
- **Migrations & Seeding**: Full database schema with robust seeders generating:
  - 2 Admins
  - 3 Organizers
  - 10 Customers
  - 5 Events
  - 15 Tickets
  - 20 Bookings

### ✅ Section 2: Authentication & Authorization (15%)
- **Auth**: Implemented using **Laravel Sanctum** (Register, Login, Logout, Me).
- **RBAC (Role-Based Access Control)**:
  - `RoleMiddleware` ensures strict access:
    - **Admin**: Full access.
    - **Organizer**: Manage *own* events/tickets.
    - **Customer**: Book tickets, view own history.

### ✅ Section 3: API Development (25%)
- **RESTful Endpoints**: Full CRUD operations with proper HTTP status codes (200, 201, 403, 404, 422).
- **Features**:
  - Pagination, Search (by Title), and Filtering (by Date) for Events.
  - Nested resource controllers (e.g., `POST /api/events/{id}/tickets`).
  - Validation using Form Requests.

### ✅ Section 4: Middleware, Services & Traits (10%)
- **Middleware**: `PreventDoubleBookingMiddleware` uses **Atomic Locks** (`Cache::lock`) to prevent race conditions during booking.
- **Service**: `PaymentService` handles payment logic (mocked success/failure).
- **Trait**: `CommonQueryScopes` implements reusable `filterByDate` and `searchByTitle` logic.

### ✅ Section 5: Notifications, Queues & Caching (10%)
- **Notifications**: `BookingConfirmedNotification` is queued (`ShouldQueue`) for background processing.
- **Caching**: Event listing is cached (Redis/File) with 60s TTL and auto-invalidated on updates.

### ✅ Section 6: Testing (15%)
- **Coverage**: **100% Pass Rate** (38 Tests, 86 Assertions).
- **Scope**:
  - **Feature Tests**: Auth, Event flows, Booking concurrency, Payment processing.
  - **Unit Tests**: Models, Relationships, Service classes.

### ✅ Section 7: Documentation (5%)
- **Deliverables**:
  - `README.md` (this file).
  - `postman_collection.json` (API collection).
  - `docker-compose.yml` (Sail support).
  - GitHub Actions (CI/CD).

---

## 🚀 Tech Stack & Best Practices

- **Framework**: Laravel 12.x (PHP 8.2+)
- **Database**: SQLite (Testing/Dev), MySQL (Production ready)
- **Code Quality**: Laravel Pint (PSR-12 compliance)
- **DevOps**: Docker (Sail), GitHub Actions (CI)

## 🛠️ Setup Instructions

### Option A: Using Docker (Recommended)
Pre-requisite: Docker installed.

1. **Start Containers**
   ```bash
   ./vendor/bin/sail up -d
   ```
2. **Setup Database** (Migrations + Seeders)
   ```bash
   ./vendor/bin/sail artisan migrate --seed
   ```
3. **Run Tests**
   ```bash
   ./vendor/bin/sail test
   ```

### Option B: Local PHP Setup
Pre-requisite: PHP 8.2+, Composer, SQLite.

1. **Install Dependencies**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
2. **Setup Database**
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```
3. **Run Server**
   ```bash
   php artisan serve
   ```
4. **Run Queue Worker** (for notifications)
   ```bash
   php artisan queue:work
   ```

## 🧪 Testing

The project maintains a high test coverage to ensure robustness.

```bash
php artisan test
```

**Key Test Scenarios Covered:**
- **Concurrency**: Users cannot book more tickets than available (Race condition protection).
- **Security**: Customers cannot create events; Organizers cannot edit others' events.
- **Logic**: Payments cannot be processed for cancelled bookings.

## 📂 API Documentation

Import the included `postman_collection.json` file into Postman to test all endpoints.

**Base URL**: `http://localhost:8000`

### Key Endpoints
| Method | Endpoint | Access | Description |
|:---|:---|:---|:---|
| POST | `/api/login` | Public | Authenticate user |
| GET | `/api/events` | Public | List events (Cached) |
| POST | `/api/events` | Organizer/Admin | Create Event |
| POST | `/api/tickets/{id}/bookings` | Customer | Book Ticket (Atomic) |
| POST | `/api/bookings/{id}/payment` | Customer | Process Payment |

---
**Author**: [nivslive](https://github.com/nivslive)

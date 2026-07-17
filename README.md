# Orbit Company Backend task

A robust, secure, and production-ready RESTful API built with **Laravel 11** and **MySQL** as part of the Orbit Company Backend task.

The project follows modern backend development practices by implementing a clean architecture using the **Repository-Service Pattern**, secure middleware, polymorphic media management, dedicated validation layers, and optimized database performance.

---

## 🚀 Features

### Clean Architecture

* Repository-Service Pattern
* Thin Controllers
* SOLID Principles
* Maintainable & Testable Codebase

### Media Management

* Polymorphic Media Relationships
* Custom `HasCustomMedia` Trait
* Image & File Upload Support
* Automatic Storage Cleanup on Model Deletion

### Request Validation

* Dedicated Form Requests
* Strict Validation Rules
* Route-Aware Unique Validation
* Centralized Validation Logic

### API Resources

* Clean JSON Responses
* Hidden Internal Database Fields
* Consistent Payload Structure
* Decimal Formatting using Custom Casts

### Performance Optimization

* Optimized Eager Loading
* `relationLoaded()` Checks
* Prevention of N+1 Query Problems

### Security

Custom `SecurityMiddleware` provides:

* HTTPS Enforcement (Production)
* Removal of Sensitive Server Headers
* X-Frame-Options
* X-Content-Type-Options
* Referrer-Policy
* Content Security Policy (CSP)
* Permissions Policy
* Server Fingerprinting Protection

---

## 🏗️ Project Architecture

```
app/
├── Http/
│   ├── Controllers/
│   ├── Middleware/
│   ├── Requests/
│   └── Resources/
├── Interfaces/
├── Models/
├── Repositories/
├── Services/
└── Traits/
```

The project follows the **Repository-Service Pattern**, where controllers remain lightweight, repositories manage data access, and services encapsulate business logic.

---

## 🛠️ Tech Stack

| Technology | Version |
| ---------- | ------- |
| PHP        | 8.2+    |
| Laravel    | 11.x    |
| MySQL      | 8.x     |
| Composer   | Latest  |

---

## ⚙️ Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd <project-folder>
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Configure Environment

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure Database

Update your database credentials inside the `.env` file.

### 6. Run Migrations & Seeders

```bash
php artisan migrate --seed
```

### 7. Create Storage Link

```bash
php artisan storage:link
```

### 8. Start the Development Server

```bash
php artisan serve
```

---

## 📡 API

Example Endpoint

```http
GET /api/categories
```

Example Response

```json
{
    "data": [
        {
            "id": 1,
            "name": "Electronics"
        }
    ]
}
```

---

## 🔒 Security

The application includes multiple security enhancements:

* HTTPS Enforcement
* Strict Content Security Policy
* Secure Browser Headers
* Permissions Policy
* Referrer Policy
* Hidden Server Information
* Protection Against Server Fingerprinting

---

## 📖 Code Standards

The project follows modern PHP development standards:

* PSR-12 Coding Standard
* PHPDoc Documentation
* Strict Typing
* SOLID Principles
* Clean Architecture
* Repository-Service Pattern

---



## 📄 License

This project was developed exclusively as part of the **Orbit Company Backend task** and is intended for evaluation purposes.

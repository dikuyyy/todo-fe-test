# Task Management REST API

Simple RESTful API untuk manajemen task dengan token-based authentication.

## Tech Stack

- **Framework**: PHP Laravel
- **Database**: PostgreSQL
- **Authentication**: Simple Token-based (Bearer Token)

## Quick Start

### Prerequisites

- PHP 8.2+
- Composer
- PostgreSQL

### Installation

1. **Clone repository dan masuk ke folder project**

2. **Install dependencies**

    ```bash
    composer install
    ```

3. **Copy file environment**

    ```bash
    cp .env.example .env
    ```

4. **Generate application key**

    ```bash
    php artisan key:generate
    ```

5. **Konfigurasi database PostgreSQL**

    Edit file `.env` dan sesuaikan konfigurasi database:

    ```env
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=task_management
    DB_USERNAME=postgres
    DB_PASSWORD=postgres
    ```

6. **Buat database PostgreSQL**

    ```sql
    CREATE DATABASE task_management;
    ```

7. **Jalankan migrasi dan seeder**

    ```bash
    php artisan migrate --seed
    ```

8. **Jalankan server**
    ```bash
    php artisan serve
    ```

API akan berjalan di `http://localhost:8000`

## Authentication

API menggunakan token-based authentication dengan hardcoded token.

**Token**: `secret-token-123`

**Header Format**:

```
Authorization: Bearer secret-token-123
```

**Hardcoded Credentials untuk Login**:

- Email: `admin@example.com`
- Password: `password123`

## API Endpoints

### 1. Login

**POST** `/api/login`

_Tidak memerlukan token_

**Request Body:**

```json
{
    "email": "admin@example.com",
    "password": "password123"
}
```

**Success Response (200):**

```json
{
    "token": "secret-token-123",
    "message": "Login success"
}
```

**Error Response (401):**

```json
{
    "message": "Invalid credentials"
}
```

---

### 2. Get List Tasks

**GET** `/api/tasks`

_Memerlukan token_

**Success Response (200):**

```json
{
    "message": "List tasks",
    "data": [
        {
            "id": 1,
            "title": "Sample Task 1",
            "description": "This is a sample task",
            "status": "pending",
            "user_id": 1,
            "created_at": "2026-02-07T00:00:00.000000Z",
            "updated_at": "2026-02-07T00:00:00.000000Z"
        }
    ]
}
```

---

### 3. Get Task Detail

**GET** `/api/tasks/{id}`

_Memerlukan token_

**Success Response (200):**

```json
{
    "message": "Task detail",
    "data": {
        "id": 1,
        "title": "Sample Task 1",
        "description": "This is a sample task",
        "status": "pending",
        "user_id": 1,
        "created_at": "2026-02-07T00:00:00.000000Z",
        "updated_at": "2026-02-07T00:00:00.000000Z"
    }
}
```

**Error Response (404):**

```json
{
    "message": "Task not found"
}
```

---

### 4. Create Task

**POST** `/api/tasks`

_Memerlukan token_

**Request Body:**

```json
{
    "title": "New Task",
    "description": "Task description",
    "status": "pending"
}
```

| Field       | Type    | Required | Description                                             |
| ----------- | ------- | -------- | ------------------------------------------------------- |
| title       | string  | Yes      | Judul task                                              |
| description | string  | No       | Deskripsi task                                          |
| status      | enum    | No       | Status task: `pending` atau `done` (default: `pending`) |
| user_id     | integer | No       | ID user (default: 1)                                    |

**Success Response (201):**

```json
{
    "message": "Task created successfully",
    "data": {
        "id": 3,
        "title": "New Task",
        "description": "Task description",
        "status": "pending",
        "user_id": 1,
        "created_at": "2026-02-07T00:00:00.000000Z",
        "updated_at": "2026-02-07T00:00:00.000000Z"
    }
}
```

**Validation Error (400):**

```json
{
    "message": "Validation error",
    "errors": {
        "title": ["The title field is required."]
    }
}
```

---

### 5. Update Task

**PUT** `/api/tasks/{id}`

_Memerlukan token_

**Request Body:**

```json
{
    "title": "Updated Task",
    "status": "done"
}
```

_Semua field bersifat optional untuk partial update_

**Success Response (200):**

```json
{
    "message": "Task updated successfully",
    "data": {
        "id": 1,
        "title": "Updated Task",
        "description": "This is a sample task",
        "status": "done",
        "user_id": 1,
        "created_at": "2026-02-07T00:00:00.000000Z",
        "updated_at": "2026-02-07T00:00:00.000000Z"
    }
}
```

**Error Response (404):**

```json
{
    "message": "Task not found"
}
```

---

### 6. Delete Task

**DELETE** `/api/tasks/{id}`

_Memerlukan token_

**Success Response (200):**

```json
{
    "message": "Task deleted successfully"
}
```

**Error Response (404):**

```json
{
    "message": "Task not found"
}
```

---

## Error Handling

| Condition               | HTTP Status      |
| ----------------------- | ---------------- |
| Token tidak ada / salah | 401 Unauthorized |
| Data tidak ditemukan    | 404 Not Found    |
| Validasi gagal          | 400 Bad Request  |
| GET success             | 200 OK           |
| POST success            | 201 Created      |

Semua response error memiliki field `message`.

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php      # Handle login
│   │   └── TaskController.php      # CRUD tasks
│   ├── Middleware/
│   │   └── TokenAuthMiddleware.php # Token authentication
│   └── Requests/
│       ├── LoginRequest.php        # Login validation
│       ├── StoreTaskRequest.php    # Create task validation
│       └── UpdateTaskRequest.php   # Update task validation
├── Models/
│   ├── Task.php                    # Task model
│   └── User.php                    # User model
database/
├── migrations/
│   └── 0001_01_01_000003_create_tasks_table.php
└── seeders/
    └── DatabaseSeeder.php          # Hardcoded user and sample tasks
routes/
└── api.php                         # API routes
```

## Testing with cURL

### Login

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password123"}'
```

### Get All Tasks

```bash
curl -X GET http://localhost:8000/api/tasks \
  -H "Authorization: Bearer secret-token-123"
```

### Create Task

```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Authorization: Bearer secret-token-123" \
  -H "Content-Type: application/json" \
  -d '{"title":"New Task","description":"My new task","status":"pending"}'
```

### Get Task Detail

```bash
curl -X GET http://localhost:8000/api/tasks/1 \
  -H "Authorization: Bearer secret-token-123"
```

### Update Task

```bash
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Authorization: Bearer secret-token-123" \
  -H "Content-Type: application/json" \
  -d '{"status":"done"}'
```

### Delete Task

```bash
curl -X DELETE http://localhost:8000/api/tasks/1 \
  -H "Authorization: Bearer secret-token-123"
```

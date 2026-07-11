# Library Management API

A RESTful Library Management API built with Laravel. The API provides endpoints for managing authors and books, with HTTP Basic Authentication, validation, cursor pagination, and standardized JSON responses.

---

## Prerequisites

Before running the project, ensure you have the following installed:

* PHP 8.2 or later
* Composer
* MySQL
* Git
* Laragon, XAMPP, WAMP, or another local development environment

---

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/your-username/library-management.git
```

Navigate into the project directory:

```bash
cd library-management
```

### 2. Install dependencies

```bash
composer install
```

### 3. Create the environment file

Linux/macOS:

```bash
cp .env.example .env
```

Windows:

```bash
copy .env.example .env
```

### 4. Generate the application key

```bash
php artisan key:generate
```

---

## Database Configuration

Open the `.env` file and update your database credentials.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_management
DB_USERNAME=root
DB_PASSWORD=
```

---

## Run Database Migrations

Run the migrations:

```bash
php artisan migrate
```

To recreate the database from scratch:

```bash
php artisan migrate:fresh
```

---

## Seed the Database

Populate the database with sample data:

```bash
php artisan db:seed
```

Or migrate and seed in a single command:

```bash
php artisan migrate:fresh --seed
```

---

## Run the Application

Start the Laravel development server:

```bash
php artisan serve
```

The application will be available at:

```
http://127.0.0.1:8000
```

---

# Authentication

Protected endpoints use **HTTP Basic Authentication**.

Use the seeded credentials below:

| Email                   | Password |
| ----------------------- | -------- |
| [librarian@example.com] | password |

In Postman:

1. Open the request.
2. Select the **Authorization** tab.
3. Set **Type** to **Basic Auth**.
4. Enter the credentials above.
5. Send the request.

---

# Postman Collection

The repository includes a Postman collection for testing all API endpoints.

## Location

```
postman/
├── Library Management API.postman_collection.json
└── Library Management API.postman_environment.json
```

## Importing into Postman

1. Open Postman.
2. Click **Import**.
3. Select the files inside the `postman/` directory.
4. Import both the collection and the environment (if provided).

## Environment Variable

Set the `base_url` variable to:

```
http://127.0.0.1:8000/api/v1
```

All requests in the collection use:

```
{{base_url}}
```

so you only need to change the environment variable if your application runs on a different URL.

---

# Running Automated Tests

Run all tests using:

```bash
php artisan test
```

or

```bash
php vendor/bin/phpunit
```

---

# Project Features

* Author Management
* Book Management
* HTTP Basic Authentication
* Request Validation
* Cursor Pagination
* Resource Responses
* Standardized JSON Error Responses

---

# Built With

* Laravel 13.19.0
* PHP
* MySQL
* Composer

---

# Project Structure

```
app/
bootstrap/
config/
database/
postman/
    ├── Library Management API.postman_collection.json
    └── Library Management API.postman_environment.json
routes/
README.md
```

---

# Quick Start

```bash
git clone https://github.com/aloskhalifa/library-management.git

cd library-management

composer install

cp .env.example .env

php artisan key:generate

# Configure your database in .env

php artisan migrate:fresh --seed

php artisan serve
```

The API will now be available at:

```
http://127.0.0.1:8000/api/v1
```

You can immediately begin testing the endpoints using the included Postman collection.

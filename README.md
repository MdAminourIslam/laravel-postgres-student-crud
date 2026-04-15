# Laravel PostgreSQL Student CRUD

A simple Student Management System built with Laravel 11 and PostgreSQL.

## Features

- Add, Edit, Delete Students
- Student fields: ID, Name, Phone, Age, Email, District
- Pagination (10 students per page)
- Flash messages with auto-hide
- Hover effects on buttons

## Requirements

- PHP 8.2+
- Laravel 11
- PostgreSQL
- PDO PostgreSQL extension

## Installation

1. Clone the repository
2. Run `composer install`
3. Configure `.env` file with database credentials:
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=your_database_name
   DB_USERNAME=postgres
   DB_PASSWORD=your_password
   ```
4. Run `php artisan migrate`
5. Run `php artisan serve`

## Usage

- Visit `http://localhost:8000/` - Home page
- Visit `http://localhost:8000/students` - Student list
- Click "Add New Student" to add a student
- Click "Edit" to modify student data
- Click "Delete" to remove a student

## Routes

| Method | URI | Action |
|--------|-----|--------|
| GET | /students | index |
| GET | /students/create | create |
| POST | /students | store |
| GET | /students/{id}/edit | edit |
| PUT | /students/{id} | update |
| DELETE | /students/{id} | destroy |


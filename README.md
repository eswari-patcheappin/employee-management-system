
# Employee Management System

A web-based Employee Management System developed using
Laravel, PHP and MySQL.

## Project Objective

The objective of this project is to understand Laravel
application development, MVC architecture, database
management, authentication and CRUD operations.

## Technologies Used

- PHP
- Laravel
- MySQL
- Blade Template Engine
- HTML5
- CSS3
- Eloquent ORM
- Composer
- XAMPP
- Git and GitHub

## Features

### Admin Authentication

- Secure admin login
- Password hashing
- Session management
- Authentication middleware
- Protected routes
- Logout functionality

### Dashboard

- Total employee count
- Total department count
- Active employee count
- Inactive employee count
- Recently added employees
- Department-wise employee statistics

### Department Management

- Add department
- View departments
- Edit department
- Delete department
- Duplicate name validation
- Department deletion protection

### Employee Management

- Add employee
- View employees
- Edit employee
- Delete employee
- Department assignment
- Employee status management
- Form validation

### Search and Filtering

- Search by name, email, phone and designation
- Department filtering
- Status filtering
- Pagination
- Reset filters

### User Interface

- Responsive dashboard
- Common Blade layout
- Sidebar navigation
- Reusable forms
- Success and error messages

## Database Structure

### Users Table

- id
- name
- email
- email_verified_at
- password
- remember_token
- created_at
- updated_at

### Departments Table

- id
- name
- description
- created_at
- updated_at

### Employees Table

- id
- department_id
- name
- email
- phone
- designation
- salary
- joining_date
- status
- created_at
- updated_at

## Database Relationship

One department can have many employees.

Each employee belongs to one department.

## Installation

### 1. Clone the repository

Clone this repository using Git and open the project folder.

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Configure MySQL

Create a database named employee_management.

Update the .env file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management
DB_USERNAME=root
DB_PASSWORD=
```

Use your own local MySQL credentials if different.

### 6. Run database migrations

```bash
php artisan migrate
```

### 7. Create administrator account

```bash
php artisan admin:create
```

Enter your administrator name, email and password.

### 8. Start Laravel server

```bash
php artisan serve
```

Open:

http://127.0.0.1:8000

## Application Routes

| Route | Description |
|---|---|
| /login | Admin Login |
| /dashboard | Admin Dashboard |
| /employees | Employee List |
| /employees/create | Add Employee |
| /employees/{id}/edit | Edit Employee |
| /departments | Department List |
| /departments/create | Add Department |
| /departments/{id}/edit | Edit Department |

## Concepts Implemented

- MVC Architecture
- Laravel Routing
- Resource Controllers
- Blade Templates
- Database Migrations
- Eloquent ORM
- One-to-Many Relationships
- Route Model Binding
- Server-side Validation
- Mass Assignment
- Authentication
- Middleware
- CSRF Protection
- Session Management
- Password Hashing
- Flash Messages
- Pagination

## Project Purpose

This project was developed for learning and practical
understanding of PHP, Laravel and MySQL application
development.

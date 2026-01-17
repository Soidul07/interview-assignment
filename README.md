# Laravel URL Shortener

A multi-company URL shortener application with role-based access control built with Laravel.

## Features

- Multi-company support
- Role-based access control (SuperAdmin, Admin, Member)
- URL shortening with custom codes
- Click tracking and analytics
- URL expiration dates
- User invitation system
- Company management

## Requirements

- PHP 8.2 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM (optional, for frontend assets)

## Local Setup Instructions

### 1. Clone the Repository

```bash
git clone <repository-url>
cd interview-assignment
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the `.env.example` file to `.env`:

```bash
copy .env.example .env
```

Update the following database configuration in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=interview_assignment_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Create Database

Create a MySQL database named `interview_assignment_db` or use your preferred name (update `.env` accordingly).

### 6. Run Migrations and Seeders

```bash
php artisan migrate:fresh --seed
```

This will create all necessary tables and seed the database with test users.

### 7. Start Development Server

```bash
php artisan serve
```

The application will be available at `http://127.0.0.1:8000`

## Default Login Credentials

After seeding, you can log in with these accounts:

- **SuperAdmin**
  - Email: `superadmin@gmail.com`
  - Password: `superadmin123`

- **Admin**
  - Email: `admin@gmail.com`
  - Password: `admin123`

- **Member**
  - Email: `member@gmail.com`
  - Password: `member123`

## User Roles & Permissions

### SuperAdmin
- View all companies, users, and URLs
- Create and manage companies
- Invite admins and members
- Cannot create short URLs
- Can edit and delete all URLs

### Admin
- View and manage company users
- View and manage company URLs
- Invite members to their company
- Create, edit, and delete short URLs within their company

### Member
- Create short URLs
- View and manage only their own URLs
- Cannot invite users

## Key Features

### URL Shortening
- Create short URLs with auto-generated or custom codes
- Set expiration dates for URLs
- Track click counts
- Active/inactive status

### Company Management
- Multi-tenant architecture
- Each company has isolated data
- Company admins manage their own users

### Invitation System
- Invite users
- Token-based registration
- 7-day expiration for invitations



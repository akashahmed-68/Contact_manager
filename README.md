# Laravel Contact Manager

A SaaS contact management application built with Laravel 11.x, Laravel Breeze authentication, and MariaDB. Users can manage their own private contacts with full CRUD operations and search functionality. Admins have access to a dedicated admin dashboard.

## Features

- User registration, login, password reset, and email verification (Laravel Breeze)
- Role-based access control (`user` / `admin`)
- Full contact CRUD: create, view, edit, delete
- Search contacts by name or email (case-insensitive partial match)
- Paginated contact list
- Admin dashboard (restricted to admin users)
- Responsive UI with Tailwind CSS

## Requirements

- PHP 8.2+
- Composer
- Node.js & npm
- MariaDB (or MySQL)

## Installation

### 1. Clone the repository

```bash
git clone <repository-url>
cd contact-manager
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies and build assets

```bash
npm install
npm run build
```

### 4. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configure the database

Edit `.env` and set your MariaDB connection details:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=contact_manager
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 6. Run migrations

```bash
php artisan migrate
```

### 7. (Optional) Seed demo data

```bash
php artisan db:seed
```

This creates the following demo accounts (all passwords are `password`):

| Name        | Email                 | Role  |
|-------------|-----------------------|-------|
| Admin User  | admin@example.com     | admin |
| John Doe    | john@example.com      | user  |
| Jane Smith  | jane@example.com      | user  |
| *(3 random users with contacts)* | | user |

Each regular user is seeded with 5 sample contacts.

## Running the Application

Start the development server:

```bash
php artisan serve
```

Then visit [http://localhost:8000](http://localhost:8000).

## Running Tests

Run the full test suite:

```bash
php artisan test
```

Run with coverage report:

```bash
php artisan test --coverage
```

Run a specific test suite:

```bash
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── ContactController.php   # CRUD for contacts
│   │   └── AdminController.php     # Admin dashboard
│   ├── Middleware/
│   │   └── AdminMiddleware.php     # Restricts admin routes
│   └── Requests/
│       ├── StoreContactRequest.php
│       └── UpdateContactRequest.php
├── Models/
│   ├── User.php                    # hasMany contacts, isAdmin()
│   └── Contact.php                 # belongsTo user, search scope
└── Policies/
    └── ContactPolicy.php           # Ownership-based authorization

resources/views/
├── contacts/
│   ├── index.blade.php             # List + search
│   ├── create.blade.php            # Create form
│   ├── edit.blade.php              # Edit form
│   └── show.blade.php              # Detail view
└── admin/
    └── dashboard.blade.php         # Admin dashboard
```

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Blog API

A RESTful API for a blog application built with Laravel 11 and Sanctum authentication.

## Tech Stack

- Laravel 11
- Laravel Sanctum (Token Authentication)
- MySQL
- PHP 8.2

## Features

- Authentication (Register, Login, Logout, Me)
- Role & Permission (Admin & User)
- Category Management (Admin only)
- Post Management (Admin only)
- Comment System (Authenticated users)
- Pagination
- Consistent JSON Response

## Installation

1. Clone the repository
```bash
git clone https://github.com/{username}/blog-api.git
cd blog-api
```

2. Install dependencies
```bash
composer install
```

3. Copy environment file
```bash
cp .env.example .env
```

4. Generate application key
```bash
php artisan key:generate
```

5. Configure database in `.env` file
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_api
DB_USERNAME=root
DB_PASSWORD=
```

6. Run migrations and seeders
```bash
php artisan migrate:fresh --seed
```

7. Start the server
```bash
php artisan serve
```

## API Endpoints

### Auth
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | /api/auth/register | Register new user | No |
| POST | /api/auth/login | Login user | No |
| GET | /api/auth/me | Get current user | Yes |
| POST | /api/auth/logout | Logout user | Yes |

### Category
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | /api/categories | Get all categories | No |
| GET | /api/categories/{id} | Get single category | No |
| POST | /api/categories | Create category | Admin |
| PUT | /api/categories/{id} | Update category | Admin |
| DELETE | /api/categories/{id} | Delete category | Admin |

### Post
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | /api/posts | Get all posts | No |
| GET | /api/posts/{id} | Get single post | No |
| POST | /api/posts | Create post | Admin |
| PUT | /api/posts/{id} | Update post | Admin |
| DELETE | /api/posts/{id} | Delete post | Admin |

### Comment
| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | /api/posts/{post}/comments | Create comment | Yes |
| DELETE | /api/posts/comments/{id} | Delete comment | Yes |

## Default Users (Seeder)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | password123 |
| User | user@example.com | password123 |
```

---

Untuk **description repo** di GitHub, nanti isi dengan:
```
RESTful Blog API built with Laravel 11 & Sanctum. Features auth, role-based access, categories, posts, and comments.

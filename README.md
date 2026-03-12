# Codex - REST API
<p align="center">
  <img alt="@codex" style="width: 150px;" src="https://github.com/ImpulsLabs/Codex-BE">
</p>
<div align="center">
  <h3>Codex - REST API</h3>
  <p>A simple <b>Blog REST API</b> built with <b>Laravel</b>, featuring authentication, article management, category management, comments, and user roles.</p>
  <p>This API uses Laravel Sanctum for token-based authentication and supports two main roles: Admin and Author.
</p>
</div>
<div align="center">
  <a href="https://codex.impulslabs.my.id/">Website</a> | <a href="https://api.codex.impulslabs.my.id/">REST API</a> | <a href="https://github.com/ImpulsLabs/Codex/issues">Issues</a>
</div>

## Features 🚀
* 🔐 Authentication (Register, Login, Logout)
* 👤 Profile management
* 📰 Article management
* 🗂 Category management
* 💬 Comment system
* 👥 User management (Admin only)
* 🔎 Search and pagination
* 🛡 Role-based access control

## Installation 📦
* Clone the repository
    ```bash
    git clone https://github.com/ImpulsLabs/Codex-BE.git
    cd Codex-BE
    ```
* Install dependencies
    ```bash
    composer install
    ```
* Copy the environment file
    ```bash
    cp .env.example .env
    ```
* Generate the application key
    ```bash
    php artisan key:generate
    ```
* Configure the database in the `.env` file
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=impulslabs_codex
    DB_USERNAME=root
    DB_PASSWORD=
    ```
* Run the database migration
    ```bash
    php artisan migrate
    ```
* Start the development server
    ```bash
    php artisan serve
    ```
* The API will run at:
    ```
    http://localhost:8000/api/v1
    ```

## Authentication 🔐
This API uses **Bearer Token Authentication** with Laravel Sanctum.
* Request header:
    ```
    Authorization: Bearer {accessToken}
    ```

## API Endpoints 📡
* Base URL
    ```
    /api/v1
    ```

## Auth Routes 🔑
| Method | Endpoint         | Description         | Access        |
| ------ | ---------------- | ------------------- | ------------- |
| POST   | `/auth/register` | Register a new user | Public        |
| POST   | `/auth/login`    | Login user          | Public        |
| POST   | `/auth/logout`   | Logout user         | Authenticated |

## Profile 👤
| Method | Endpoint               | Description                    | Access           |
| ------ | ---------------------- | ------------------------------ | ---------------- |
| GET    | `/profiles`            | Get current authenticated user | Admin / Author   |
| GET    | `/profiles/{username}` | Get profile by username        | Admin / Author   |
| PUT    | `/profiles`            | Update profile                 | Admin / Author   |
| DELETE | `/profiles`            | Delete account                 | Admin / Author   |

## Users 👥
| Method | Endpoint            | Description              | Access |
|------|-------------------|--------------------------|--------|
| GET  | `/users`            | Get all users            | Admin  |
| GET  | `/users/{username}` | Get user by username     | Admin  |
| PUT  | `/users/{username}` | Update user information  | Admin  |
| DELETE | `/users/{username}` | Delete user              | Admin  |

## Categories 🗂
| Method | Endpoint             | Description                              | Access         |
|------|--------------------|------------------------------------------|--------------|
| GET  | `/categories`        | Retrieve a list of all categories        | Public       |
| GET  | `/categories/{slug}` | Retrieve a specific category by slug     | Public       |
| POST | `/categories`        | Create a new category                    | Admin / Author |
| PUT  | `/categories/{slug}` | Update an existing category              | Admin / Author |
| DELETE | `/categories/{slug}` | Delete a category                        | Admin / Author |

## Articles 📰
| Method | Endpoint           | Description                                     | Access |
| ------ | ------------------ | ----------------------------------------------- | ------ |
| GET    | `/articles`        | Retrieve a list of all published articles       | Public |
| GET    | `/articles/{slug}` | Retrieve a specific published article by slug  | Public |

## Posts ✍
| Method | Endpoint      | Description                                      | Access         |
| ------ | ------------- | ----------------------------------------------- | -------------- |
| GET    | `/posts`      | Retrieve a list of all articles for the user    | Admin / Author |
| POST   | `/posts`      | Create a new article                             | Admin / Author |
| POST   | `/posts/{id}` | Update an existing article by ID                | Admin / Author |
| DELETE | `/posts/{id}` | Delete an article by ID                          | Admin / Author |

## Comments 💬
| Method | Endpoint         | Description                                | Access         |
| ------ | ---------------- | ------------------------------------------ | -------------- |
| POST   | `/comments`      | Create a new comment on an article         | Public         |
| GET    | `/comments`      | Retrieve all comments                       | Admin / Author |
| DELETE | `/comments/{id}` | Delete a specific comment by its ID        | Admin / Author |

## Response Format 📊
* Success response
    ```json
    {
     "message": "<Success Message>",
     "<data>": {}
    }
    ```

* Validation error
    ```json
    {
     "message": "Invalid field",
     "errors": {}
    }
    ```

## Roles 🔐

| Role   | Permission                        |
| ------ | --------------------------------- |
| Admin  | Full access                       |
| Author | Manage their own posts            |
| Public | Read articles and create comments |

## Tech Stack 🛠
* [Laravel](https://laravel.com/docs/12.x/)
* [Laravel Sanctum (API Authentication)](https://laravel.com/docs/12.x/sanctum)
* [MySQL / MariaDB](https://mariadb.org/)
* [Purify (HTML Sanitizer)](https://github.com/stevebauman/purify)

## Error or Bug 🐞
* [Issues](https://github.com/ImpulsLabs/Codex-BE/issues)

## License 📜
* [License](https://github.com/ImpulsLabs/Codex-BE/blob/main/LICENSE)

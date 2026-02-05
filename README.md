# Leave Management System API

## Overview
This is a RESTful API for a Leave Management System built with Laravel. It features OAuth authentication, Role-based access control (Admin/Employee), and Leave Request management.

## Tech Stack
- **Framework:** Laravel 12
- **Database:** MySQL
- **Authentication:** Laravel Passport (OAuth2)
- **Architecture:** Clean Architecture principles (Controllers, Models, Services/Logic separation)

## Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer
- MySQL

### Installation
1.  **Clone the repository** (if applicable) or navigate to project directory.
2.  **Install Dependencies:**
    ```bash
    composer install
    ```
3.  **Environment Setup:**
    - Copy `.env.example` to `.env`.
    - Configure database credentials in `.env`:
        ```ini
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=leave_management
        DB_USERNAME=root
        DB_PASSWORD=
        ```
4.  **Database Migration & Setup:**
    ```bash
    php artisan migrate
    php artisan passport:install
    php artisan db:seed
    ```
    *Note: `passport:install` generates encryption keys and clients needed for token generation.*

5.  **Serve Application:**
    ```bash
    php artisan serve
    ```

## API Documentation
[Postman Published Documentation](https://www.postman.com/iams77/workspace/besealtest/collection/36564636-2118946b-1096-4d74-b38f-3d06f9e62b97?action=share&creator=36564636)


### Authentication

#### Login
- **Endpoint:** `POST /api/login`
- **Body:**
    ```json
    {
        "email": "employee@example.com",
        "password": "password"
    }
    ```
- **Response:**
    ```json
    {
        "token": "eyJ0eXAi...",
        "user": { ... }
    }
    ```

#### Get User Profile
- **Endpoint:** `GET /api/user`
- **Headers:** `Authorization: Bearer <token>`

#### Logout
- **Endpoint:** `POST /api/logout`
- **Headers:** `Authorization: Bearer <token>`

### Leave Requests

#### Create Leave Request (Employee Only)
- **Endpoint:** `POST /api/leave-requests`
- **Headers:** `Authorization: Bearer <token>`
- **Body (Multipart/Form-Data):**
    - `start_date`: YYYY-MM-DD
    - `end_date`: YYYY-MM-DD
    - `reason`: String
    - `attachment`: File (jpg, png, pdf)

#### Get Leave Requests
- **Endpoint:** `GET /api/leave-requests`
- **Headers:** `Authorization: Bearer <token>`
- **Behavior:**
    - **Employee:** Returns only own requests.
    - **Admin:** Returns all requests.

#### Update Request Status (Admin Only)
- **Endpoint:** `PATCH /api/leave-requests/{id}/status`
- **Headers:** `Authorization: Bearer <token>`
- **Body:**
    ```json
    {
        "status": "approved" // or "rejected"
    }
    ```

## Testing Accounts (Seeder)
- **Admin:** `admin@example.com` / `password`
- **Employee:** `employee@example.com` / `password`

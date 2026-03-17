# Sanad API

Sanad is a Laravel-based project designed to support people with disabilities by helping them create and manage assistance requests.

## Project Idea
The system allows users to request different support services such as mobility assistance, accessibility guidance, or sign language help.

## Features
- User registration and login
- Token-based authentication using Laravel Sanctum
- Categories management
- Help requests management
- Relationship between users, categories, and help requests
- Simple web interface for creating and viewing requests

## Technologies Used
- Laravel
- MySQL
- Laravel Sanctum
- Blade
- GitHub

## Main Endpoints
### Auth
- POST /api/register
- POST /api/login
- POST /api/logout

### Categories
- GET /api/categories
- POST /api/categories
- PUT /api/categories/{id}
- DELETE /api/categories/{id}

### Help Requests
- GET /api/help-requests
- POST /api/help-requests
- GET /api/help-requests/{id}
- PUT /api/help-requests/{id}
- DELETE /api/help-requests/{id}

## Web Pages
- /
- /dashboard
- /login-page
- /register-page
- /help-requests
- /help-requests/create

## How to Run
1. Clone the repository
2. Run `composer install`
3. Create `.env` file
4. Set database configuration
5. Run `php artisan migrate`
6. Run `php artisan serve`

## Author
Shahad

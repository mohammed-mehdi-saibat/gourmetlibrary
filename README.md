# 🍜 GourmetLibrary API

A professional Library Management System for culinary enthusiasts, built with Laravel 11 and secured with Laravel Sanctum. This API allows "Chefs" (Admins) to manage an inventory of recipe books and "Gourmands" (Users) to discover and borrow them.

## 🚀 Features

- **Authentication:** Secure Register/Login/Logout using Laravel Sanctum tokens.
- **Role-Based Access:** - `Admin`: Full CRUD on Books and Categories + Admin Dashboard Stats.
  - `Gourmand`: Search, Filter, and Borrow functionality.
- **Search Engine:** Advanced filtering by Title, Author, or Category.
- **Statistics:** Real-time dashboard for total books, damaged items, and popularity.
- **Slugs:** SEO-friendly URLs for all books and categories.

## 🛠️ Tech Stack

- **Framework:** Laravel 11
- **Database:** MySQL
- **Security:** Laravel Sanctum (Token-based Auth)
- **Tooling:** Postman (API Documentation)

## 📦 Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/mohammed-mehdi-saibat/gourmetlibrary
   cd gourmetlibrary


2. **Install dependencies:**
composer install


3. **Install dependencies:**
cp .env.example .env
php artisan key:generate

4. **Run Migrations:**
php artisan migrate

5. **Start the server:**
php artisan serve

. **Promote User to Admin (Terminal):**
php artisan tinker
App\Models\User::first()->update(['role' => 'admin']);
exit

📖 API Documentation & Testing

To test the API:

    1. Import the GourmetLibrary.postman_collection.json file (found in the root of this repository) into Postman.

    2. Register a new user via the Register User request.

    3. Login to receive your Bearer Token.

    4. In Postman, go to the Authorization tab of the collection (or specific request), select Bearer Token, and paste your token.

Developed by Mohammed Mehdi Saibat - YouCode 2026
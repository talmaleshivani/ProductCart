<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).




# Laravel Project Setup Guide (All-in-One)

Follow the below steps to set up and run the Laravel project after cloning from Git.

---

## 🚀 Step 1: Clone the Project from Git

```bash
git clone <your-repository-url>
cd <project-folder-name>
```

---

## ⚙️ Step 2: Create `.env` File

If the `.env` file is not present, copy it from the example file:

### Linux / Mac:

```bash
cp .env.example .env
```

### Windows:

```bash
copy .env.example .env
```

---

## 📦 Step 3: Install Composer Dependencies

Install all required PHP packages:

```bash
composer install
```

---

## 🔑 Step 4: Generate Application Key

This will automatically set the `APP_KEY` in the `.env` file:

```bash
php artisan key:generate
```

---

## 🗄️ Step 5: Configure Database

Open the `.env` file and update your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

> Make sure the database is already created in MySQL.

---

##  Step 6: Run Migrations (Create Tables)

```bash
php artisan migrate
```

---

##  Step 7: Run Fresh Migration with Seeder (Recommended)

This will drop all tables, recreate them, and seed default data (like products, users, etc.):

```bash
php artisan migrate:fresh --seed
```

---

##  Step 8: Link Storage (If Needed)

Run this if images/files are used in the project:

```bash
php artisan storage:link
```

---

## ▶ Step 9: Run the Project

Start the Laravel development server:

```bash
php artisan serve
```

Project will run on:

```
http://127.0.0.1:8000
```

Open this URL in your browser.

---

##  Step 10: Hit APIs (Optional)

You can test APIs using Postman:

* Product APIs
* Cart Add API (POST)
* View Cart API (GET)

Example:

```
POST  http://127.0.0.1:8000/api/cart/add
GET   http://127.0.0.1:8000/api/cart?user_id=1
```

---


```bash
git clone <repo-url> && cd <project-folder> && cp .env.example .env && composer install && php artisan key:generate && php artisan migrate:fresh --seed && php artisan serve
```

---


* Ensure PHP (>=8.x), Composer, and MySQL are installed
* Database must exist before migration
* If facing permission issues:

```bash
chmod -R 777 storage bootstrap/cache
```

* Use `user_id = 1` (hardcoded) for cart APIs as per project requirement

# First Portfolio — Laravel

An early personal portfolio project built with PHP and Laravel. The application uses server-rendered Blade views and includes separate portfolio, projects and about pages.

## Stack

- PHP 8.1+ and Laravel 10
- Blade templates and Laravel routing
- Vite and npm
- Composer

## Key files

- `routes/web.php` — Public page routes
- `resources/views/` — Server-rendered views
- `app/Http/Controllers/` — Early controller and MVC exercises
- `resources/js/` and `resources/css/` — Frontend assets

## Local development

```bash
git clone https://github.com/Woschbrayan/laravel-portfolio.git
cd laravel-portfolio
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Open the URL printed by Artisan (typically http://127.0.0.1:8000). Configure a local database in `.env` and run migrations if exploring database-related exercises. Never use production credentials.

## What this project demonstrates

Laravel routing, view rendering, project structure and an early exploration of MVC. This is a learning project, not my current production portfolio; the implementation has not been reworked into a modern production application.

**Author:** [Brayan Wosch](https://github.com/Woschbrayan)

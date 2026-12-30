# Portfolio

My portfolio site, in English and Portuguese, built with Laravel and Blade.

![Home page with the introduction and the first project](docs/home.jpg)

## The problem

A list of repositories does not say what each project solves or why it was built that way. Here each project has a page with the problem, what it does, the decisions behind it and what it does not do.

## Features

- Every page in two languages, each with its own address
- Light and dark themes, following the device
- No JavaScript, cookies, trackers or external requests
- Sitemap, language alternates and social previews

## Stack

PHP 8.3+, Laravel 13, Blade and plain CSS, bundled with Vite. There is no database.

## Architecture

- `config/portfolio.php`: the projects, their images and links
- `lang/en` and `lang/pt_BR`: every text, under the same keys
- `routes/web.php`: one set of routes, registered once per language
- `resources/views/components/layout.blade.php`: the page frame and metadata

Routes run outside Laravel's `web` middleware group, because pages with no forms need no session.

### Add a project

1. Add it to `config/portfolio.php` and place its screenshot in `public/img/projects`.
2. Add its texts to both `projects.php` language files.

The tests fail if a language misses a text or an image does not exist.

## Run it

You need PHP 8.3+, Composer and Node.js 22+.

```bash
git clone https://github.com/Woschbrayan/laravel-portfolio.git
cd laravel-portfolio
composer install
npm ci && npm run build
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open http://localhost:8000. In production, set `APP_ENV=production`, `APP_DEBUG=false` and `APP_URL` to the public address, which is used in the sitemap and previews.

## Tests

```bash
php artisan test
vendor/bin/pint --test
```

They open every page in both languages, compare the translations, and check the images and the addresses of the first version.

## Limitations

- Texts are edited in the code; there is no admin area.
- There is no contact form; contact is through LinkedIn.

**Author:** [Brayan Wosch](https://github.com/Woschbrayan)

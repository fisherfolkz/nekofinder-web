# Catster

Catster is a Laravel 12 website for browsing neighborhood cat sightings. The existing map, collection, quests, profile, and missing-cat bulletin run in the browser and keep their demo data in browser storage.

## Requirements

- PHP 8.2 or newer with the extensions required by Laravel
- Composer

## Run locally

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve
```

Open the URL printed by `php artisan serve` (normally `http://127.0.0.1:8000`).

The application entry point is Laravel's `public/index.php`; the home page is served by `HomeController` and rendered from `resources/views/welcome.blade.php`. User-created app data remains local to the browser, as in the original demo.

# Internal Ticketing & Grievance Portal

> Employee 'speak up' portal for tickets, grievances and suggestions

An internal portal where employees raise tickets, grievances and suggestions and follow them to resolution, with Microsoft sign-in, audit logging and automated reminders.

## Features

- Microsoft / Azure AD single sign-on (Laravel Socialite)
- Tickets with categories, attachments and follow-ups; separate grievance and suggestion flows
- Activity log of every change (spatie/laravel-activitylog)
- Scheduled commands: reminders for unresolved tickets, email queue processing, log cleanup, and disabling accounts that skip the 48-hour password change
- Charts dashboard and Excel reports by department and location
- Role- and route-based permissions

## Tech stack

`PHP 8.1+` · `Laravel 10` · `MySQL` · `Blade` · `Bootstrap` · `jQuery & AJAX` · `Socialite (Azure AD)` · `Spatie Activitylog` · `Maatwebsite Excel`

## Getting started

```bash
git clone https://github.com/maheenmukhtar03/laravel-internal-complaint-portal.git
cd laravel-internal-complaint-portal
composer install
cp .env.example .env
php artisan key:generate
# create a MySQL database called internal_complaint_portal and set DB_* in .env
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Scheduled jobs (reminders, syncs) run through the Laravel scheduler, so add the usual cron entry in production:

```
* * * * * php /path/to/project/artisan schedule:run >> /dev/null 2>&1
```

**Demo login** (from the seeder): `admin@example.com` / `admin123`

## Database

This repository contains the application code only. The production database schema is not included: the migrations here cover authentication, password resets and permissions, and the remaining tables were managed directly in MySQL. The Eloquent models in `app/Models` show the data structure and relationships.

## Author

Designed and developed by **Maheen Mukhtar**, Laravel / full-stack developer.
[LinkedIn](https://www.linkedin.com/in/maheen-mukhtar-745627236) · [Portfolio](https://maheenmukhtar03.github.io)

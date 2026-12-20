# Chronotachygraphe Detroit

Website and back office for a tachograph inspection centre in Morocco.
Live site: [chronotachygraphedetroit.com](https://chronotachygraphedetroit.com)

## What it does

**Public website (French)**
- Services, equipment, accreditations and ISO 17020 pages
- Gallery, FAQ and a news blog
- Online appointment booking and a contact form

**Back office (`/admin`)**
- Dashboard
- Appointments, with each client's vehicles loaded on the fly
- Clients, vehicles and prospects
- Services, equipment, blog posts and site settings
- Contact messages from the website
- Roles and permissions with `spatie/laravel-permission`

## Stack

- PHP 8.2, Laravel 12, Laravel Breeze (auth)
- Blade, Tailwind CSS, Vite
- MySQL in production, SQLite locally
- Database queue driver (works on shared hosting)

## Data model

`Client` → `Vehicle` → `Appointment`, plus `Service`, `Equipment`, `Prospect`, `Quote`,
`BlogPost`, `Faq`, `Contact`, `Alert` and `Setting`.

## Local setup

```bash
git clone https://github.com/le3shiri/tachygraphe.git
cd tachygraphe
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run dev
php artisan serve
```

## Tests

```bash
php artisan test
```

## Deployment

Deployed on Hostinger shared hosting. Front-end assets are built locally with `npm run build`.

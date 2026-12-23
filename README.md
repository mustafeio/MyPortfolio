# MyPortfolio

The personal portfolio of **Mustafe Yasin Mohamed** (Networking & Cybersecurity), with an admin panel for managing all of its content.

## Features

**Public site**
- Home, About, Skills, Projects, Certificates, Education and Contact pages
- Contact form with validation, rate limiting and a spam trap
- Responsive layout with dark and light mode

**Admin panel** (`/admin`)
- Manage the profile, photo and CV
- Add, edit and delete projects, certificates, skills and education
- Read messages sent through the contact form
- Set social links on the dashboard; each one shows as a colored icon on the site

**Security**
- Admin pages need a login and the admin role
- Public registration is disabled
- Uploads are checked for file type and size

## Built with

Laravel 13, PHP 8.4, MySQL, Blade, Tailwind CSS and Vite.

## Run it locally

You need PHP 8.4.1 or newer, Composer, Node.js and MySQL.

```bash
git clone https://github.com/mustafeio/MyPortfolio.git
cd MyPortfolio
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Set `DB_CONNECTION=mysql` and your database details in `.env`, then:

```bash
php artisan migrate
php artisan storage:link
php artisan portfolio:make-admin
npm run build
php artisan serve
```

Open http://localhost:8000. The admin panel is at http://localhost:8000/admin.

## Tests

```bash
php artisan test
```

## On a live server

Set `APP_ENV=production` and `APP_DEBUG=false` in the server's environment.

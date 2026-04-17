# Administration Panel

Laravel Nova based administration panel for managing users, roles, permissions, languages, application settings, and audit logs.

## Stack

- PHP 8.3
- Laravel 12
- Laravel Nova 5
- MySQL
- Spatie Permission
- Spatie Activity Log
- Custom Nova Settings tool at `nova-components/Settings`

## Main Areas

- Nova admin URL: `/admin`
- Dashboard: `app/Nova/Dashboards/Main.php`
- Dashboard metrics: `app/Nova/Metrics`
- Settings tool: `nova-components/Settings`
- Access control seed data: `database/seeders/AccessControlSeeder.php`
- Dynamic Nova branding: `app/Support/NovaBranding.php`

## Features

- Custom Nova dashboard with metrics for users, roles, permissions, languages, settings, activity logs, registrations, role distribution, event distribution, and recent activity.
- Role and permission management using Spatie Permission.
- Resource policies for users, roles, permissions, languages, settings, and activity logs.
- Settings page for general branding assets and mail configuration.
- Uploaded Settings logos are used by the Nova header/sidebar and login page.
- Activity logging for administrative model changes.

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed --class=AccessControlSeeder
php artisan storage:link
npm run build
```

The default `DatabaseSeeder` only creates a basic test user. Run `AccessControlSeeder` to create permissions, roles, default languages, and app settings.

## Environment

Important `.env` values:

```dotenv
APP_NAME="Administration Panel"
APP_URL=https://administration-panel.mrk.so
NOVA_PATH=/admin

DB_CONNECTION=mysql
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=database
```

For production, keep:

```dotenv
APP_DEBUG=false
```

## Local Development

Run Laravel, queue, logs, and Vite together:

```bash
composer run dev
```

Run only the Laravel server:

```bash
php artisan serve
```

Run frontend builds:

```bash
npm run build
npm run build-settings-prod
```

## Nova Settings Tool

The custom Settings tool is a local Composer package:

```text
nova-components/Settings
```

It manages:

- Site Name
- Site Icon
- Site Favicon
- Site Logo Full (Lite Version)
- Site Logo Full (Dark Version)
- Login Page Logo
- Mail mailer, host, port, username, password, encryption, from address, and from name

Image uploads are stored on the public disk under:

```text
storage/app/public/settings
```

Uploaded logo values are saved as `/storage/...` or full storage URLs in `app_settings.value`.

## Dynamic Branding

Nova logo rendering is controlled by:

```text
app/Support/NovaBranding.php
```

It uses Nova's `ServingNova` event and `Nova::provideToScript()` to provide a dynamic `logo` value without editing Nova vendor files.

Logo resolution order:

- Login page: `login_page_logo`, `site_logo_light`, `site_logo_dark`, `site_icon`
- Authenticated Nova header/sidebar: `site_logo_light`, `site_logo_dark`, `site_icon`, `login_page_logo`

Nova expects SVG markup for its logo component, so uploaded raster images are wrapped in a fitted SVG with a `204 x 37` viewBox.

## Access Control

The Nova access gate is defined in:

```text
app/Providers/NovaServiceProvider.php
```

A user can access Nova if they:

- Use the configured admin email
- Have the `Super Admin` role
- Have the `dashboard.view` permission

Super Admin bypasses policy checks through `Gate::before()` in:

```text
app/Providers/AppServiceProvider.php
```

If a user sees Nova's 403 page, confirm their roles and permissions:

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'user@example.com')->first();
$user->assignRole('Super Admin');
app(Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
```

## Common Commands

Clear framework caches:

```bash
php artisan optimize:clear
```

Run tests:

```bash
php artisan test
```

Lint PHP files:

```bash
find app tests database -name '*.php' -print0 | xargs -0 -n1 php -l
```

List Nova routes:

```bash
php artisan route:list --path=admin
php artisan route:list --path=nova-api
```

Refresh access-control seed data:

```bash
php artisan db:seed --class=AccessControlSeeder
```

## Deployment Checklist

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
npm run build-settings-prod
php artisan migrate --force
php artisan db:seed --class=AccessControlSeeder --force
php artisan storage:link
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Make sure the web server user can write to:

```text
storage
bootstrap/cache
```

## Notes

- The project uses a local path repository for Nova: `packages/nova`.
- The Settings Nova tool is also loaded from a local path repository: `nova-components/Settings`.
- Do not edit compiled Nova vendor assets for branding. Use `NovaBranding` and settings records instead.
- The root route `/` redirects to `/admin`.

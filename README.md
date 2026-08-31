# Evervance

A PHP/MySQL logistics website and admin dashboard for Evervance Company Limited.

## Features

- Public marketing website
- Quote request form
- Admin dashboard for quote management
- Site settings editor
- Legal pages editor
- Route/corridor data support

## Requirements

- PHP 8.1 or newer
- MySQL or MariaDB
- Web server with URL rewriting support

## Local setup

1. Copy `app/config.example.php` to `app/config.local.php` and update the
   database connection and application URL
2. Keep the `app/` directory outside the public web root
3. Import the SQL schema and migration files from `sql/`
4. Visit `/admin` to create the initial administrator in the database
5. Serve the project with the web root pointed to `public/`

## Project structure

- `app/` — application logic and configuration
- `components/` — reusable frontend components
- `public/` — web-accessible entry point
- `sql/` — database schema and migrations

## Deployment note

For cPanel:

1. Copy `app/config.example.php` to `app/config.local.php`, then enter the
   database name and user exactly as shown in
   cPanel (these commonly include your cPanel account prefix).
2. Set `app.url` to the live HTTPS domain.
3. Point the domain document root to `public/`. Keep `app/`, `sql/`, and
   `bin/` outside `public_html` whenever your hosting layout permits it.
4. Import `sql/schema.sql`, followed by the files in `sql/migrations/` in
   filename order.

The application reads PHP configuration from `app/config.php` and applies
server-specific overrides from the Git-ignored `app/config.local.php`; no
`.env` file is required.
After migration `008_create_admin_users.sql` is applied, visit `/admin` once to
create the initial database-managed administrator. Later username and password
changes are made under **My account** in the dashboard, not in the config file.

## License

This project is for internal business use unless otherwise specified.

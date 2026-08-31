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

1. Copy `.env.example` to `.env`
2. Update your database and admin credentials
3. Import the SQL schema and migration files from `sql/`
4. Serve the project with the web root pointed to `public/`

## Project structure

- `app/` — application logic and configuration
- `components/` — reusable frontend components
- `public/` — web-accessible entry point
- `sql/` — database schema and migrations

## Deployment note

For cPanel, point the domain root to `public/` or route all requests to `public/` using `.htaccess`.

## License

This project is for internal business use unless otherwise specified.

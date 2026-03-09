# Essential Laravel Commands

## Generate a New Application Key
Generate a secure application key for your Laravel project using:
```bash
php artisan key:generate
```

## Launch the Development Server
To run your Laravel app locally with the built-in server:
```bash
php artisan serve
```

## Database Migrations

### Run All Migrations
To create database tables as defined in your migration files, use:
```bash
php artisan migrate
```

### Rollback Migrations
- Roll back the most recent migration batch:
  ```bash
  php artisan migrate:rollback
  ```
- Roll back all migrations:
  ```bash
  php artisan migrate:reset
  ```
- Drop all tables and rerun all migrations (fresh start):
  ```bash
  php artisan migrate:refresh
  ```

### Create a New Migration File
Generate a new migration file for creating or modifying a table with:
```bash
php artisan make:migration migration_name
```

### Additional Examples
- List the status of all migrations:
  ```bash
  php artisan migrate:status
  ```
- Run migrations and seed the database:
  ```bash
  php artisan migrate --seed
  ```
- Create a migration for a table named `posts`:
  ```bash
  php artisan make:migration create_posts_table
  ```

_Note: To modify or add columns, create a migration and edit the generated file as needed._

For complete details, visit the [Laravel Migration Documentation](https://laravel.com/docs/master/migrations).

# Database Configuration

- **Local Development:** Uses MySQL via Laravel Sail (Docker). The default connection is `mysql` with host `mysql`, user `sail`, and password `password` as configured in `.env` and `docker-compose.yml`.
- **Production:** Uses MySQL for robustness and scalability (configure real credentials in `.env` on the server).

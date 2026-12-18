# Backend Deployment Guide

## Accessible API base URL

The deployed local API base URL is:

`http://localhost/Fitness%20Challenge%20Tracker/php`

Public health check:

`http://localhost/Fitness%20Challenge%20Tracker/php/api/health`

Swagger UI:

`http://localhost/Fitness%20Challenge%20Tracker/swagger`

## Production configuration

Copy `php/.env.example` to `php/.env`, then set:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `API_BASE_URL` to the public API URL
- `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`
- A strong random `API_SECRET` with at least 32 characters
- `API_ALLOWED_ORIGIN` to the exact frontend origin when cross-origin access is
  required

The real `php/.env` is ignored by Git. Never commit database passwords or
`API_SECRET`.

## Database deployment

The database setup script validates the configured database and imports
`fitness_tracker_db.sql` when the database is empty.

Run from the `php` directory:

```text
php scripts/deploy.php
```

The script creates the database if needed, verifies `users`, `activities`,
`goals`, and `nutrition`, and prints the configured API base URL.

## Operational verification

Open the health URL in a browser. A successful response contains:

```json
{
  "data": {
    "status": "ok",
    "database": "connected",
    "environment": "production"
  }
}
```

The API smoke test verifies health, login, activity create/read/delete, and
uses `SMOKE_USERNAME` and `SMOKE_PASSWORD` from `php/.env`.

Run from the `php` directory:

```text
php scripts/api-smoke.php
```

## Browser testing

1. Start Apache and MySQL in XAMPP.
2. Open the Swagger URL.
3. Run `POST /api/auth/login`.
4. Enter a valid username/password and execute.
5. Swagger copies the bearer token automatically.
6. Execute protected endpoints and review status, headers, request URL, and body.

The API base URL and health endpoint are accessible directly in the browser.

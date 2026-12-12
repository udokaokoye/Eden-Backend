# Eden Backend

PHP API backend for Eden, a pair-only couples app. Barebones starter with the same structure as the original backend it was derived from: a small custom router, middleware, PDO models, and Supabase Auth JWT verification.

## Structure

- `public/index.php` — entry point, loads `.env`, bootstraps the router
- `routes/api.php` — route definitions, grouped under `/api/v1`
- `src/Controller/` — request handlers
- `src/Model/` — PDO models extending `BaseModel`
- `src/Middleware/` — CORS, rate limiting, and Supabase Auth (JWKS) middleware
- `src/Exception/` — exception types and the global handler
- `config/` — app and database (Supabase PostgreSQL) configuration
- `storage/` — runtime cache and rate-limit files, not committed

## Setup

1. Install dependencies: `composer install`
2. Copy `.env.example` to `.env` and fill in the database and Supabase values.
3. Serve the `public/` directory, for example: `php -S localhost:8000 -t public`
4. Check the health route: `GET /api/v1/health`

## Notes

- Protected routes use `AuthMiddleware`, which verifies Supabase-issued JWTs against the project JWKS endpoint and caches the keys in `storage/jwks_cache.json`.
- Never commit a real `.env`. Only `.env.example` with placeholders belongs in the repo.

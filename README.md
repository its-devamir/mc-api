# milad_chem API

Laravel 13 API for the Persian chemistry learning platform (milad_chem).

## Requirements

- PHP 8.3+
- Composer
- SQLite (local) or PostgreSQL (production)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite   # if using SQLite
php artisan migrate
php artisan db:seed
php artisan serve
```

API base URL: `http://localhost:8000/api/v1`

OpenAPI docs (Scramble): `http://localhost:8000/docs/api`

MCP catalog server (Sanctum auth): `POST /mcp/catalog`

## Environment

| Variable | Description |
|----------|-------------|
| `FRONTEND_URL` | Frontend origin for CORS and payment redirects |
| `PAYMENT_SANDBOX` | `true` = sandbox payment flow with `/sandbox/complete` |
| `ZARINPAL_MERCHANT_ID` | Zarinpal merchant ID (production) |
| `ZARINPAL_SANDBOX` | Use Zarinpal sandbox API |
| `SMS_DRIVER` | `log` for development (OTP logged) |
| `SEED_ADMIN_PHONE` | Admin user phone for seeder |

## Auth

Phone OTP via SMS. Verify returns Sanctum Bearer token:

```
Authorization: Bearer {token}
```

## Testing

```bash
php artisan test
./vendor/bin/pint
```

## Architecture

```
Controllers → Form Requests → Actions/Services → Models → API Resources
```

Contract: `../lead/backend/` (SPEC.md, DATABASE.md, openapi.yaml)

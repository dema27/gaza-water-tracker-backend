# 💧 GazaWaterTracker: Back End API

A REST API that ranks sites by their need for water support, handles sign-in, and powers the admin dashboard.

**[Live demo](https://gaza-water-tracker.onrender.com)** · **[Front-end repository](https://github.com/dema27/gaza-water-tracker-frontend)**

> All data is fake sample data.

## Tech Stack
- **Language:** PHP 8.3
- **Framework:** Laravel 13
- **Authentication:** Laravel Sanctum (cookie sessions)
- **Database:** MariaDB/MySQL locally, PostgreSQL online
- **ORM:** Eloquent
- **Deployment:** Docker on Render

## Prerequisites
- PHP 8.3 with `zip`, `intl`, `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`
- Composer
- MySQL or MariaDB (for example through XAMPP)

## Environment Variables
Copy `.env.example` to `.env`. Never commit `.env`.

| Variable | Meaning |
|---|---|
| `APP_KEY` | Encryption key, made by `php artisan key:generate` |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Local database |
| `DB_URL` | Database connection string (production) |
| `FRONTEND_URL` | Address allowed by CORS |
| `SANCTUM_STATEFUL_DOMAINS` | Domains that may use cookie login |
| `SEED_PASSWORD` | Password for the sample accounts (required in production) |

## Getting Started
```bash
git clone https://github.com/dema27/gaza-water-tracker-backend.git
cd gaza-water-tracker-backend
composer install
cp .env.example .env
php artisan key:generate
```
Create an empty database, then set in `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gaza_water_tracker
DB_USERNAME=root
DB_PASSWORD=
FRONTEND_URL=http://localhost:5173
SANCTUM_STATEFUL_DOMAINS=localhost:5173
```
```bash
php artisan migrate --seed
php artisan serve
```
The API runs at http://localhost:8000.

## Database Management
| Command | What it does |
|---|---|
| `php artisan migrate` | Runs new migrations |
| `php artisan db:seed` | Adds missing sample data and accounts |
| `php artisan migrate:fresh --seed` | **Deletes all data** and rebuilds it |

## API Endpoints
| Method and path | Access |
|---|---|
| `GET /api/sites` | Public |
| `GET /api/sites/{slug}` | Public |
| `GET /sanctum/csrf-cookie`, `POST /login` | Anyone (approved accounts can sign in) |
| `POST /logout`, `GET /api/user` | Signed in |
| `GET /api/admin/sites`, `PATCH /api/admin/sites/{slug}` | Admin |
| `GET /api/admin/approvals`, `POST /api/admin/approvals/{id}` | Admin |
| `GET /api/admin/deliveries`, `POST /api/admin/deliveries/{id}/review` | Admin |
| `GET /api/admin/weights`, `PUT /api/admin/weights` | Admin |
| `GET /api/admin/audit-log` | Admin |

## Need Score
`100 × (0.5·G + 0.2·D + 0.2·R + 0.1·C)` with default weights: supply gap, distance, unreliability and unconfirmed deliveries. See `app/Services/NeedScoreCalculator.php`.

## Folder Architecture
```
app/
├── Http/
│   ├── Controllers/Api/   # Requests and responses
│   ├── Middleware/        # Admin check
│   └── Resources/         # JSON shape
├── Models/                # Database models
└── Services/              # Score calculation
config/                    # Settings, including scoring
database/                  # Migrations and seeders
routes/                    # api.php and web.php
docker/                    # Startup script
public/                    # Built front end
```

## Testing
Only Laravel's example tests exist so far (`php artisan test`). Project tests are not written yet.

## Not Built Yet
Delivery logging and confirmation, water point status updates, site creation and registration.

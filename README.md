# Nandon ERP

**An operations management system for frozen-food and poultry processing businesses.**

Nandon ERP is a modular, web-based ERP application designed to bring core operational workflows—inventory, raw-material intake, processing, sales orders, delivery, payments, and operational oversight—into one system.

The application is built with Laravel and Filament, with a service-oriented module structure, dedicated inventory and ledger engines, a versioned REST API, and container-based deployment configuration.

> **Project status:** Active development. The repository contains application modules, API endpoints, automated tests, and deployment configuration. Feature completeness and production readiness should be assessed against the current implementation before deployment.

---

## Overview

Nandon focuses on traceability and operational control across the processing and distribution lifecycle:

- Maintain product, customer, company, warehouse, and batch records.
- Record raw-material intake and processing activity.
- Manage customer orders, delivery records, and payment collection.
- Track stock movements through a dedicated inventory ledger.
- Surface low-stock conditions and operational anomalies.
- Provide administrative workflows and reporting through a Filament panel.
- Expose selected business operations through authenticated API endpoints.

## Core domains

| Domain | Responsibility |
| --- | --- |
| Inventory | Product catalogue, stock visibility, stock thresholds, and movement history |
| Raw materials | Intake records and approval workflow |
| Processing | Processing batches, production steps, and yield tracking |
| Orders | Customer orders, order items, and order status management |
| Delivery | Delivery records, delivered quantities, and stock movement handling |
| Payments & dues | Payment records, outstanding balances, and due reminders |
| Fraud detection | Rules-based alerts for unusual yield, wastage, and price variation |
| Wastage | Wastage records and pattern analysis |
| Reporting | Operational, stock, and financial reporting endpoints |
| Audit & notifications | Activity history, alerts, and application notifications |
| User & access control | User administration, roles, and permissions |
| Dashboard | Operational summaries and production-oriented widgets |

## Engineering highlights

### Ledger-oriented inventory tracking

The inventory ledger is implemented as a dedicated domain engine rather than treating stock as an isolated editable field.

- Stock movements are recorded with before-and-after quantities.
- The database ledger driver uses database transactions and row-level locking when recording movements.
- Outbound movements are rejected when available stock is insufficient.
- Reversal operations create a compensating ledger entry instead of rewriting the original movement.
- Movement history can be queried with date, movement-type, and voucher filters.

### Modular application structure

Business capabilities are separated into modules. The codebase uses service classes for application workflows, repositories for selected data-access paths, policies for authorization, and events/listeners/jobs for asynchronous or cross-module work.

### Operational anomaly detection

The fraud-detection service contains rule-based checks for:

- Processing yield outside configured thresholds.
- Elevated wastage over a rolling period.
- Raw-material prices that materially deviate from recent averages.

These checks generate reviewable alert records; they are rule-based operational signals, not machine-learning predictions.

### API-first integration points

The versioned API is exposed under `/api/v1` and protected by Laravel Sanctum authentication. Current route groups cover products, customers, orders, stock, payments, and reports.

### Deployment and automation

The repository includes Docker configuration for the application stack, GitHub Actions workflows, and a VPS deployment guide. Review environment variables, secrets, service configuration, and the deployment workflow before using them in a live environment.

---

## Technology stack

| Layer | Technology |
| --- | --- |
| Backend | PHP 8.3+ · Laravel 13 |
| Admin interface | Filament 5 |
| Data access | Eloquent ORM |
| Database | MySQL 8 |
| Cache & queues | Redis |
| Authentication | Laravel Sanctum |
| Authorization | Spatie Laravel Permission |
| Activity history | Spatie Laravel Activitylog |
| Frontend assets | Vite · Tailwind CSS |
| Testing | PHPUnit |
| Local orchestration | Docker Compose |
| CI/CD | GitHub Actions |

---

## Architecture

The application is organized around four main layers:

```text
┌─────────────────────────────────────────────────────┐
│                   Presentation                      │
│             Filament Admin Panel · REST API          │
├─────────────────────────────────────────────────────┤
│                  Application                        │
│     Modules · Services · Repositories · Policies     │
│       Events · Listeners · Jobs · Form Requests      │
├─────────────────────────────────────────────────────┤
│                    Domain                            │
│          Inventory Ledger Engine · Stock Engine      │
│              Shared Contracts & Enums                │
├─────────────────────────────────────────────────────┤
│                 Infrastructure                       │
│             MySQL · Redis · Queue Workers             │
│                Scheduler · Docker                    │
└─────────────────────────────────────────────────────┘
```

### Repository layout

```text
app/
├── Engine/
│   ├── Ledger/          # Ledger contracts, driver, and manager
│   └── Stock/           # Stock queries and availability logic
├── Http/
│   └── Controllers/
│       └── Api/V1/      # Versioned API controllers
├── Models/              # Shared Eloquent models
└── Modules/
    ├── Audit/
    ├── Dashboard/
    ├── Dealer/
    ├── Delivery/
    ├── DuePayment/
    ├── FraudDetection/
    ├── Inventory/
    ├── Notification/
    ├── Order/
    ├── Processing/
    ├── RawMaterial/
    ├── Report/
    ├── Shared/
    ├── User/
    └── Wastage/

database/
├── factories/
├── migrations/
└── seeders/

docs/
└── SYSTEM_ARCHITECTURE.md

docker/
├── mysql/
├── nginx/
├── php/
└── redis/

routes/
├── api.php
├── console.php
└── web.php

tests/
├── Feature/
└── Unit/
```

For more detail, see [System Architecture](docs/SYSTEM_ARCHITECTURE.md).

---

## Getting started

### Prerequisites

- PHP **8.3 or later**
- Composer 2
- Node.js and npm
- MySQL 8 (or another Laravel-supported database for local development)
- Redis 7 for the configured cache/queue infrastructure

### 1. Clone the repository

```bash
git clone https://github.com/SadikMahi213/nandon.git
cd nandon
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your local database and Redis connection details. Create the database before running migrations.

### 4. Run database migrations

```bash
php artisan migrate
```

If seeders are available and appropriate for your environment, run them separately:

```bash
php artisan db:seed
```

### 5. Build frontend assets

For a production asset build:

```bash
npm run build
```

For local frontend development:

```bash
npm run dev
```

### 6. Start the application

```bash
php artisan serve
```

The local application is typically available at [http://127.0.0.1:8000](http://127.0.0.1:8000).

For queue-backed workflows, run a worker in a separate terminal:

```bash
php artisan queue:work
```

---

## Docker deployment

A Docker Compose configuration is included for the application and supporting services.

```bash
cp .env.example .env
# Configure the required environment values before starting services.
docker compose up -d --build
```

Run the application key generation, migrations, and storage setup inside the application container as appropriate for the environment:

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --force
docker compose exec app php artisan storage:link
```

Do not use default or example credentials in a publicly accessible environment. Review exposed ports, database credentials, TLS configuration, persistent volumes, and service access before deployment.

Detailed VPS instructions are available in [DEPLOYMENT.md](DEPLOYMENT.md).

---

## Testing

Run the automated test suite with:

```bash
php artisan test
```

Run the focused unit tests for the domain engines and business services:

```bash
php artisan test --testsuite=Unit
```

The repository includes tests covering ledger movements, stock validation, order workflows, fraud-detection rules, API endpoints, and Filament resources. Test coverage and CI status may change as development progresses.

---

## API

All current API routes are grouped under `/api/v1` and require Sanctum authentication.

| Resource | Available operations |
| --- | --- |
| Products | List products, retrieve product details |
| Product stock | Retrieve stock for a product |
| Customers | List customers, retrieve customer details, view due balance |
| Orders | List, create, retrieve, and cancel orders |
| Stock | Low-stock list, stock summary, product ledger history |
| Payments | List and create payment records |
| Reports | Daily, financial, and stock reports |

Use a valid Sanctum-authenticated session or token when calling protected endpoints. See [routes/api.php](routes/api.php) for the current route definitions.

---

## Security and operational notes

- Keep `.env` and production secrets out of version control.
- Set `APP_DEBUG=false` in production.
- Use strong, unique credentials for database and infrastructure services.
- Serve the application over HTTPS.
- Restrict database, Redis, and administrative service ports to trusted networks.
- Configure regular database and uploaded-file backups.
- Review authorization policies and role/permission assignments before onboarding users.
- Validate queue, scheduler, logging, and monitoring configuration for the target environment.

For security issues, please use GitHub's private vulnerability reporting feature where available rather than publishing exploit details in a public issue.

---

## Contributing

Contributions and technical feedback are welcome.

1. Fork the repository.
2. Create a focused branch for your change.
3. Keep changes scoped and follow the existing module conventions.
4. Add or update tests for changed behavior.
5. Run the test suite before opening a pull request.
6. Describe the problem, implementation, and verification steps in the pull request.

---

## License

The project currently declares the **MIT License** in `composer.json`. A dedicated root-level `LICENSE` file should be added if the project is intended to be distributed under that license.

---

<p align="center">
  <sub>Built with Laravel · Designed around traceable business operations</sub>
</p>

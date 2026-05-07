# Nandon ERP - System Architecture

## Overview
Enterprise-grade ERP for frozen food & chicken processing built on Laravel 13 + FilamentPHP 5.

## Architecture Layers

### 1. Presentation Layer
- **FilamentPHP Admin Panel** (`/admin`) - Full admin interface
- **REST API** (`/api/v1`) - Sanctum-protected endpoints
- **Dashboard Widgets** - Real-time stats, charts, alerts

### 2. Application Layer
- **Modules** - 10 business modules in `app/Modules/`
- **Filament Resources** - CRUD interfaces per module
- **Service Classes** - Business logic in `*Service.php`
- **Repository Pattern** - Data access via `*Repository.php`
- **Form Requests** - Validation layer
- **Policies** - Authorization per module

### 3. Domain Layer
- **Engine/** - Core business engines
  - `Ledger/` - Transaction-safe inventory ledger
  - `Stock/` - Stock management & validation
- **Shared/** - Cross-cutting concerns
  - Contracts, Enums, Traits, Exceptions, Helpers

### 4. Infrastructure Layer
- **MySQL** - Primary database
- **Redis** - Cache, queues, sessions
- **Queue Workers** - Async job processing
- **Scheduler** - Cron-based automation

## Module Architecture (per module)
```
Module/
├── Controllers/     # API controllers
├── Models/          # Eloquent models
├── Repositories/    # Data access layer
├── Services/        # Business logic
├── Events/          # Domain events
├── Listeners/       # Event handlers
├── Jobs/            # Queue jobs
├── Policies/        # Authorization
├── Requests/        # Form validation
├── DTOs/            # Data transfer objects
├── Filament/
│   ├── Resources/   # CRUD interfaces
│   └── Pages/       # Custom pages
└── Exports/         # Report exports
```

## Database Schema (20 tables)
- companies, warehouses, customers
- products, product_categories, batches
- raw_material_intakes
- processing_batches, processing_steps
- orders, order_items
- deliveries, delivery_items
- payments, due_reminders
- inventory_ledgers (immutable stock trail)
- wastages, fraud_alerts
- nandon_notifications
- activity_log (Spatie)

## Critical Business Rules Enforced

### Stock Integrity
- No negative stock (DB transaction + lock)
- Every movement → ledger entry (immutable)
- No direct stock editing (ledger-only)
- Delivery deducts stock (atomic)
- Cancel restores stock (reverse ledger)

### Audit & Security
- All actions logged (Spatie Activitylog)
- No hard deletes (SoftDeletes)
- IP + device tracking per user
- Role-based access (8 roles, 40+ permissions)
- Approval workflows (intake, payment, wastage)

### Fraud Detection
- Yield analysis (abnormal = 60% > yield > 85%)
- Wastage pattern monitoring (>10% threshold)
- Price anomaly detection (>20% deviation)

## Tech Stack
| Component | Technology |
|-----------|-----------|
| Framework | Laravel 13.8 |
| Admin Panel | FilamentPHP 5.6 |
| Database | MySQL 8.0 |
| Cache/Queue | Redis 7 |
| PHP | 8.4 |
| Frontend | Livewire 4, Alpine.js |
| Testing | PHPUnit 12 |
| CI/CD | GitHub Actions |

## Key Patterns
- **Repository Pattern**: Abstracted data access
- **Service Layer**: Business logic isolation
- **Ledgerable Interface**: Standardized stock movements
- **Event-Driven**: Async processing via events/jobs
- **Singleton LedgerManager**: Centralized stock ledger
- **Unit of Work**: DB transactions for consistency

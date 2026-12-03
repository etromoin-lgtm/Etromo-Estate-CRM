# etromo CRM

etromo is a custom PHP 8.2 MVC-based Customer Relationship Management (CRM) and Human Resources Management (HRM) SaaS platform developed by etromo.

## Architecture

The system is built without an external PHP framework (no Composer/vendor dependencies) to maintain peak performance and ultimate control over the stack. It uses a custom MVC pattern with PDO for database interactions.

### Directory Structure

```text
CRM/
├── index.php                 # Front controller (only PHP file in web root)
├── .env.example              # Single environment template (merged with production.env)
├── README.md                 # This architecture map + run/deploy instructions
├── backend/                  # PRIVATE application code (MVC core)
│   ├── api/                  # Stateless endpoints included by routes (login.php, download.php)
│   ├── config/               # app.php, database.php (+ migration lock files)
│   ├── controllers/          # Request handlers
│   ├── core/                 # Base classes and system utilities
│   ├── helpers/              # Helper functions (e.g., TenantScope)
│   ├── integrations/         # Zapier, Meta Ads, etc.
│   ├── middleware/           # Auth and tenant resolution logic
│   ├── models/               # Database models
│   ├── routes/               # Routing definitions (web.php)
│   └── services/             # Domain logic (Razorpay, WhatsApp Cloud API)
├── frontend/                 # PUBLIC presentation layer
│   ├── assets/               # CSS, JS, icons, images
│   └── views/                # Server-rendered PHP views (admin, auth, employee, etc.)
├── database/                 # Blocked from HTTP access
│   ├── schema/               # master_schema.sql
│   ├── migrations/           # Schema migration scripts (migrate.php + phase SQL)
│   └── backups/              # Local schema dumps
├── cron/                     # CLI jobs (scheduled tasks)
├── tests/                    # Tests suite (e.g., TenantIsolationTest.php)
├── dev_tools/                # Local-only utilities (git-ignored, HTTP-blocked)
├── docs/                     # Documentation (HR.md, architecture guides)
├── uploads/                  # Runtime user uploads (git-ignored, no PHP execution)
└── logs/                     # Runtime logs (git-ignored)
```

## Running Locally (XAMPP)

1. Clone the repository into your `c:\xampp\htdocs\CRM` folder.
2. Copy `.env.example` to `.env` and fill in your local database credentials and API keys.
3. Start Apache and MySQL via the XAMPP Control Panel.
4. Set up the database:
   - Import the schema from `database/schema/master_schema.sql` into your local MySQL database.
   - Run the migration runner to ensure all self-healing schemas are up to date:
     ```bash
     C:\xampp\php\php.exe database/migrations/migrate.php
     ```
5. Access the app via `http://localhost/CRM`.

## Production Deployment (Hostinger / LiteSpeed)

1. Upload the files to your server (e.g., `public_html`).
2. Copy `.env.example` to `.env` and configure production secrets (DB, Razorpay, WhatsApp).
3. The `.htaccess` file is pre-configured to block access to private directories (`backend`, `database`, `logs`, `tests`, `docs`, `dev_tools`, `cron`). Do NOT remove these security rules.
4. Run migrations via SSH/CLI:
   ```bash
   php database/migrations/migrate.php
   ```
   *Note: `migrate.php` is protected by lock files (`backend/config/.migrated_*`) and will safely skip already-applied patches.*

## Security Notes

- **Never** expose `backend/`, `database/`, or `logs/` to the public web.
- **Always** use the CLI to run migrations or cron jobs. If you attempt to access `migrate.php` via a web browser, it will return a 403 Forbidden.
- The `TenantScope` helper is applied across all models to ensure strict data isolation between organizations (multi-tenancy).

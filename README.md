# CDP Requirement LMS API

Private REST API for an **onboarding lead management system** built with **Laravel 12**.

Employees enter and track leads of candidates who want to join the company, progress them through configurable stages and statuses, send SMS campaigns, and monitor performance via dashboards and reports — with JWT auth, role-based access control, and activity logs.

> **Note:** This is a private repository. Do not share or publish it publicly.

## Features

- **Leads** — create, update, track leads with stages, statuses, status history, metrics, and per-employee export
- **Lead stages & statuses** — configurable, reorderable pipelines
- **Auth** — JWT login (`php-open-source-saver/jwt-auth`), Google Socialite login, profile management
- **Users & RBAC** — roles, permissions (spatie/laravel-permission), generate users from employees, status toggling
- **Organization hierarchy** — countries → provinces → zonals → regions → branches, departments, designations, groups, employees
- **SMS** — templates, logs, send to individual or all leads
- **Campaigns & announcements** — with events
- **Events & calendar**, **notifications**, **activity logs**
- **Dashboard & reports** — metrics, employee hierarchy (list + tree)
- **Bulk import/export** — table templates, CSV import, database export
- **System settings**

## Tech Stack

- PHP 8.2+, Laravel 12
- Laravel Sanctum + JWT auth
- spatie/laravel-permission
- laravel/socialite (Google)
- Pest for testing, Laravel Pint for code style

## Requirements

- PHP >= 8.2
- Composer
- MySQL / MariaDB (or configured DB)
- Node.js & npm (for Vite assets, optional for API-only use)

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
```

Configure your database and app URL in `.env`, then:

```bash
php artisan serve
```

Optional dev stack (server + queue + logs + Vite):

```bash
composer dev
```

## Testing

```bash
composer test
```

## API Overview

All endpoints are versioned under `/api/v1` and require `Authorization: Bearer <token>` except `POST /api/v1/login`.

| Area | Endpoints |
|------|-----------|
| Auth | `login`, `logout`, `me` |
| Leads | `leads` (apiResource), `leads/metrics`, `leads/{id}/change-status`, `leads/export-by-employee` |
| Pipeline | `lead-stages`, `statuses` (list, reorder, toggle-status) |
| Org | `countries`, `provinces`, `zonals`, `regions`, `branches`, `departments`, `designations`, `groups` |
| Users | `users`, `roles`, `permissions`, `users/generate-from-employees` |
| Messaging | `sms/send`, `sms/send-to-all`, `sms/logs`, `sms-templates`, `campaigns`, `announcements` |
| Misc | `dashboard`, `reports/employee-hierarchy`, `events`, `notifications`, `logs`, `settings`, `import/*`, `database/export` |

Route definitions: `routes/v1.php`.

## Seeders

Key seeders in `database/seeders/`:

- `UserSeeder`, `PermissionsSeeder`
- `LeadStageAndStatusSeeder` — default pipeline stages/statuses
- `SystemSettingSeeder`

## Security

- Never commit `.env` (already git-ignored) — it contains secrets
- Keep this repository **private**
- Report security vulnerabilities privately to the maintainers

## License

Proprietary — private use only. See [LICENSE](LICENSE).

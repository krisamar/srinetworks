# Sri Networks Operations Portal

Sri Networks is a Laravel 12 operations portal for tracking financial transactions, daily income, employees and TNUWWB applications. The admin experience uses a shared responsive layout, dashboard analytics and searchable/exportable data tables.

## Main features

- Dashboard KPIs for today's and current month's transaction and income totals.
- Daily/monthly Chart.js views for transactions and income.
- Transaction CRUD with mobile/bank-transfer details and receipt upload support.
- TNUWWB application CRUD with payment, status and application-type tracking.
- Searchable, sortable, paginated DataTables with filtered CSV export.
- Responsive header, active navigation, administrator menu and persistent light/dark theme.
- Accessible labels, keyboard focus, skip link, empty states and mobile-friendly actions.

## Technology

- PHP 8.2+, Laravel 12 and MySQL
- Blade and Bootstrap 5.3
- DataTables 1.13, Chart.js and SweetAlert2
- Vite/Tailwind remains available for future bundled assets; the admin theme currently lives in `public/css/admin.css` so the existing XAMPP setup works without an asset build.

## Local setup (XAMPP / Windows)

1. Place the project in `C:\xampp\htdocs\srinetworks`.
2. Copy `.env.example` to `.env` and configure MySQL.
3. Install Composer dependencies.
4. Run `C:\xampp\php\php.exe artisan key:generate`.
5. Run `C:\xampp\php\php.exe artisan migrate --seed`.
6. Serve through Apache or run `C:\xampp\php\php.exe artisan serve`.

Never commit `.env` or real credentials. Seeder credentials are for local development only and must be changed before deployment.

## Project map

| Area | Primary files |
| --- | --- |
| Routes | `routes/web.php` |
| Dashboard and transaction logic | `app/Http/Controllers/ATMController.php` |
| TNUWWB logic | `app/Http/Controllers/TNUWWBController.php` |
| Shared admin shell | `resources/views/layouts/header.blade.php` |
| Admin design system | `public/css/admin.css`, `public/js/admin.js` |
| Dashboard | `resources/views/dashboard.blade.php` |
| Transaction pages | `resources/views/atm/` |
| TNUWWB pages | `resources/views/tnuwwb/` |
| Shared option labels | `config/const.php` |
| Page documentation | `docs/pages/` |

## Documentation contract

Read [AGENTS.md](AGENTS.md) before modifying the application. Each functional page has a file in `docs/pages/`. When page behavior, routes, validation, data fields or UI features change, update its page document in the same change. Update this README when setup, architecture or top-level features change.

## Verification

```powershell
C:\xampp\php\php.exe artisan route:list
C:\xampp\php\php.exe artisan test
C:\xampp\php\php.exe artisan view:cache
C:\xampp\php\php.exe artisan view:clear
```

For UI changes, manually check desktop/mobile widths, both colour themes, DataTable search/export, forms, validation errors and delete confirmations.

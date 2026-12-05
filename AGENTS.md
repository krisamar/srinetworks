# AI Agent Guide — Sri Networks

This is the entry point for AI coding agents. Preserve user data and the Laravel/Blade architecture unless the task explicitly requests a migration.

## Start here

1. Read `README.md` and the relevant file in `docs/pages/`.
2. Inspect the route, controller, model, migration and Blade view together; field names cross all five layers.
3. Check `git status` and never overwrite unrelated user changes.

## Required documentation rule

Every feature change updates documentation in the same change:

- Page behavior, UI, route, validation or data: update `docs/pages/<page>.md`.
- Header/footer/theme/table behavior: update `docs/pages/shared-layout.md` and affected page docs.
- New page: create a page document.
- Setup, dependency or architecture: update `README.md`.
- Agent workflow/convention: update this file.

Document completed behavior only and include verification notes.

## Application conventions

- Laravel 12, PHP 8.2+, MySQL, Blade and Bootstrap 5.3.
- Admin pages extend `layouts.header` and reuse `public/css/admin.css`.
- Shared browser behavior belongs in `public/js/admin.js`; page-only behavior uses `@push('scripts')`.
- Use named routes, CSRF protection and route-model binding.
- Mutations use POST/PATCH/PUT/DELETE; do not add GET-based destructive actions.
- Validate writes server-side and use allowed/validated data.
- Format currency as Indian Rupees for display, but store raw numeric values.
- Escape user content with `{{ }}`. Use `{!! !!}` only for reviewed trusted HTML.
- Maintain responsive layouts, focus visibility, empty states and 44px touch targets.
- Use `initializeDataTable()` for list pages and `no-sort` on action columns.
- Delete actions require confirmation plus success/failure feedback.

## Sensitive data

- Never print, commit or document `.env` values or passwords.
- Uploaded receipts live under `public/images/transaction`; validate type and size.

## Verification checklist

- Use `C:\xampp\php\php.exe` in this workspace.
- Run `artisan route:list`, `artisan test`, `artisan view:cache`, then `artisan view:clear`.
- Test affected CRUD and validation branches when the database is available.
- Check table search, sorting, pagination, CSV export and delete confirmation.
- Check 375px mobile and desktop widths in both themes.

## Page documents

- `docs/pages/dashboard.md`
- `docs/pages/transactions.md`
- `docs/pages/tnuwwb.md`
- `docs/pages/employees.md`
- `docs/pages/shared-layout.md`


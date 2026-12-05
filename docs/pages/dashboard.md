# Dashboard Page

## Route and files

- `GET /dashboard` (`dashboard`), admin authentication required.
- `ATMController::dashboard()` and `resources/views/dashboard.blade.php`.
- Chart endpoints: `/daily-transactions`, `/monthly-transactions`, `/daily-income`, `/monthly-income`.

## Current behavior

- Today's/current month's transaction and income totals plus monthly record count.
- Quick actions for transactions and TNUWWB applications.
- Quick numeric income entry into `table_income`.
- Switchable daily/monthly transaction and income line charts.
- Five recent transactions with detail links.
- In-panel fallback when chart endpoints cannot load.

## Data notes

Transactions aggregate `a_t_m_models.amount`; income aggregates `table_income.amount`. KPI ranges use Carbon in the application timezone.

## Change checklist

- Keep KPI queries/labels and chart response keys/JavaScript aligned.
- Verify empty data and the income form's CSRF/numeric validation.
- Update this file for KPI, chart, quick action or data-source changes.


# Employee Pages

## Routes and files

- List: `GET /index` (`index`).
- Create/store: `/create`, `/store`.
- View/edit/update/delete use the unprefixed named routes in `routes/web.php`.
- Logic: `EmployeeController`, `Employee`; list view: `resources/views/index.blade.php`.

## List features

- Search, sorting, pagination, generated serials and filtered CSV export.
- Employee ID, profile, contact details, role, city and formatted salary.
- All signed-in roles can view the records made available by the controller.
- Add/edit/delete controls are shown only for admin session role `2`.
- Deletes use a confirmation dialog and AJAX feedback.

## Data notes

The controller returns all employees for admin role `2`; normal users receive the profile matching the session email. Role labels come from `config/const.php`.

## Change checklist

- Keep Employee and User account writes consistent.
- Preserve admin-only controls in the view and enforce authorization server-side when security routes are revised.
- Verify search, sort, CSV export, profile images and role-based actions.
- Update this file whenever employee fields, access behavior or list features change.

# TNUWWB Application Pages

## Routes and files

- List: `GET /tnuwwb/index` (`tnuwwb.index`).
- Create/store: `/tnuwwb/create`, `/tnuwwb/store`.
- View/edit/update/delete use named `tnuwwb.*` routes.
- Logic: `TNUWWBController`, `TNUWWBModel`; views: `resources/views/tnuwwb/`.
- Labels: `config/const.php`.

## List features

- Search, sorting, pagination, generated serials and newest-date-first order.
- Payment/processing badges, view/edit/confirmed-delete and filtered CSV export.
- Responsive horizontal scrolling.

## Form behavior

- Date, application number, mobile, name, payment, status, ID and type are required.
- `others` is required only for status `4` (Others).
- Payment: Paid (`0`) and Not Paid (`1`); central labels live in `config/const.php`.
- `others` supports mass assignment and updates use the bound model instance.
- The edit form submits a spoofed `PUT` request to `tnuwwb.update`.

## Change checklist

- Keep config labels, validation, forms and badges aligned.
- Verify conditional Others, full CRUD, search/order/export and status labels.
- Update this file for any fields, options, validation, routes or list features.


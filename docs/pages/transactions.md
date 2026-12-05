# Transactions Pages

## Routes and files

- List: `GET /transaction/index` (`atm.index`).
- Create/store: `/transaction/create`, `/transaction/store`.
- View/edit/update/delete use named `atm.*` routes.
- Logic: `ATMController`, `ATMModel`; views: `resources/views/atm/`.

## List features

- Search, sorting, pagination, newest-date-first order and generated serial numbers.
- Transfer target, customer, amount, channel, bank, sender, mobile and remarks.
- View/edit/confirmed-delete actions.
- CSV export of filtered rows excluding serial/action columns.
- Responsive horizontal scrolling.

## Form behavior

- Method `0` requires mobile; method `1` requires account number and IFSC.
- Date, method, customer name, amount, app, bank and sender name are required.
- Amount is numeric; optional sender mobile is numeric when present.
- Optional receipt images accept configured image formats up to 2 MB.
- Editing without selecting a new receipt preserves the existing uploaded image.

## Change checklist

- Update model, validation, schema, forms, table and this file together for fields.
- Verify both transfer branches, search/order/export, view/edit and delete.


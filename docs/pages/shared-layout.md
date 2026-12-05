# Shared Admin Layout

## Purpose

`resources/views/layouts/header.blade.php` is the authenticated admin shell. Despite its historical filename, it contains the document head, header/navigation, flash messages, content slot and footer.

## Current experience

- Sticky responsive header with active links; admin-only modules are hidden from employee sessions.
- Role-aware account label, mobile logout and a light/dark theme saved as `sri-theme`.
- Success/error flash messages, footer and skip-to-content link.
- Reduced-motion support and responsive touch targets.

## Assets

- `public/css/admin.css`: design tokens, components, responsive and DataTable styles.
- `public/js/admin.js`: theme state, DataTable defaults and filtered CSV export.
- Bootstrap, Font Awesome, jQuery, Chart.js and SweetAlert2 use CDNs.
- DataTables assets are local under `public/js` and `public/css`.

## Change checklist

- Preserve `@yield('content')`, `@stack('styles')` and `@stack('scripts')`.
- Verify active routes, collapsed mobile navigation, footer, contrast and focus in both themes.
- Update this file for shared navigation, theme, footer or table behavior changes.


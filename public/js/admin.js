(function () {
    'use strict';
    const root = document.documentElement;
    const savedTheme = localStorage.getItem('sri-theme');
    const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    function applyTheme(theme) {
        root.dataset.theme = theme;
        const themeButton = document.getElementById('themeToggle');
        if (themeButton) {
            themeButton.querySelector('i').className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            themeButton.setAttribute('aria-label', theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme');
        }
    }
    applyTheme(savedTheme || preferredTheme);
    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(root.dataset.theme);
        document.getElementById('themeToggle')?.addEventListener('click', function () {
            const nextTheme = root.dataset.theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem('sri-theme', nextTheme);
            applyTheme(nextTheme);
        });
    });

    window.initializeDataTable = function (selector, customOptions) {
        const defaults = {
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
            autoWidth: false,
            scrollX: true,
            mark: true,
            order: [[1, 'desc']],
            pagingType: 'simple_numbers',
            language: {
                search: '', searchPlaceholder: 'Search records…', lengthMenu: 'Show _MENU_',
                info: 'Showing _START_–_END_ of _TOTAL_ records', infoEmpty: 'No records available',
                zeroRecords: 'No matching records found', emptyTable: 'No records have been added yet',
                paginate: { next: 'Next', previous: 'Previous' }
            },
            columnDefs: [{ orderable: false, targets: 'no-sort' }]
        };
        const table = $(selector).DataTable($.extend(true, {}, defaults, customOptions || {}));
        table.on('order.dt search.dt draw.dt', function () {
            table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, index) { cell.innerHTML = index + 1; });
        }).draw(false);
        return table;
    };

    window.exportTableToCsv = function (table, filename) {
        const rows = table.rows({ search: 'applied' }).data().toArray();
        const headings = table.columns().header().toArray().slice(1, -1).map(cell => cell.textContent.trim());
        const escapeCell = value => '"' + String(value ?? '').replace(/<[^>]*>/g, ' ').replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"';
        const csvRows = [headings.map(escapeCell).join(',')];
        rows.forEach(row => csvRows.push(row.slice(1, -1).map(escapeCell).join(',')));
        const blob = new Blob(['\ufeff' + csvRows.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        URL.revokeObjectURL(link.href);
        link.remove();
    };
})();

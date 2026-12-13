// Ask before any form marked with data-confirm is sent (used by every Delete/Remove button).
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!form.dataset.confirm || form.dataset.confirmed) return;

    event.preventDefault();
    const box = document.getElementById('confirmBox');
    if (!box || !box.showModal) {                  // very old browser: use the built-in prompt
        if (confirm(form.dataset.confirm)) form.submit();
        return;
    }
    document.getElementById('confirmText').textContent = form.dataset.confirm;
    box.onclose = () => {
        if (box.returnValue === 'yes') {
            form.dataset.confirmed = '1';
            form.requestSubmit();
        }
    };
    box.returnValue = '';
    box.showModal();
});

// Filter forms apply their choice straight away when a dropdown changes.
document.addEventListener('change', (event) => {
    const select = event.target;
    if (select.tagName === 'SELECT' && select.form && select.form.hasAttribute('data-autosubmit')) {
        select.form.requestSubmit();
    }
});

// Show the "no network" page when the connection drops, and register a worker
// that serves it if a page cannot be loaded while offline.
window.addEventListener('offline', () => document.body.classList.add('isOffline'));
window.addEventListener('online', () => document.body.classList.remove('isOffline'));

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
}

// Show/hide password: the eye button flips the sibling password field between hidden and visible text.
document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-toggle-password]');
    if (!button) return;
    const input = button.closest('.pwWrap')?.querySelector('input');
    if (!input) return;
    const showing = input.type === 'password';
    input.type = showing ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(showing));
    button.setAttribute('aria-label', showing ? 'Hide password' : 'Show password');
});

// Row tick boxes: the heading box ticks or clears every row of its table, and follows the rows' state.
// After each change the bulk bar under the table and the report's Export CSV link follow the ticked rows.
function syncTable(table) {
    const rows = [...table.querySelectorAll('[data-row-check]')];
    const all = table.querySelector('[data-check-all]');
    const ticked = rows.filter((row) => row.checked).length;
    if (all) {
        all.checked = rows.length > 0 && ticked === rows.length;
        all.indeterminate = ticked > 0 && ticked < rows.length;
    }
    syncBulk(table, rows.filter((row) => row.checked), rows.length);
    syncExport(table);
}

function syncBulk(table, ticked, total) {
    const form = table.closest('.tableWrap')?.previousElementSibling;
    if (!form || !form.matches('[data-bulk]')) return;
    form.querySelectorAll('input[name="ids[]"]').forEach((input) => input.remove());
    ticked.forEach((row) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = row.value;
        form.appendChild(input);
    });
    form.hidden = ticked.length === 0;
    const count = form.querySelector('.bulkCount');
    if (count) count.textContent = ticked.length === total ? `All ${total} selected` : `${ticked.length} selected`;
    const button = form.querySelector('.bulkDelete');
    if (button) button.textContent = ticked.length === total ? 'Delete all' : 'Delete selected';
}

// Export CSV follows the ticked rows; with nothing ticked it exports the whole filtered list.
function syncExport(table) {
    const link = document.getElementById('exportCsv');
    if (!link || !link.dataset.base) return;
    const ids = [...table.querySelectorAll('[data-row-check]:checked')].map((row) => `ids[]=${row.value}`);
    link.href = link.dataset.base + (ids.length ? '&' + ids.join('&') : '');
}

document.addEventListener('change', (event) => {
    const box = event.target;
    const table = box.closest('table');
    if (!table || !box.matches('[data-check-all], [data-row-check]')) return;
    if (box.matches('[data-check-all]')) {
        table.querySelectorAll('[data-row-check]').forEach((row) => { row.checked = box.checked; });
    }
    syncTable(table);
});

document.querySelectorAll('table').forEach((table) => {
    if (table.querySelector('[data-row-check]')) syncTable(table);
});

// Print: when some rows are ticked, only those rows are printed; with none ticked, every row prints.
window.addEventListener('beforeprint', () => {
    document.querySelectorAll('table').forEach((table) => {
        const rows = [...table.querySelectorAll('[data-row-check]')];
        const ticked = rows.filter((row) => row.checked);
        if (!ticked.length) return;
        rows.forEach((row) => row.closest('tr')?.classList.toggle('printHide', !row.checked));
    });
});
window.addEventListener('afterprint', () => {
    document.querySelectorAll('tr.printHide').forEach((row) => row.classList.remove('printHide'));
});

// User form: the Designation field is only for admins and staff.
function syncDesignation(select) {
    const field = select.form?.querySelector('[data-designation]');
    if (!field) return;
    const isStudent = select.value === 'student';
    field.hidden = isStudent;
    field.querySelector('input').required = !isStudent;
}
document.querySelectorAll('[data-role-select]').forEach(syncDesignation);
document.addEventListener('change', (event) => {
    if (event.target.matches('[data-role-select]')) syncDesignation(event.target);
});

// Date fields: clicking the calendar icon opens the date picker.
document.addEventListener('click', (event) => {
    const wrap = event.target.closest('.dateWrap');
    const input = wrap?.querySelector('input[type="date"]');
    if (input && event.target !== input && input.showPicker) {
        try { input.showPicker(); } catch (e) { input.focus(); }
    }
});

// Dropdowns showing a blank or "All" choice look like a placeholder, in the same grey as text-field hints.
function syncPlaceholder(select) {
    const chosen = select.selectedOptions[0];
    select.classList.toggle('isPlaceholder', !!chosen && (chosen.value === '' || chosen.hasAttribute('data-placeholder')));
}
document.querySelectorAll('select').forEach(syncPlaceholder);
document.addEventListener('change', (event) => {
    if (event.target.tagName === 'SELECT') syncPlaceholder(event.target);
});

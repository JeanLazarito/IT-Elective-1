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

// Show the "no network" page when the connection drops, and register a worker
// that serves it if a page cannot be loaded while offline.
window.addEventListener('offline', () => document.body.classList.add('isOffline'));
window.addEventListener('online', () => document.body.classList.remove('isOffline'));

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch(() => {});
}

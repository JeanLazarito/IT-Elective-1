// Serves offline.html when a page cannot be reached because there is no network.
const CACHE = 'sims-offline-v1';
const FILES = ['/offline.html', '/css/app.css', '/icons/x.svg'];

self.addEventListener('install', (e) => e.waitUntil(caches.open(CACHE).then((c) => c.addAll(FILES))));

self.addEventListener('fetch', (e) => {
    if (e.request.mode !== 'navigate') return;
    e.respondWith(fetch(e.request).catch(() => caches.match('/offline.html')));
});

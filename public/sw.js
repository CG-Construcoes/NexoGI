/* Msoft — service worker minimo (PWA).
 * So faz cache dos assets estaticos; paginas e JSON vao sempre a rede
 * (o app e dinamico e exige login). */
const CACHE = 'msoft-v1';

self.addEventListener('install', function () { self.skipWaiting(); });
self.addEventListener('activate', function (e) { e.waitUntil(clients.claim()); });

self.addEventListener('fetch', function (e) {
    const req = e.request;
    if (req.method !== 'GET') { return; }
    const url = new URL(req.url);
    if (url.origin !== location.origin) { return; }
    if (url.pathname.startsWith('/static/') ||
        url.pathname.startsWith('/icons/') ||
        url.pathname.startsWith('/lib/')) {
        e.respondWith(
            caches.match(req).then(function (c) {
                return c || fetch(req).then(function (r) {
                    const cl = r.clone();
                    caches.open(CACHE).then(function (cc) { cc.put(req, cl); });
                    return r;
                });
            })
        );
    }
});

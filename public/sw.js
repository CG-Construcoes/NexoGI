/* Msoft — service worker (PWA).
 * Estaticos: cache primeiro. As telas de captura/transmissao de NF
 * (registrar-nf, ar-transmitir) vao a rede primeiro e, sem conexao,
 * caem no cache — o operador consegue capturar notas offline e
 * transmitir quando a internet voltar. Demais paginas: so rede. */
const CACHE = 'msoft-v10';
const OFFLINE_PAGES = ['/registrar-nf', '/ar-transmitir'];
const PRE = [
    '/static/css/style.css',
    '/static/js/ar_local.js',
    '/static/js/quagga.min.js',
    '/static/js/jsqr.js',
    '/static/js/zxing.min.js',
    '/static/js/tesseract.min.js',
    '/static/js/tesseract-worker.min.js',
    '/static/js/tesseract-core-simd.wasm.js',
    '/static/js/eng.traineddata',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
    '/icons/apple-touch-icon.png'
];

self.addEventListener('install', function (e) {
    e.waitUntil(
        caches.open(CACHE)
            .then(function (c) { return c.addAll(PRE).catch(function () {}); })
            .then(function () { self.skipWaiting(); })
    );
});

self.addEventListener('activate', function (e) {
    e.waitUntil(
        caches.keys().then(function (ks) {
            return Promise.all(ks.map(function (k) {
                return k === CACHE ? null : caches.delete(k);
            }));
        }).then(function () { return clients.claim(); })
    );
});

self.addEventListener('fetch', function (e) {
    const req = e.request;
    if (req.method !== 'GET') { return; }
    const url = new URL(req.url);
    if (url.origin !== location.origin) { return; }

    // telas de captura: rede primeiro; offline cai no cache da ultima
    // visita autenticada (nunca pre-cacheadas — poderiam gravar o login)
    if (OFFLINE_PAGES.indexOf(url.pathname) >= 0) {
        e.respondWith(
            fetch(req).then(function (r) {
                if (r.ok && !r.redirected) {
                    const cl = r.clone();
                    caches.open(CACHE).then(function (cc) {
                        cc.put(req, cl);
                    });
                }
                return r;
            }).catch(function () {
                return caches.match(req).then(function (c) {
                    return c || Response.error();
                });
            })
        );
        return;
    }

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

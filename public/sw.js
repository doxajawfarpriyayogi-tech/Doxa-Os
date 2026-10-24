// DOXA OS — Progressive Web App Service Worker
const CACHE_NAME = 'doxaos-desktop-cache-v3';
const PRECACHE_ASSETS = [
    './favicon.ico',
    './favicon-32x32.png',
    './favicon-64x64.png',
    './android-chrome-192x192.png',
    './android-chrome-512x512.png',
    './apple-touch-icon.png',
    './site.webmanifest'
];

// Install Event
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(PRECACHE_ASSETS).catch((err) => {
                console.warn('[DoxaOS SW] Precache partial error:', err);
            });
        })
    );
    self.skipWaiting();
});

// Activate Event
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.map((key) => {
                    if (key !== CACHE_NAME) {
                        return caches.delete(key);
                    }
                })
            );
        })
    );
    self.clients.claim();
});

// Fetch Event (Network-first with cache fallback for offline resilience)
self.addEventListener('fetch', (event) => {
    // Only intercept GET requests
    if (event.request.method !== 'GET') return;

    // Do not cache API endpoints or live dynamic calls
    const url = new URL(event.request.url);
    if (url.pathname.includes('/api/') || url.pathname.includes('/admin/heartbeat')) {
        return;
    }

    event.respondWith(
        fetch(event.request)
            .then((response) => {
                // If valid network response, clone static assets to cache
                if (response && response.status === 200 && response.type === 'basic') {
                    if (url.pathname.match(/\.(css|js|png|jpg|jpeg|svg|webp|woff2|woff|ttf)$/i)) {
                        const responseClone = response.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(event.request, responseClone);
                        });
                    }
                }
                return response;
            })
            .catch(() => {
                // Network failed, attempt cache fallback
                return caches.match(event.request).then((cachedResponse) => {
                    if (cachedResponse) {
                        return cachedResponse;
                    }
                    // If HTML navigation fails, can show generic offline message
                    if (event.request.headers.get('accept') && event.request.headers.get('accept').includes('text/html')) {
                        return new Response(
                            `<!DOCTYPE html>
                            <html lang="en">
                            <head>
                                <meta charset="UTF-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                <title>Offline — Doxa OS</title>
                                <style>
                                    body { font-family: sans-serif; background: #F4F7F9; color: #0F172A; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100vh; margin: 0; text-align: center; padding: 20px; }
                                    h2 { font-size: 22px; color: #4F46E5; margin-bottom: 8px; }
                                    p { color: #64748B; font-size: 14px; max-width: 320px; line-height: 1.5; }
                                    button { margin-top: 16px; padding: 10px 20px; background: #4F46E5; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
                                </style>
                            </head>
                            <body>
                                <h2>Connection Lost</h2>
                                <p>Doxa OS requires an active connection to your company network or internet.</p>
                                <button onclick="window.location.reload()">Retry Connection</button>
                            </body>
                            </html>`,
                            { headers: { 'Content-Type': 'text/html' } }
                        );
                    }
                });
            })
    );
});

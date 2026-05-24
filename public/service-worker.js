// PAC PAGAR NUSA KEMANG - Service Worker v2.0.0
const CACHE_NAME = 'pagarnusa-v2';

// Assets to cache on install - core pages and assets
const PRECACHE_ASSETS = [
    '/',
    '/manifest.json',
    '/berita',
    '/galeri',
    '/profil',
    '/kontak',
    '/sertifikat',
    '/offline',
];

// Cache CSS/JS pattern
const STATIC_ASSET_PATTERNS = [
    /\/build\/assets\//,
    /\.(css|js|woff2?|ttf|otf|eot)$/,
];

// Install event - precache core assets
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                return cache.addAll(PRECACHE_ASSETS).catch(err => {
                    console.warn('Precache failed for some assets:', err);
                });
            })
            .then(() => {
                return self.skipWaiting();
            })
    );
});

// Activate event - clean old caches
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames
                    .filter((name) => name !== CACHE_NAME)
                    .map((name) => caches.delete(name))
            );
        }).then(() => {
            return self.clients.claim();
        })
    );
});

// Fetch event - intelligent caching strategies
self.addEventListener('fetch', (event) => {
    const { request } = event;

    // Skip non-HTTP requests
    if (!request.url.startsWith('http')) return;

    const url = new URL(request.url);

    // Skip Vite HMR in development
    if (url.hostname === 'localhost' || url.hostname === '127.0.0.1') return;

    // For API requests, always go network (no offline fallback)
    if (url.pathname.startsWith('/api/')) {
        event.respondWith(networkOnly(request));
        return;
    }

    // For static assets (CSS, JS from build), use cache first
    if (isStaticAsset(url.pathname)) {
        event.respondWith(cacheFirst(request));
        return;
    }

    // For navigation (pages), use network first with offline fallback
    if (request.mode === 'navigate') {
        event.respondWith(networkFirstWithOffline(request));
        return;
    }

    // For same-origin fetches, network first
    if (url.origin === self.location.origin) {
        event.respondWith(networkFirst(request));
        return;
    }

    // Default: network only for external resources
    event.respondWith(networkOnly(request));
});

function isStaticAsset(pathname) {
    return STATIC_ASSET_PATTERNS.some(pattern => pattern.test(pathname));
}

// Cache-first strategy
async function cacheFirst(request) {
    const cached = await caches.match(request);
    if (cached) return cached;

    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, response.clone());
        }
        return response;
    } catch (error) {
        return new Response('Offline', { status: 503 });
    }
}

// Network-first strategy
async function networkFirst(request) {
    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, response.clone());
        }
        return response;
    } catch (error) {
        const cached = await caches.match(request);
        if (cached) return cached;
        return new Response('Offline', { status: 503 });
    }
}

// Network-first with offline page for navigation
async function networkFirstWithOffline(request) {
    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, response.clone());
        }
        return response;
    } catch (error) {
        // Try cache first
        const cached = await caches.match(request);
        if (cached) return cached;

        // Show offline page
        const offlinePage = await caches.match('/offline');
        if (offlinePage) return offlinePage;

        return new Response('Offline', {
            status: 503,
            headers: { 'Content-Type': 'text/html; charset=utf-8' }
        });
    }
}

// Network-only strategy (no caching)
async function networkOnly(request) {
    return fetch(request);
}

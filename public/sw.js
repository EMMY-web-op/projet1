const CACHE_NAME = 'trackone-cache-v1';
const ASSETS = [
  '/',
  '/css/theme.css',
  '/manifest.webmanifest',
  '/favicon.ico',
  '/offline.html'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(ASSETS))
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) => Promise.all(keys.map((k) => k !== CACHE_NAME ? caches.delete(k) : null)))
  );
});

// Network-first for pages, cache-first for assets
self.addEventListener('fetch', (event) => {
  // Only handle GET requests
  if (event.request.method !== 'GET') {
    return; // let the network handle POST/PUT/DELETE etc.
  }
  const url = new URL(event.request.url);
  if (url.origin === location.origin && (url.pathname.startsWith('/css/') || url.pathname.startsWith('/icons/') || url.pathname.endsWith('.js') || url.pathname.endsWith('.png') || url.pathname.endsWith('.svg'))) {
    event.respondWith(
      caches.match(event.request).then((cached) => cached || fetch(event.request).then((resp) => {
        if (resp && resp.ok && resp.type !== 'opaque') {
          const respClone = resp.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(event.request, respClone));
        }
        return resp;
      }))
    );
  } else {
    event.respondWith(
      fetch(event.request).then((resp) => {
        if (resp && resp.ok && resp.type !== 'opaque') {
          const respClone = resp.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(event.request, respClone));
        }
        return resp;
      }).catch(() => caches.match(event.request).then((m) => m || caches.match('/offline.html')))
    );
  }
});



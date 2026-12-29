const CACHE_NAME = 'abacoos-pwa-v2.3.8';
const OFFLINE_URL = 'offline.html';

// Pre-cached critical assets (minimal shell, fonts/favicons)
const PRECACHE_ASSETS = [
  'offline.html',
  'manifest.json',
  'assets/img/brand/logo.png',
  'assets/img/brand/icon.png',
  'assets/img/favicon/favicon-32x32.png',
  'assets/img/favicon/android-chrome-192x192.png',
  'assets/img/favicon/android-chrome-512x512.png',
  'assets/img/favicon/apple-touch-icon.png',
  'vendor/jquery/dist/jquery.min.js'
];

// Message Event - Support skipWaiting from client
self.addEventListener('message', (event) => {
  if (event.data && event.data.action === 'skipWaiting') {
    self.skipWaiting();
  }
});

// Install Event - Pre-cache core shell & offline page
self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return Promise.allSettled(
        PRECACHE_ASSETS.map((url) =>
          cache.add(url).catch((err) => {
            console.warn('[SW] Could not precache resource:', url, err);
          })
        )
      );
    }).then(() => self.skipWaiting())
  );
});

// Activate Event - Clean up stale cache versions immediately
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((cacheNames) => {
      return Promise.all(
        cacheNames
          .filter((name) => name !== CACHE_NAME)
          .map((name) => {
            console.log('[SW] Purging stale cache:', name);
            return caches.delete(name);
          })
      );
    }).then(() => self.clients.claim())
  );
});

// Fetch Event - Dynamic routing strategy
self.addEventListener('fetch', (event) => {
  const request = event.request;

  // 1. Only process GET requests (POST, PUT, DELETE should never be intercepted or cached)
  if (request.method !== 'GET') {
    return;
  }

  // 2. Ignore non-http/https schemes
  if (!request.url.startsWith('http')) {
    return;
  }

  const url = new URL(request.url);

  // 3. Skip backend dynamic endpoints and process scripts completely
  // Dynamic PHP operations, action parameters, and APIs should go straight to native network
  if (
    url.pathname.includes('process.php') ||
    url.search.includes('action=') ||
    url.search.includes('promptStatus=')
  ) {
    return;
  }

  // 4. Navigation requests (HTML pages) -> Network-First with Offline Fallback
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request).catch(async () => {
        try {
          const cache = await caches.open(CACHE_NAME);
          const cachedOffline = await cache.match(OFFLINE_URL) || await cache.match('./offline.html');
          if (cachedOffline) {
            return cachedOffline;
          }
        } catch (e) {
          // ignore cache read failure
        }
        return new Response('You are offline. Please reconnect to continue.', {
          status: 503,
          statusText: 'Service Unavailable',
          headers: { 'Content-Type': 'text/plain' }
        });
      })
    );
    return;
  }

  // 5. Code assets (.css, .js) -> Network-First (Fresh on every reload, fallback to cache when offline)
  const isCodeAsset = url.pathname.endsWith('.css') || url.pathname.endsWith('.js');
  if (isCodeAsset) {
    event.respondWith(
      fetch(request)
        .then((networkResponse) => {
          if (networkResponse && networkResponse.status === 200 && networkResponse.type === 'basic') {
            const responseToCache = networkResponse.clone();
            caches.open(CACHE_NAME).then((cache) => {
              cache.put(request, responseToCache);
            }).catch(() => {});
          }
          return networkResponse;
        })
        .catch(() => caches.match(request))
    );
    return;
  }

  // 6. Media & Font assets (Images, Fonts, Favicons) -> Stale-While-Revalidate
  const isMediaAsset =
    url.pathname.endsWith('.png') ||
    url.pathname.endsWith('.jpg') ||
    url.pathname.endsWith('.jpeg') ||
    url.pathname.endsWith('.svg') ||
    url.pathname.endsWith('.webp') ||
    url.pathname.endsWith('.ico') ||
    url.pathname.endsWith('.woff2') ||
    url.pathname.endsWith('.woff');

  if (isMediaAsset) {
    event.respondWith(
      caches.match(request).then((cachedResponse) => {
        const fetchPromise = fetch(request)
          .then((networkResponse) => {
            if (networkResponse && networkResponse.status === 200 && networkResponse.type === 'basic') {
              const responseToCache = networkResponse.clone();
              caches.open(CACHE_NAME).then((cache) => {
                cache.put(request, responseToCache);
              }).catch(() => {});
            }
            return networkResponse;
          })
          .catch(() => cachedResponse);

        return cachedResponse || fetchPromise;
      }).then((resp) => {
        return resp || new Response('', { status: 404 });
      })
    );
    return;
  }

  // 7. Default: Do NOT intercept with event.respondWith!
  // Allowing native browser fetch ensures zero network errors, zero promise rejection, and reliable file uploads.
});

// Minimal kill-switch Service Worker to remove any previously installed SW
// that might be intercepting requests on this origin.
// It unregisters itself and refreshes open clients.

self.addEventListener('install', () => {
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil((async () => {
    try {
      await self.registration.unregister();
    } catch (e) {
      // ignore
    }
    const clients = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
    for (const client of clients) {
      try { client.navigate(client.url); } catch (e) { /* ignore */ }
    }
  })());
});

// No fetch handling; pass-through to network.
self.addEventListener('fetch', () => {});

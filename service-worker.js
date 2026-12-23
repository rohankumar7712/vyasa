// Service worker cleanup stub to eliminate 404 log errors on localhost
self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        self.registration.unregister()
    );
});


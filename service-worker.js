const CACHE_NAME = "placement-prep-v1";
const urlsToCache = [
  "/",
  "/dashboard.php",
  "/crt.html",
  "/technical.html",
  "/interview.html",
  "/crt_history.php",
  "/interview_history.php"
];

self.addEventListener("install", event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(urlsToCache);
    })
  );
});

self.addEventListener("fetch", event => {
  event.respondWith(
    caches.match(event.request).then(response => {
      return response || fetch(event.request);
    })
  );
});

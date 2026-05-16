const CACHE_NAME = "offline-v1";

const filesToCache = [
    '/',
    '/offline.html'
];

const preLoad = function () {
    return caches.open(CACHE_NAME).then(function (cache) {
        return cache.addAll(filesToCache);
    });
};

self.addEventListener("install", function (event) {
    event.waitUntil(preLoad());
});

// Check if the response is valid
const checkResponse = function (request) {
    return new Promise(function (fulfill, reject) {
        fetch(request).then(function (response) {
            if (response.status !== 404) {
                fulfill(response);
            } else {
                reject();
            }
        }).catch(reject);
    });
};

// Add response to cache
const addToCache = function (request) {
    if (!request.url.startsWith('http')) {
        return Promise.resolve();
    }
    return caches.open(CACHE_NAME).then(function (cache) {
        return fetch(request).then(function (response) {
            return cache.put(request, response.clone());
        }).catch(() => {}); // avoid crashing if offline
    });
};

// Return from cache or show offline.html
const returnFromCache = function (request) {
    return caches.open(CACHE_NAME).then(function (cache) {
        return cache.match(request).then(function (matching) {
            if (!matching || matching.status === 404) {
                return cache.match('/offline.html');
            } else {
                return matching;
            }
        });
    });
};

// On every fetch
self.addEventListener("fetch", function (event) {
    event.respondWith(
        checkResponse(event.request).catch(function () {
            return returnFromCache(event.request);
        })
    );

    if (event.request.url.startsWith('http')) {
        event.waitUntil(addToCache(event.request));
    }
});

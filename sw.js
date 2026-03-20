// TimeBuddy Service Worker for Push Notifications
self.addEventListener('push', function (event) {
    const data = event.data ? event.data.json() : { title: 'Notification', message: 'You have a new alert!' };

    const options = {
        body: data.message,
        icon: '/assets/img/logo-192.png',
        badge: '/assets/img/logo-192.png',
        data: {
            url: data.link || '/'
        }
    };

    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    event.waitUntil(
        clients.openWindow(event.notification.data.url)
    );
});

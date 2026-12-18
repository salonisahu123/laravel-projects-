/* Firebase Cloud Messaging Background Service Worker (ACT T CONNECT) */
importScripts('https://www.gstatic.com/firebasejs/10.14.1/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.14.1/firebase-messaging-compat.js');

firebase.initializeApp({
    apiKey: "AIzaSyAaIpOAqR06jEuxMWPQqrR31nnkMTfC97A",
    authDomain: "project-management-90c49.firebaseapp.com",
    projectId: "project-management-90c49",
    storageBucket: "project-management-90c49.firebasestorage.app",
    messagingSenderId: "891673503741",
    appId: "1:891673503741:web:a3d86b0456f0417a38db94"
});

const messaging = firebase.messaging();

// Handle real-time background push notifications even when browser tab is minimized or closed
messaging.onBackgroundMessage(function (payload) {
    const notif = payload.notification || {};
    const data = payload.data || {};
    const title = notif.title || data.title || 'ACT T CONNECT Notification';
    const body = notif.body || data.body || 'You have a new update in Project Management.';
    const targetUrl = data.source || data.click_action || '/dashboard';

    return self.registration.showNotification(title, {
        body: body,
        icon: '/assets/images/icons/icon.jpeg',
        badge: '/assets/images/icons/icon.jpeg',
        tag: data.tag || ('actt_' + Date.now()),
        requireInteraction: false,
        data: { url: targetUrl }
    });
});

// Focus existing app tab or open target URL when user clicks the OS notification
self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    const targetUrl = (event.notification && event.notification.data && event.notification.data.url)
        ? event.notification.data.url
        : '/dashboard';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (clientList) {
            for (let i = 0; i < clientList.length; i++) {
                const client = clientList[i];
                if ('focus' in client) {
                    client.focus();
                    if (targetUrl && 'navigate' in client) {
                        client.navigate(targetUrl);
                    }
                    return;
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(targetUrl);
            }
        })
    );
});

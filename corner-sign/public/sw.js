self.addEventListener('push', function(event) {
  const payload = event.data?.json() || {title: 'New Notification'};
  event.waitUntil(
    self.registration.showNotification(payload.title, {
      body: payload.body || '',
      icon: payload.icon || '/icon.png'
    })
  );
});

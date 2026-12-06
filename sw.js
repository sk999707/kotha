self.addEventListener("install", () => self.skipWaiting());
self.addEventListener("activate", e => e.waitUntil(self.clients.claim()));
self.addEventListener("fetch", () => {});
self.addEventListener("notificationclick", e => {
  e.notification.close();
  e.waitUntil(self.clients.matchAll({type: "window", includeUncontrolled: true}).then(list => {
    for (const c of list) { if ("focus" in c) return c.focus(); }
    return self.clients.openWindow("./");
  }));
});
self.addEventListener("push", e => {
  let d = {};
  try { d = e.data.json(); } catch (x) {}
  e.waitUntil((async () => {
    const cs = await self.clients.matchAll({type: "window", includeUncontrolled: true});
    if (cs.some(c => c.visibilityState === "visible")) return;
    await self.registration.showNotification(d.title || "কল আসছে", {
      body: d.body || "ধরতে চাপুন", tag: "call", renotify: true, requireInteraction: true,
      vibrate: [300, 150, 300, 150, 300], icon: "icon-192.png", badge: "icon-192.png"
    });
  })());
});

self.addEventListener("install", event => {
    console.log("Service Worker berhasil diinstall");
    self.skipWaiting();
});

self.addEventListener("activate", event => {
    console.log("Service Worker aktif");
});

self.addEventListener("push", event => {
    const data = {
        title: "CRUD Mahasiswa",
        body: "Ada data mahasiswa baru!"
    };

    event.waitUntil(
    self.registration.showNotification(data.title, {
        body: data.body
    })
);
});
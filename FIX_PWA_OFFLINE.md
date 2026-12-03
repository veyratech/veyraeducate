# 🔧 Fix "Mode Offline" — PWA Service Worker

## Masalah
Browser sudah daftar service worker (`veyra-pwa-v4`) → request URL apa pun ditangkap SW → kalau jaringan lambat/lama tidak nyambung → muncul *"Koneksi Terputus: Berjalan dalam mode offline"*

## ✅ 3 Opsi Fix (urut dari paling ringan)

### Opsi A — Clear SW di Browser (Cepat, tanpa ubah file)
1. Buka DevTools (**F12**)
2. Tab **Application** → kiri bawah cari **Service Workers**
3. Klik **Unregister** pada `veyra-pwa-v4`
4. Tutup DevTools, tekan **Ctrl+Shift+R** (hard refresh)

→ Selesai, browser lepas dari mode offline.

### Opsi B — Rename Sementara File PWA (via Terminal)
```bash
cd /home/u77oazzk/public_html/educate
mv public/sw.js        public/sw.js.bak
mv public/manifest.json public/manifest.json.bak
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
```
Lalu **Ctrl+Shift+R** di browser. Kalau mau balik nanti:
```bash
mv public/sw.js.bak public/sw.js
mv public/manifest.json.bak public/manifest.json
```

### Opsi C — Edit SW agar Hormati Jaringan
Kalau ingin fitur PWA tetap ada tapi tidak memaksa offline, tambahkan baris ini di `public/sw.js` (setelah bagian `self.addEventListener('activate', ...)`):

```javascript
// Honor network: jangan ambil dari cache kalau online
self.addEventListener('fetch', event => {
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(() => caches.match(event.request))
        );
    }
});
```

Tutupnya juga perlu update CACHE_NAME jadi `veyra-pwa-v5` supaya browser pakai cache baru.

---

## 📋 Rekomendasi
- Untuk hari ini → **Opsi A** (paling cepat, tanpa deploy)
- Kalau mau PWA tetap jalan normal → **Opsi C**
- Kalau mau nonaktifkan sementara → **Opsi B**

Setelah salah satu opsi dijalankan, refresh halaman login:
```
https://educate.veyracreative.site/admin/login
```

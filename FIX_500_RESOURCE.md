# 🔧 Fix "Failed to load resource: 500" Error

## Masalah
Browser menampilkan error di console:
```
login:1 Failed to load resource: the server responded with a status of 500 ()
```

## Penyebab Kemungkinan
1. **Service Worker cache lama** - SW menyimpan versi lama halaman
2. **PWA cache** - File build atau assets tersimpan di cache offline
3. **JavaScript error** - Ada error di app.js yang gagal load

---

## ✅ Solusi Step by Step

### Langkah 1: Hard Refresh
Tekan **Ctrl+Shift+R** (atau Cmd+Shift+R di Mac) untuk memaksa refresh tanpa cache.

### Langkah 2: Clear Service Worker (jika masih ada error)

1. Buka DevTools dengan tekan **F12**
2. Klik tab **Application** (kalau tidak ada, klik `>>` sebelah Console)
3. Di panel kiri, cari **Service Workers** → klik
4. Temukan service worker terdaftar → klik **Unregister**
5. Tutup DevTools, lalu **Ctrl+Shift+R** lagi

### Langkah 3: Clear Site Data (cara terakhir)

1. Buka DevTools (**F12**)
2. Tab **Application**
3. Klik **Storage** di panel kiri
4. Klik tombol **Clear site data**
5. Tutup DevTools dan refresh halaman

### Langkah 4: Test di Incognito Mode

1. Buka Chrome Incognito (**Ctrl+Shift+N**)
2. Akses `https://educate.veyracreative.site/admin/login`
3. Lihat apakah masih ada error di console (F12 → Console)

---

## 📋 Jika Masih Error Setelah Semua Diatas

Kirimkan screenshot:
1. Console tab di DevTools (F12)
2. Network tab → filter xhr/fetch → lihat request yang error 500

Dengan screenshot ini kita bisa tau resource apa yang gagal dimuat!

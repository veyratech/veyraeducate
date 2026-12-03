# 🔧 Cari Sumber Error 500 di Browser

## Langkah 1: Buka Network Tab dengan Semua Filter
1. Tekan **F12** → tab **Network**
2. Klik semua kategori di baris filter: **All** / **Doc** / **Fetch** / **Xhr** / **JS** / **CSS** / **Img** / **Media** / **Font**
3. Refresh halaman (**Ctrl+Shift+R**)
4. Lihat yang **merah** (error)

## Langkah 2: Cek di Semua Jenis Request
Kadang error bukan di XHR/Fetch tapi di:
- **Img** → gambar tidak ketemu
- **JS** → script gagal load
- **CSS** → stylesheet gagal load
- **Doc** → document error

## Langkah 3: Screenshot Lengkap
1. Di Network tab, klik semua filter (All)
2. Sortir berdasarkan **Status** atau **Name**
3. Screenshot seluruh list
4. Kirim ke saya!

## Langkah 4: Coba Incognito + Tanpa Cache
```
1. Ctrl+Shift+N (Incognito)
2. Akses https://educate.veyracreative.site/admin/login
3. Tunggu halaman selesai load
4. F12 → Console → lihat error merah
5. F12 → Network → All → lihat yang status 500/404
6. Screenshot keduanya
```

---

## 📋 Yang Saya Butuhkan
Kirim screenshot dari:
1. **Console** (tab Console di DevTools)
2. **Network → All** (tampilkan semua request yang error)

Dengan screenshot ini saya bisa tau resource apa yang bermasalah! 🔍

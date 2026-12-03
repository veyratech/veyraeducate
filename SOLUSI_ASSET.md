# 🔧 Solusi Asset CSS Tidak Ketemu — 2 Menit!

## Masalah
File build (`public/build/`) tidak ter-upload ke server. Browser request CSS tapi dapat HTML.

---

## ✅ Langkah 1 — Buka cPanel File Manager

1. Masuk cPanel → **File Manager**
2. Buka folder: `/public_html/educate/public/`
3. Hapus folder `build/` yang kosong (klik kanan → Delete)

## Langkah 2 — Copy File dari Komputer Lokal

Folder lokal yang perlu di-copy:
```
C:\xampp\htdocs\veyraeducate\public\build\
```

Isinya ada 3 file:
- `manifest.json`
- `assets/app-1uJbiC6f.css`
- `assets/app-zP88VOHT.js`

### Cara Upload via cPanel:
1. Di File Manager, klik tombol **"Upload"** di toolbar atas
2. Pilih ke-3 file tersebut (bisa sekaligus drag & drop)
3. Tunggu sampai selesai upload
4. Pastikan struktur setelah upload jadi seperti ini:
```
public/build/
├── manifest.json
└── assets/
    ├── app-1uJbiC6f.css
    └── app-zP88VOHT.js
```

## Langkah 3 — Test

Buka browser dan refresh halaman login:
```
https://educate.veyracreative.site/admin/login
```

Atau test via terminal:
```bash
curl -s https://educate.veyracreative.site/build/assets/app-1uJbiC6f.css | head -c 50
```

Harusnya muncul kode CSS, bukan HTML! 🎉

---

## Alternatif — Build Ulang di Server

Kalau npm tersedia di server:

```bash
cd /home/u77oazzk/public_html/educate
npm install --production=false
npm run build
```

Tapi cara upload manual lebih cepat! ⚡

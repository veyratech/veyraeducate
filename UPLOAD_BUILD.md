# 🔧 Upload Asset Build ke Server

File CSS/JS sudah ada di lokal tapi belum di-upload ke server!

## Cara Cepat — Pakai Terminal cPanel:

### 1. Download ZIP dari GitHub (Build Folder)

Karena file build TIDAK masuk git (ada di .gitignore), cara terbaik adalah **build ulang** atau **copy manual**.

### 2. Opsi A — Build Ulang di Server (Pakai NPM)
```bash
cd /home/u77oazzk/public_html/educate

# Cek apakah node_modules ada
ls node_modules | head -5

# Kalau ada, jalankan build
npm install
npm run build
```

### 3. Opsi B — Copy dari Lokal ke Server

Di komputer lokal, buka File Explorer dan copy folder ini ke server:
```
C:\xampp\htdocs\veyraeducate\public\build\
```

 Lewat cPanel File Manager:
- Buka `/public_html/educate/public/`
- Hapus folder `build/` yang kosong
- Upload semua isi folder `build/` dari lokal (drag & drop)

Isi yang harus ter-upload:
- `manifest.json`
- `assets/app-1uJbiC6f.css`  
- `assets/app-zP88VOHT.js`

### 4. Verifikasi Setelah Upload
```bash
curl -s https://educate.veyracreative.site/build/assets/app-1uJbiC6f.css | head -c 100
```

Harusnya muncul kode CSS (bukan HTML)!

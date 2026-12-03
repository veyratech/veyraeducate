# 🚀 Panduan Deploy Veyra Educate ke Hosting cPanel

## 📋 Persiapan

### 1. Pastikan Semua Code Sudah Ter-Push ke GitHub
```bash
git status     # Harus kosong (nothing to commit)
git log --oneline -3   # Lihat 3 commit terakhir
```

Jika ada yang belum ter-push, jalankan:
```bash
git add .
git commit -m "Your message"
git push origin main
```

---

## 📥 Langkah 1: Download ZIP dari GitHub

1. Buka browser → masuk ke: **https://github.com/veyratech/veyraeducate**
2. Klik tombol hijau **<> Code** di pojok kanan atas
3. Klik **Download ZIP**
4. Tunggu sampai download selesai (ukuran ~64 MB)
5. Simpan file ZIP di komputer (misal: `Desktop/veyraeducate-main.zip`)

---

## 📤 Langkah 2: Upload ke cPanel

### 2a. Login cPanel
- Buka website hosting Anda (biasanya `https://nama-domain:cPanel-port`)
- Masukkan username & password cPanel

### 2b. Buka File Manager
- Di dashboard cPanel, cari menu **"Files"** → klik **"File Manager"**
- Akan muncul jendela baru berisi folder-folder

### 2c. Upload ZIP
1. Di File Manager, pastikan Anda berada di folder `/public_html/`
2. Klik tombol **"Upload"** di toolbar atas
3. Pilih file ZIP yang tadi didownload (`veyraeducate-main.zip`)
4. Tunggu sampai progress bar penuh (bisa 2-5 menit)
5. Setelah selesai, klik **"Go Back"**

### 2d. Ekstrak ZIP
1. Di File Manager, cari file `veyraeducate-main.zip`
2. **Klik kanan** pada file ZIP tersebut
3. Pilih **"Extract"** atau **"Extract Files..."**
4. Klik **"Extract Files"** → tunggu sampai selesai
5. Setelah diekstrak, akan muncul folder bernama `veyraeducate-main/`

---

## 📁 Langkah 3: Pindahkan File ke Root

Ini langkah paling penting! Isi folder `veyraeducate-main/` harus pindah ke root `public_html/`.

### Cara A: Pakai File Manager (Paling Mudah)

1. Di File Manager, buka folder `/public_html/veyraeducate-main/`
2. **Centang semua** file & folder (atau tekan `Ctrl+A`)
3. Klik tombol **"Move"** di toolbar atas
4. Di kolom "Move to:", isi: `/public_html/`
5. Centang **"Overwrite existing files"** jika ada pilihan
6. Klik **"Move Files"**
7. Kembali ke folder `/public_html/` — sekarang semua file Laravel ada di sana
8. Hapus folder `/public_html/veyraeducate-main/` yang sudah kosong
9. Hapus juga file `veyraeducate-main.zip` (sudah tidak diperlukan)

### Cara B: Kalau Ada Terminal/cPanel Shell

```bash
cd /home/u77oazzk/public_html
mv veyraeducate-main/* ./
rm -rf veyraeducate-main
rm veyraeducate-main.zip
```

---

## 🔧 Langkah 4: Setup Storage Symlink

Laravel butuh symlink agar upload foto bisa diakses via web.

### Di File Manager:
1. Buka folder `/public_html/`
2. Klik kanan di area kosong → pilih **"New File"**
3. Buat file bernama `.htaccess` (perhatikan titik di depan!)
4. Isi dengan kode ini:
```apache
RewriteEngine On
RewriteRule ^storage/(.*)$ /storage/$1 [L]
```
5. Simpan

### Atau gunakan command (jika ada terminal):
```bash
cd /home/u77oazzk/public_html
ln -s ../u77oazzk_storage/app/public storage
chmod -R 775 storage/ bootstrap/cache/
```

---

## ⚙️ Langkah 5: Atur .env

1. Di File Manager, buka folder `/public_html/`
2. Cari file `.env.production`
3. **Copy** file tersebut → paste menjadi `.env` (tanpa extension)
4. **Edit** file `.env` dan pastikan isinya sesuai:
```bash
APP_ENV=production
APP_DEBUG=false
APP_URL=https://educate.veyracreative.site
SESSION_DRIVER=database
DB_CONNECTION=mysql
DB_HOST=[IP_REDACTED]
DB_DATABASE=u77oazzk_educate
DB_USERNAME=u77oazzk_educate
DB_PASSWORD=13februari2009
```

5. Simpan perubahan

---

## 🗄️ Langkah 6: Migrasi Database

### Opsi A: Via phpMyAdmin (Paling Aman)
1. Di cPanel, cari **"phpMyAdmin"**
2. Pilih database `u77oazzk_educate`
3. Buka tab **"SQL"**
4. Copy-paste semua isi file migration (jika ada file SQL)
5. Atau gunakan command artisan via terminal:
```bash
cd /home/u77oazzk/public_html
php artisan migrate --force
```

### Opsi B: Via cPanel Terminal
Jika hosting menyediakan terminal/cron:
```bash
ssh u77oazzk@educate.veyracreative.site
cd /home/u77oazzk/public_html
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🔄 Langkah 7: Clear Cache

Pastikan cache lama tidak mengganggu:
```bash
cd /home/u77oazzk/public_html
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## ✅ Langkah 8: Verifikasi

1. Buka browser → akses: **https://educate.veyracreative.site/admin/login**
2. Login dengan email admin yang sama
3. Cek beberapa halaman:
   - Dashboard admin
   - Kelola Homepage → upload foto
   - Pengaturan → test WhatsApp
   - Database & Backup → unduh backup

---

## 🔒 Keamanan Tambahan

Tambahkan proteksi di `.htaccess` (di folder root public_html):
```apache
<Files ".env">
    Require all denied
</Files>
<Files "composer.json">
    Require all denied
</Files>
<Files "artisan">
    Require all denied
</Files>
<FilesMatch "\.(env|config\.js)$">
    Require all denied
</FilesMatch>

# Blok akses ke folder sensitif
<DirectoryMatch "(app|config|vendor|database|routes|resources|tests)/">
    Require all denied
</DirectoryMatch>
```

---

## 📦 Pertanyaan Umum: Kenapa Folder Vendor Tidak Ada?

### Jawaban: **TIDAK PERLU UPLOAD FOLDER VENDOR!**

Folder `vendor/` itu **diabaikan oleh Git** (ada di `.gitignore`). Jadi kalau download ZIP dari GitHub, folder `vendor/` tidak akan ikut. Itu **normal dan benar**.

Kenapa? Karena vendor bisa di-generate ulang di server dengan Composer.

---

### Pilihan Deploy (Pilih Salah Satu):

#### ✅ Opsi A — Server Punya Composer (RECOMMENDED)
Upload hanya source code (~5 MB), lalu jalankan Composer di server:

```bash
# Di cPanel Terminal atau SSH:
cd /home/u77oazzk/public_html
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Keuntungan: Upload cepat (~5 MB), vendor disesuaikan dengan PHP version server.

#### ⚠️ Opsi B — Server TIDAK Punya Composer
Kamu perlu upload vendor secara manual.有两步：

**Step 1:** Generate ZIP sudah termasuk vendor di lokal:
```bash
# Jalankan di terminal lokal (Windows):
cd C:\xampp\htdocs\veyraeducate
zip -r veyra-full-deploy.zip . -x "vendor/*" -x "*.git*"
# Tunggu, karena vendor besar (~58 MB) → total ~64 MB
```

Atau lebih mudah: pakai tool seperti **WinRAR/7-Zip** → Archive → Tambahkan semua file KE CEPAT ZIP

**Step 2:** Upload ZIP tersebut ke cPanel dan ikuti langkah deploy biasa.

---

### 🔍 Cara Cek Apakah Hosting Punya Composer

1. Login cPanel
2. Cari menu **"Terminal"** atau **"SSH Access"**
3. Ketik: `which composer` atau `composer --version`
4. Kalau muncul versi Composer → punya!
5. Kalau "command not found" → tidak punya, pakai Opsi B

---

### 💡 Tips

- Jika hosting **tidak punya Composer**, kamu bisa request ke support hosting untuk install Composer, atau pakai Opsi B dengan upload vendor manual.
- Untuk hosting sharing murah (seperti idHost, Niagahoster, dll) biasanya **tidak ada Composer** — maka gunakan Opsi B.

| Masalah | Solusi |
|---|---|
| **500 Internal Server Error** | Cek log error di cPanel → Error Logs. Biasanya karena `.env` salah atau permission/storage |
| **White Screen** | Buka `/admin/login`, kalau masih white screen, cek file `storage/logs/laravel.log` via File Manager |
| **Database Connection Failed** | Pastikan `DB_PASSWORD` di `.env` benar. Cek juga apakah database `u77oazzk_educate` sudah dibuat di cPanel |
| **Upload Foto 404** | Pastikan symlink storage sudah dibuat. Cek URL: `https://domain/storage/homepage/bg/foto.jpg` |
| **Route Not Found** | Jalankan `php artisan route:cache` lagi setelah deploy |
| **Cache Corrupt** | Hapus semua file di `bootstrap/cache/` via File Manager, lalu jalankan `php artisan optimize:clear` |

---

## 📞 Butuh Bantuan?

Jika ada kendala, kirim screenshot error atau pesan errornya ke developer. 

Semoga berhasil! 🚀

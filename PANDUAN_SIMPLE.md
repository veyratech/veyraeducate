# 🚀 Panduan Deploy ke cPanel (Punya Terminal)

## 📋 Langkah-langkah

### 1️⃣ Download ZIP dari GitHub
- Buka: **https://github.com/veyratech/veyraeducate**
- Klik tombol **<> Code** → **Download ZIP**
- Simpan di komputer

---

### 2️⃣ Upload & Ekstrak via cPanel File Manager
1. Login cPanel → **File Manager**
2. Masuk folder `/public_html/`
3. Klik **Upload** → pilih ZIP yang didownload
4. Setelah selesai, klik kanan ZIP → **Extract**
5. Akan muncul folder `veyraeducate-main/`

---

### 3️⃣ Pindahkan ke Root
1. Buka folder `/public_html/veyraeducate-main/`
2. **Select All** → klik **Move**
3. Tujuan: `/public_html/`
4. Centang **"Overwrite existing files"**
5. Hapus folder kosong `veyraeducate-main/` & file ZIP

---

### 4️⃣ Setup Storage Symlink
Di File Manager, buat file `.htaccess` di root `/public_html/`:
```apache
RewriteEngine On
RewriteRule ^storage/(.*)$ /storage/$1 [L]
```

---

### 5️⃣ Buat .env
1. Copy file `.env.production` → paste jadi `.env`
2. Pastikan isi sesuai:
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

---

### 6️⃣ Buka Terminal cPanel
Cari menu **"Terminal"** atau **"SSH"** di cPanel, lalu jalankan:

```bash
# Masuk ke folder project
cd /home/u77oazzk/public_html

# Install Composer dependencies
composer install --no-dev --optimize-autoloader

# Migrasi database
php artisan migrate --force

# Clear & cache
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Selesai!
echo "Deploy selesai!"
```

---

### 7️⃣ Verifikasi
Buka browser → **https://educate.veyracreative.site/admin/login**

Login dengan kredensial admin yang sama.

---

## ✅ Checklist

- [ ] ZIP dari GitHub sudah didownload
- [ ] File Manager: upload & extract ZIP
- [ ] File Manager: pindah file ke root public_html
- [ ] File Manager: buat .htaccess
- [ ] File Manager: copy .env.production ke .env
- [ ] Terminal: composer install
- [ ] Terminal: php artisan migrate
- [ ] Terminal: php artisan optimize:clear + cache
- [ ] Browser: buka halaman admin

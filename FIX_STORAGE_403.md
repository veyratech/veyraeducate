# 🔧 Fix Storage 403 Error

## Masalah
File di `/storage/homepage/` return 403 Forbidden saat diakses via browser.

---

## ✅ Solusi:

### Step 1: Cek Struktur Symlink di Server
```bash
cd /home/u77oazzk/public_html/educate

# Cek symlink
ls -la public/storage
echo "---"

# Cek isi folder target
ls -la storage/app/public/homepage/
```

### Step 2: Hapus .htaccess yang Membuat 403
```bash
# Hapus .htaccess yang kita buat (ini penyebab 403!)
rm -f public/storage/.htaccess

# Test lagi
curl -sI "https://educate.veyracreative.site/storage/homepage/test-hero.jpg" | head -3
```

Harusnya muncul: `HTTP/2 200` atau `HTTP/2 404` (bukan 403)

### Step 3: Pastikan File Bisa Diakses
```bash
# Cek apakah file benar ada
ls -la storage/app/public/homepage/test-hero.jpg

# Test akses langsung ke file
curl -s "https://educate.veyracreative.site/storage/homepage/test-hero.jpg" | head -c 50
```

### Step 4: Clear Cache & Test Website
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```

Kirim output dari **Step 2**! 🙏
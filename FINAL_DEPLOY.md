# 🔧 Final Fix — Deploy Semua Patch

## Ringkasan Masalah
Error 500: `tempnam(): file created in the system's temporary directory`
Penyebab: LiteSpeed PHP berbeda dengan CLI PHP dalam hal akses ke /tmp.

---

## ✅ Jalankan di Server (SATU PER SATU):

### Step 1: Download semua file terbaru dari GitHub
```bash
cd /home/u77oazzk/public_html/educate

curl -o public/index.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/index.php"
curl -o config/view.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/config/view.php"
echo "✅ Files downloaded"
```

### Step 2: Buat folder yang dibutuhkan + permission
```bash
mkdir -p storage/tmp
chmod 777 storage/tmp
mkdir -p storage/framework/views
chmod 775 storage/framework/views
ls -la storage/ | grep tmp
echo "✅ Folders ready"
```

### Step 3: Hapus .htaccess tambahan yang kita buat sebelumnya
```bash
sed -i '/SetEnv TMPDIR/d' .htaccess
sed -i '/SetEnv TEMP/d' .htaccess
sed -i '/SetEnv TMP/d' .htaccess
rm -f public/storage/.htaccess
echo "✅ .htaccess dibersihkan"
```

### Step 4: Clear SEMUA cache + rebuild
```bash
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
echo "✅ Optimized"
```

### Step 5: Matikan DEBUG MODE (SANGAT PENTING!)
```bash
sed -i 's/APP_DEBUG=true/APP_DEBUG=false/' .env
grep APP_DEBUG .env
```
Harusnya muncul: `APP_DEBUG=false`

### Step 6: Re-cache sekali lagi setelah debug mati
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
echo "✅ Cache rebuilt with debug off"
```

### Step 7: TEST HASILNYA
```bash
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
curl -s -o /dev/null -w "Home: %{http_code}\n" https://educate.veyracreative.site/
curl -s -o /dev/null -w "Up: %{http_code}\n" https://educate.veyracreative.site/up
```

Kirim output dari **Step 7**! 🙏
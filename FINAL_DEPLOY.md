# 🔧 Final Fix — Cara Deploy Semua Patch

## Ringkasan Masalah
Error 500 pada semua halaman karena `tempnam()` gagal:
- LiteSpeed web server tidak bisa akses `/tmp` yang dimiliki root
- Solusi: gunakan folder user-writable `storage/tmp` dan view compiled path absolut

---

## ✅ Jalankan di Server (Copy-Paste Satu per Satu):

### Step 1: Download Semua File Terbaru
```bash
cd /home/u77oazzk/public_html/educate

curl -o public/index.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/index.php"
curl -o config/view.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/config/view.php"
echo "Step 1 done"
```

### Step 2: Buat Folder yang Dibutuhkan
```bash
mkdir -p storage/tmp
chmod 777 storage/tmp
mkdir -p storage/framework/views
echo "Step 2 done"
```

### Step 3: Hapus .htaccess Tambahan (Bersihkan)
```bash
# Hapus baris tambahan yang kita tambahkan sebelumnya
sed -i '/php_value upload_tmp_dir/d' .htaccess
sed -i '/php_value session.save_path/d' .htaccess
sed -i '/SetEnv TMPDIR/d' .htaccess
sed -i '/SetEnv TEMP/d' .htaccess
sed -i '/SetEnv TMP/d' .htaccess
sed -i '/Deny from all/d' public/storage/.htaccess 2>/dev/null
echo "Step 3 done"
```

### Step 4: Clear SEMUA Cache
```bash
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
echo "Step 4 done"
```

### Step 5: Matikan Debug Mode (PENTING!)
```bash
sed -i 's/APP_DEBUG=true/APP_DEBUG=false/' .env
grep APP_DEBUG .env
echo "Step 5 done"
```

### Step 6: Test
```bash
curl -s -w "\nHTTP:%{http_code}\n" "https://educate.veyracreative.site/admin/login" | head -5
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
curl -s -o /dev/null -w "Home: %{http_code}\n" https://educate.veyracreative.site/
```

Harusnya:
```
Login: 200
Home: 200
```

Kirim output dari **Step 6**! 🙏
# 🔧 Final Fix — Deploy Semua Patch

## Ringkasan Masalah
Error 500: `tempnam(): file created in the system's temporary directory`

---

## ✅ Jalankan di Server:

```bash
cd /home/u77oazzk/public_html/educate

# Step 1: Download index.php terbaru (sudah fix temp dir)
curl -o public/index.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/index.php"
echo "Step 1 done"

# Step 2: Buat folder yang dibutuhkan
mkdir -p storage/tmp
chmod 777 storage/tmp
mkdir -p storage/framework/views
echo "Step 2 done"

# Step 3: Hapus .htaccess tambahan yang tidak perlu
sed -i '/SetEnv TMPDIR/d' .htaccess
sed -i '/SetEnv TEMP/d' .htaccess  
sed -i '/SetEnv TMP/d' .htaccess
sed -i '/php_value upload_tmp_dir/d' .htaccess
sed -i '/php_value session.save_path/d' .htaccess
rm -f public/storage/.htaccess
echo "Step 3 done"

# Step 4: Clear SEMUA cache
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
echo "Step 4 done"

# Step 5: MATIKAN DEBUG MODE!
sed -i 's/APP_DEBUG=true/APP_DEBUG=false/' .env
grep APP_DEBUG .env

# Step 6: Re-cache dengan debug mati
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
echo "Step 6 done"

# Step 7: Test
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
curl -s -o /dev/null -w "Home: %{http_code}\n" https://educate.veyracreative.site/
curl -s -o /dev/null -w "Up: %{http_code}\n" https://educate.veyracreative.site/up
echo "All tests done!"
```

Kirim output dari **Step 7**! 🙏
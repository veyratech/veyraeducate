# 🔧 Fix HTTP 500 Setelah Update Controller

## Masalah
Setelah download controller terbaru dari GitHub, halaman login tetap return 500.

---

## ✅ Langkah Debug:

### Step 1: Cek Syntax PHP di Server
```bash
cd /home/u77oazzk/public_html/educate

php -l app/Http/Controllers/Admin/HomepageSectionController.php
```

Harusnya: `No syntax errors detected`

### Step 2: Cek Isi File yang Terdownload
```bash
head -30 app/Http/Controllers/Admin/HomepageSectionController.php
```

### Step 3: Hapus Backup & Re-cache
```bash
rm -f app/Http/Controllers/Admin/HomepageSectionController.php.bak
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*

/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### Step 4: Test Lagi
```bash
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```

Kirim output dari **Step 1 dan 4**! 🙏

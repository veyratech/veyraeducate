# 🔧 Debug HTTP 500 Setelah Update Controller

## Masalah
Login page kembali error 500 setelah download controller baru.

---

## ✅ Langkah Debug di Server:

### Step 1: Cek Syntax PHP
```bash
cd /home/u77oazzk/public_html/educate
php -l app/Http/Controllers/Admin/HomepageSectionController.php
```

Harusnya: `No syntax errors detected`

### Step 2: Cek Isi File (Baris 1-20)
```bash
head -20 app/Http/Controllers/Admin/HomepageSectionController.php
```

Apakah baris pertama `<?php` atau ada karakter aneh sebelum itu?

### Step 3: Hapus Semua Cache & Rebuild
```bash
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### Step 4: Test
```bash
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```

Kirim output dari **Step 1 dan 2**! 🙏

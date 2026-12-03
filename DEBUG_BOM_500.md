# 🔧 Debug HTTP 500 Setelah Update Controller

## Masalah
Login page kembali error 500 setelah download controller baru.

---

## ✅ Langkah Debug di Server:

### Step 1: Cek Apakah Ada BOM di File
```bash
cd /home/u77oazzk/public_html/educate

# Cek byte pertama (EF BB BF = UTF-8 BOM)
xxd app/Http/Controllers/Admin/HomepageSectionController.php | head -1
```

Kalau muncul `ef bb bf` di awal, berarti ada BOM yang bikin error!

### Step 2: Hapus BOM Kalau Ada
```bash
# Hapus BOM
sed -i '1s/^\xEF\xBB\xBF//' app/Http/Controllers/Admin/HomepageSectionController.php

# Verifikasi sudah bersih
head -c 10 app/Http/Controllers/Admin/HomepageSectionController.php | xxd
```

Harusnya muncul: `3c 3f 70 68 70` (= `<?php`)

### Step 3: Clear Cache & Test
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache

curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```

Kirim output dari **Step 1** dulu! 🙏

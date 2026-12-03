# 🔧 Fix HTTP 500 Setelah Update Controller

## Masalah
Login page error 500 setelah download controller baru dari GitHub.

---

## ✅ Solusi - Jalankan Urutan Ini:

### Step 1: Cek Syntax PHP
```bash
cd /home/u77oazzk/public_html/educate
php -l app/Http/Controllers/Admin/HomepageSectionController.php
```

Harusnya: `No syntax errors detected`

### Step 2: Cek Baris Pertama File
```bash
head -3 app/Http/Controllers/Admin/HomepageSectionController.php
```

Harusnya muncul:
```
<?php

namespace App\Http\Controllers\Admin;
```

❌ Kalau ada karakter aneh sebelum `<?php` (seperti `﻿`) → itu BOM!

### Step 3: Hapus BOM Kalau Ada
```bash
# Cara aman: baca file tanpa BOM, tulis ulang
python3 -c "
import sys
with open('app/Http/Controllers/Admin/HomepageSectionController.php', 'rb') as f:
    content = f.read()
if content.startswith(b'\xef\xbb\xbf'):
    content = content[3:]
    with open('app/Http/Controllers/Admin/HomepageSectionController.php', 'wb') as f:
        f.write(content)
    print('BOM removed')
else:
    print('No BOM found')
"
```

### Step 4: Clear Semua Cache
```bash
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### Step 5: Test
```bash
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```

Kirim output dari **Step 1 dan 2**! 🙏

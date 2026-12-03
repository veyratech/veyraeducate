# 🔧 Fix HTTP 500 Setelah Update Controller

## Masalah
Login page error 500 setelah download controller baru.

---

## ✅ Solusi - Jalankan Urutan Ini di Server:

### Step 1: Download Ulang Controller dari GitHub (Versi Benar)
```bash
cd /home/u77oazzk/public_html/educate

# Hapus file lama
rm -f app/Http/Controllers/Admin/HomepageSectionController.php

# Download versi terbaru dari GitHub
curl -o app/Http/Controllers/Admin/HomepageSectionController.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/app/Http/Controllers/Admin/HomepageSectionController.php"

echo "✅ Controller diunduh"
```

### Step 2: Verifikasi Tidak Ada BOM
```bash
# Cek 3 byte pertama
xxd app/Http/Controllers/Admin/HomepageSectionController.php | head -1
```

Harusnya muncul: `00000000: 3c3f 7068 700a 2020 2020 2020 2020 2020 2020  .<?php          `

❌ Kalau muncul `efbb bf` di awal = ada BOM!

### Step 3: Hapus BOM (Kalau Ada)
```bash
# Hapus BOM dengan sed
sed -i '1s/^\xEF\xBB\xBF//' app/Http/Controllers/Admin/HomepageSectionController.php

# Verifikasi lagi
head -1 app/Http/Controllers/Admin/HomepageSectionController.php
```

Harusnya baris pertama: `<?php`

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

Harusnya: `200`

Kirim output dari **Step 2**! 🙏

# 🔧 Fix — Hardcode Compiled View Path ke storage/tmp

## Masalah
`sys_get_temp_dir()` selalu balik `/tmp` yang tidak bisa ditulis web server LiteSpeed.
Solusi sebelumnya pakai `putenv()` dan `ini_set()` TIDAK berhasil.

**Cara baru:** Set hardcoded path ke `config/view.php` agar view compiler langsung pakai folder kita sendiri.

---

## ✅ Jalankan di Server:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download file terbaru
curl -o config/view.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/config/view.php"
echo "✅ Step 1 done"

# 2. Buat folder temp
mkdir -p storage/tmp
chmod 777 storage/tmp
echo "✅ Step 2 done"

# 3. Clear semua cache + rebuild hanya config
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
echo "✅ Step 3 done"

# 4. Test
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
curl -s -o /dev/null -w "Home: %{http_code}\n" https://educate.veyracreative.site/
```

Kirim output **Step 4**! 🙏
# 🔧 Fix — Disable View Cache Saja

## Masalah
`tempnam()` error karena `/tmp` tidak bisa ditulis oleh LiteSpeed web PHP.
`putenv()` dan `ini_set()` TIDAK berhasil override `sys_get_temp_dir()` di LiteSpeed.

---

## ✅ Solusi: Nonaktifkan View Cache + Gunakan File Cache

### Step 1: Jalankan Semua Command Ini
```bash
cd /home/u77oazzk/public_html/educate

# Hapus semua cache
rm -rf bootstrap/cache/*.php
rm -rf storage/framework/views/*

# Jangan jalankan view:cache atau route:cache!
# Hanya config:cache saja
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:clear
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache

# Matikan debug mode
sed -i 's/APP_DEBUG=true/APP_DEBUG=false/' .env

echo "✅ Done"
```

### Step 2: Test
```bash
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
curl -s -o /dev/null -w "Home: %{http_code}\n" https://educate.veyracreative.site/
```

**Kalau 200 → Berhasil!** View tidak di-cache sehingga tidak perlu tempnam().

Kirim hasilnya! 🙏
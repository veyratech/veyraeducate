# 🔧 Fix Error tempnam() — Panduan Deploy Lengkap

## Masalah
Error: `tempnam(): file created in the system's temporary directory`
Penyebab: Web server LiteSpeed di cPanel tidak bisa menulis ke `/tmp` root.

---

## ✅ Fix Sudah Ada di GitHub!

File `public/index.php` sudah diperbaiki dengan code override temp dir.

---

## 📋 Langkah-langkah Deploy di Server:

### Step 1: Download File Terbaru
```bash
cd /home/u77oazzk/public_html/educate

# Backup dulu
cp public/index.php public/index.php.bak-$(date +%s)

# Download versi terbaru dari GitHub
curl -o public/index.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/index.php"

echo "✅ index.php updated"
```

### Step 2: Buat Folder Temp
```bash
mkdir -p storage/tmp
chmod 777 storage/tmp
ls -la storage/tmp
echo "✅ storage/tmp siap"
```

### Step 3: Clear Semua Cache
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
echo "✅ Cache cleared"
```

### Step 4: Test
```bash
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/beranda
```

Harusnya muncul:
```
200
200
```

### Step 5: Test Simpan Hero Banner
Buka browser Chrome normal → Login → Admin → Homepage → Edit Hero Banner → Simpan perubahan
Seharusnya **BERHASIL** tanpa error! 🎉

---

## ⚠️ Jika Masih Error

Coba cek log terbaru setelah mencoba simpan:
```bash
tail -30 storage/logs/laravel.log
```

Kirim output-nya ke saya! 🙏
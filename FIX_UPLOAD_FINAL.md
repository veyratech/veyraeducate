# 🔧 Fix PHP Upload Settings — Panduan Lengkap

## Masalah
- `upload_max_filesize` masih 2M (terlalu kecil)
- File upload owned by `nobody:nobody` (bukan u77oazzk)
- php.ini lokal tidak terbaca

---

## ✅ Solusi: Tambahkan di public/index.php

Karena tidak bisa edit system php.ini, kita pakai cara lain — override langsung di `index.php`:

```bash
cd /home/u77oazzk/public_html/educate

# Backup dulu
cp public/index.php public/index.php.bak-$(date +%s)

# Edit file
nano public/index.php
```

Tambahkan baris ini **DI ATAS** `require __DIR__.'/../vendor/autoload.php';`:

```php
// Override PHP settings for shared hosting
ini_set('upload_max_filesize', '64M');
ini_set('post_max_size', '64M');
ini_set('max_execution_time', '300');
ini_set('memory_limit', '256M');
putenv('UPLOAD_MAX_FILESIZE=64M');
putenv('POST_MAX_SIZE=64M');
umask(0); // Agar file baru ownershipnya benar
```

Simpan (Ctrl+O → Enter → Ctrl+X).

---

## ✅ Test Setelah Edit

```bash
# Clear cache
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache

# Test
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
```

---

## ✅ Coba Upload Lagi

1. Buka Chrome → Login → Pengaturan Homepage
2. Edit Hero Banner
3. Pilih foto (> 2MB sekarang harusnya bisa!)
4. Klik Simpan

Harusnya berhasil dan foto muncul! 🚀
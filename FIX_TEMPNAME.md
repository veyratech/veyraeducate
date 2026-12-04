# 🔧 Fix Error tempnam() — Permanent Solution

## Masalah
Error `tempnam(): file created in the system's temporary directory` terjadi karena:
- Web server (LiteSpeed) menjalankan PHP dengan config `/tmp` yang berbeda dari SSH
- Folder `/tmp` milik web server tidak bisa ditulis atau sudah penuh
- Setingan `export TMPDIR` hanya berlaku untuk session SSH, tidak untuk web server

---

## ✅ Solusi — Edit `public/index.php`

Tambahkan baris ini di **bawah** `<?php` paling atas:

```php
// Force temp directory to user-writable path (fixes tempnam errors on shared hosting)
$customTmp = __DIR__ . '/../storage/tmp';
if (!is_dir($customTmp)) {
    @mkdir($customTmp, 0777, true);
}
putenv("TMPDIR={$customTmp}");
putenv("TEMP={$customTmp}");
putenv("TMP={$customTmp}");
$_ENV['TMPDIR'] = $customTmp;
$_ENV['TEMP'] = $customTmp;
$_ENV['TMP'] = $customTmp;
ini_set('upload_tmp_dir', $customTmp);
ini_set('session.save_path', $customTmp);
```

**Langkah-langkah di server:**

```bash
cd /home/u77oazzk/public_html/educate

# 1. Buat folder tmp yang aman
mkdir -p storage/tmp
chmod 777 storage/tmp

# 2. Backup index.php dulu
cp public/index.php public/index.php.bak

# 3. Tambahkan code di atas ke index.php
# (bisa pakai nano/vi, atau download patch dari GitHub)
```

### Langkah 3: Download & Apply Patch
```bash
# Download versi terbaru dari repo
curl -o app/Http/Kernel.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/app/Http/Kernel.php"

# Atau edit manual: tambahkan di public/index.php seperti contoh di atas
```

### Langkah 4: Clear Cache
```bash
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
```

### Langkah 5: Test
```bash
# Akses halaman admin
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login

# Coba simpan Hero Banner di browser
```

---

## Alternative: Edit via cPanel File Manager

Jika akses terminal terbatas:

1. Buka cPanel → File Manager
2. Buka file: `/public_html/educate/public/index.php`
3. Tambahkan code berikut di baris kedua (setelah `<?php`):
```php
putenv("TMPDIR=".__DIR__.'/../storage/tmp');
ini_set('upload_tmp_dir', __DIR__.'/../storage/tmp');
@mkdir(__DIR__.'/../storage/tmp', 0777, true);
```
4. Save
5. Buat folder `storage/tmp` di File Manager, beri permission 777

Setelah itu coba simpan Hero Banner lagi! 🚀
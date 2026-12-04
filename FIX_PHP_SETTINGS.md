# 🔧 Fix PHP Settings — Upload Ukuran & Ownership

## Masalah
- php.ini di root folder tidak terbaca oleh web server
- umask masih 0002, sehingga file baru owned by `nobody:nobody`

---

## ✅ Solusi: Edit System PHP.ini + Restart PHP-FPM

### Step 1: Edit php.ini Sistem
```bash
cd /home/u77oazzk/public_html/educate

# Buka dan edit file ini
nano /opt/cpanel/ea-php84/root/etc/php.ini
```

Tambahkan di bagian paling bawah:
```ini
; Upload settings
upload_max_filesize = 64M
post_max_size = 64M
max_execution_time = 300
memory_limit = 256M
umask = 0000
```

Simpan: Ctrl+O → Enter → Ctrl+X

### Step 2: Restart PHP-FPM (Penting!)
```bash
# Cara 1: Via terminal (jika ada akses)
systemctl restart lsphp84.service 2>/dev/null || \
systemctl restart php-fpm 2>/dev/null || \
echo "Coba via cPanel: Select PHP Version → Options → Restart"

# Cara 2: Via cPanel File Manager
# Edit: public/index.php
# Tambahkan baris ini di baris pertama setelah <?php:
# putenv('UPLOAD_MAX_FILESIZE=64M');
# ini_set('upload_max_filesize', '64M');
# ini_set('post_max_size', '64M');
```

### Step 3: Verifikasi
```bash
# Test umask
/opt/cpanel/ea-php84/root/usr/bin/php -r "echo 'Umask: ' . substr(sprintf('%o', umask()), -4) . PHP_EOL;"

# Test upload size
/opt/cpanel/ea-php84/root/usr/bin/php -i | grep "upload_max"
```

Harusnya muncul:
- Umask: 0000
- upload_max_filesize => 64M

### Step 4: Test Upload Baru
Setelah itu coba upload foto hero banner lagi via browser!

Kirim output dari **Step 3**! 🙏

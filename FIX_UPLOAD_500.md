# 🔧 Fix Error 500 Saat Simpan Foto Homepage

## Masalah
Error 500 saat klik simpan di pengaturan homepage untuk ganti foto.

## Penyebab Kemungkinan
1. Folder storage belum ada
2. Permission salah
3. Route salah (mungkin menu mengarah ke route yang salah)

---

## ✅ Solusi — Jalankan di Terminal Server:

### Step 1: Buat Folder Storage yang Dibutuhkan
```bash
cd /home/u77oazzk/public_html/educate

# Buat semua folder storage yang dibutuhkan
mkdir -p storage/app/public/homepage
mkdir -p storage/app/public/homepage/bg
mkdir -p storage/app/public/homepage/items
mkdir -p storage/app/public/homepage/steps
mkdir -p storage/app/public/homepage/testimonials
mkdir -p storage/app/public/homepage/apps

echo "✅ Folder storage dibuat"
```

### Step 2: Set Permission
```bash
# Beri permission yang tepat
chmod -R 775 storage/
chown -R u77oazzk:u77oazzk storage/

echo "✅ Permission diatur"
```

### Step 3: Verifikasi Symlink
```bash
# Cek apakah symlink masih ada
ls -la public/storage

# Kalau tidak ada, buat ulang
rm -rf public/storage
ln -s ../storage/app/public public/storage

echo "✅ Symlink diverifikasi"
```

### Step 4: Test Upload via Artisan
```bash
# Test apakah bisa write ke storage
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
\$path =Storage::disk('public')->put('homepage/test.jpg', 'test');
echo 'Upload path: ' . \$path . PHP_EOL;
echo 'URL: /storage/' . \$path . PHP_EOL;
"
```

### Step 5: Clear Cache & Test Website
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
curl -s -o /dev/null -w "%{http_code}\n" https://educate.veyracreative.site/admin/login
```

---

## 📋 Checklist Setelah Fix
- [ ] Folder `storage/app/public/homepage/` ada
- [ ] Symlink `public/storage` → `storage/app/public` ada
- [ ] Permission 775 untuk folder storage
- [ ] Website masih bisa diakses (HTTP 200)

Kirim output dari setiap step! 🚀

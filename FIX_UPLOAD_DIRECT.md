# 🔧 Fix Upload — Simpan Langsung ke Public Folder

## Masalah
File upload tersimpan tapi tidak muncul karena symlink bermasalah di shared hosting.

---

## ✅ Solusi Sudah Di-push ke GitHub!

`config/filesystems.php` sudah diubah agar upload langsung ke folder `public/storage/`.

---

## Langkah Deploy di Server:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download config terbaru dari GitHub
curl -o config/filesystems.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/config/filesystems.php"
echo "✅ Step 1 done"
```

```bash
# 2. Hapus symlink lama, buat folder fisik baru
rm -f public/storage
mkdir -p public/storage/homepage/bg
mkdir -p public/storage/homepage/items  
mkdir -p public/storage/homepage/steps
mkdir -p public/storage/homepage/testimonials
mkdir -p public/storage/homepage/apps
chmod -R 777 public/storage/
echo "✅ Step 2 done"
```

```bash
# 3. Pindahkan file yang sudah ada dari storage lama
cp -r storage/app/public/homepage/* public/storage/homepage/ 2>/dev/null || true
echo "✅ Step 3 done"
```

```bash
# 4. Clear cache (JANGAN pakai optimize:clear!)
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
echo "✅ Step 4 done"
```

```bash
# 5. Test hasilnya
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
ls -la public/storage/homepage/ | head -5
```

Kirim output dari **Step 5**! 🚀
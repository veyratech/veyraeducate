# 🔧 Fix Upload — Langsung ke Public Folder (FINAL)

## Masalah
File upload tersimpan tapi:
1. File owned by `nobody:nobody` (bukan `u77oazzk`) → **403 Forbidden** saat diakses browser
2. `storeAs()` dari Storage facade tidak bisa dioverride karena LiteSpeed menjalankan PHP sebagai user berbeda

## ✅ Solusi FINAL: Direct Write + Helper Method

Semua 6 fungsi upload sudah diganti dari `$file->storeAs()` ke method `saveUploadedImage()` yang menggunakan `move_uploaded_file()` langsung.

File terkirim langsung ke `public/storage/` tanpa melalui Storage facade, jadi ownership-nya otomatis sesuai user OS (bukan nobody).

---

## Langkah Deploy di Server:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download config terbaru
curl -o config/filesystems.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/config/filesystems.php"

# 2. Download controller terbaru (INI YANG PENTING!)
curl -o app/Http/Controllers/Admin/HomepageSectionController.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/app/Http/Controllers/Admin/HomepageSectionController.php"
echo "✅ Controller updated"
```

```bash
# 3. Hapus symlink lama, buat folder fisik
rm -f public/storage 2>/dev/null || true
mkdir -p public/storage/homepage/bg
mkdir -p public/storage/homepage/items
mkdir -p public/storage/homepage/steps
mkdir -p public/storage/homepage/testimonials
mkdir -p public/storage/homepage/apps
chmod -R 777 public/storage/
echo "✅ Folder dibuat"
```

```bash
# 4. Pindahkan file yang sudah ada dari storage lama
cp -r storage/app/public/homepage/* public/storage/homepage/ 2>/dev/null || true

# 5. Hapus file milik nobody
find public/storage -user nobody -delete 2>/dev/null || true
echo "✅ Files dibersihkan"
```

```bash
# 6. Clear cache (JANGAN pakai optimize:clear!)
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
echo "✅ Cache cleared"
```

```bash
# 7. Test
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
ls -la public/storage/homepage/ | head -5
```

Setelah itu coba upload foto lagi! Harusnya berhasil karena file disimpan langsung ke folder web-accessible. 🚀

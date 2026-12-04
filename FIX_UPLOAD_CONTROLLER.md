# 🔧 Fix Upload — Ganti Semua storeAs dengan Direct Write

## Masalah
Semua upload menggunakan `$file->storeAs()` yang menyimpan file milik `nobody:nobody`.

---

## ✅ Solusi: Gunakan Helper Method Baru

File `HomepageSectionController.php` sudah ditambah helper method `saveUploadedImage()`.
Tinggal ganti semua pemanggilan `storeAs` di server.

---

## Jalankan di Server:

```bash
cd /home/u77oazzk/public_html/educate

# Download controller terbaru dari GitHub
curl -o app/Http/Controllers/Admin/HomepageSectionController.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/app/Http/Controllers/Admin/HomepageSectionController.php"
echo "✅ Controller diunduh"
```

```bash
# Verify helper method ada
grep -c "saveUploadedImage" app/Http/Controllers/Admin/HomepageSectionController.php
```

Harusnya muncul angka **6** (1 definisi + 5 pemanggilan).

```bash
# Clear cache
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
echo "✅ Cache cleared"
```

```bash
# Test
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
```

Setelah itu coba upload foto lagi! 🚀
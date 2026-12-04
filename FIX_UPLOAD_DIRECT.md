# 🔧 Fix Upload — Simpan Langsung ke Public Folder

## Masalah
File upload tersimpan tapi tidak muncul karena:
1. Symlink `public/storage` bermasalah di shared hosting
2. File owned by `nobody:nobody` bukan `u77oazzk`
3. 403 Forbidden saat akses file

---

## ✅ Solusi: Simpan Langsung ke `public/storage/`

File `config/filesystems.php` sudah diubah agar upload langsung ke folder `public/storage/` (bukan symlink).

---

## Langkah Deploy di Server:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download file terbaru dari GitHub
curl -o config/filesystems.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/config/filesystems.php"
echo "✅ Step 1 done"
```

```bash
# 2. Hapus symlink lama, buat folder fisik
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
# 4. Clear cache
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
echo "✅ Step 4 done"
```

```bash
# 5. Test
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
ls -la public/storage/homepage/ | head -5
```

Setelah itu coba upload foto lagi! Harusnya langsung muncul karena file disimpan di folder web-accessible langsung. 🚀
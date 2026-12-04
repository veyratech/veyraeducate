# 🔧 Fix Upload — Deploy ke Server

## Masalah
Upload foto gagal karena:
1. `upload_max_filesize` default 2M (terlalu kecil)
2. File owned by `nobody:nobody` (bukan u77oazzk)

---

## ✅ Solusi Sudah Di-push ke GitHub!

File `public/index.php` sudah ditambah code untuk override setting upload + umask.

---

## Langkah Deploy di Server:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download index.php terbaru dari GitHub
curl -o public/index.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/public/index.php"
echo "✅ Step 1 done"
```

```bash
# 2. Hapus file lama yang masih owned nobody
find storage -user nobody -delete 2>/dev/null
chmod -R 777 storage/
echo "✅ Step 2 done"
```

```bash
# 3. Clear cache
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
echo "✅ Step 3 done"
```

```bash
# 4. Test
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
```

Setelah itu coba upload foto lagi di browser! Harusnya berhasil sekarang. 🚀
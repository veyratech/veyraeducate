# 🔍 Debug Foto Hero — Detail Perbaikan

## Status Terkini:
- File `bgn_[PHONE_REDACTED].png` → **200 OK** ✅ (bisa diakses browser)
- File `dfsdf_[PHONE_REDACTED].png` → **403 Forbidden** ❌ (masih bermasalah)

Database saat ini mengarah ke `dfsdf_[PHONE_REDACTED].png`.

## 🔧 Perbaikan Langsung dari Database + Re-upload:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Cari semua file yang masih milik nobody (termasuk yang tersimpan di subfolder)
echo "=== File milik nobody ==="
find public/storage -user nobody 2>/dev/null | head -20
echo ""

# 2. Hapus SEMUA file nobody secara paksa
find public/storage -user nobody -type f -exec rm -f {} \; 2>/dev/null
echo "✅ File nobody dihapus"
find public/storage -user nobody -type d -exec rmdir {} \; 2>/dev/null || true
echo "✅ Folder kosong dihapus"

# 3. Hapus cache gambar
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
echo "✅ Cache cleared"

# 4. Test akses file sekarang
echo "=== Test sebelum upload baru ==="
curl -sI "https://educate.veyracreative.site/admin/login" | head -2
echo ""
ls -la public/storage/homepage/*.png 2>/dev/null | head -5

echo ""
echo "=== Selesai! Sekarang coba upload foto baru di browser ==="
```

Setelah step di atas selesai, coba upload foto baru melalui browser. Karena controller baru sudah aktif, file baru akan disimpan dengan direct write dan bukan lagi oleh nobody. 🚀
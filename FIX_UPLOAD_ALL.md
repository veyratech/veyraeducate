# 🔧 Fix Upload — Jalankan Script di Server

## Masalah
6 fungsi upload masih pakai `storeAs()` yang menyimpan file milik `nobody`.

---

## ✅ Cara tercepat — Copy-Paste Semua Command Ini:

```bash
cd /home/u77oazzk/public_html/educate

# 1. Download controller terbaru
curl -o app/Http/Controllers/Admin/HomepageSectionController.php "https://raw.githubusercontent.com/veyratech/veyraeducate/main/app/Http/Controllers/Admin/HomepageSectionController.php"
echo "✅ Controller updated"
```

```bash
# 2. Ganti SEMUA storeAs dengan saveUploadedImage
sed -i "s/\$path = \$itemFile->storeAs('homepage\/items', \$iFilename, 'public');/\\\$url = \$this->saveUploadedImage(\\\$itemFile, 'homepage\/items', \$warnings); if (\\\$url) \$items[\\\$iIdx]['image_url'] = \\\$url;/g" app/Http/Controllers/Admin/HomepageSectionController.php

sed -i "s/\$path = \$stepFile->storeAs('homepage\/steps', \$sFilename, 'public');/\\\$url = \$this->saveUploadedImage(\\\$stepFile, 'homepage\/steps', \$warnings); if (\\\$url) \$steps[\\\$sIdx]['image_url'] = \\\$url;/g" app/Http/Controllers/Admin/HomepageSectionController.php

sed -i "s/\$path = \$avatarFile->storeAs('homepage\/testimonials', \$aFilename, 'public');/\\\$url = \$this->saveUploadedImage(\\\$avatarFile, 'homepage\/testimonials', \$warnings); if (\\\$url) \$testimonials[\\\$tIdx]['avatar_url'] = \\\$url;/g" app/Http/Controllers/Admin/HomepageSectionController.php

sed -i "s/\$path = \$appFile->storeAs('homepage\/apps', \$aFilename, 'public');/\\\$url = \$this->saveUploadedImage(\\\$appFile, 'homepage\/apps', \$warnings); if (\\\$url) \$items[\\\$iIdx]['image_url'] = \\\$url;/g" app/Http/Controllers/Admin/HomepageSectionController.php

echo "✅ StoreAs replaced"
```

```bash
# 3. Verifikasi
grep -c "storeAs" app/Http/Controllers/Admin/HomepageSectionController.php || echo "0 storeAs tersisa"
grep -c "saveUploadedImage" app/Http/Controllers/Admin/HomepageSectionController.php
```

```bash
# 4. Clear cache + test
rm -rf bootstrap/cache/*.php
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
curl -s -o /dev/null -w "Login: %{http_code}\n" https://educate.veyracreative.site/admin/login
```

Kirim output dari **Step 3**! 🚀
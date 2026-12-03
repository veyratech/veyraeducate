# 🔧 Fix: View Path Not Found Error

## Penyebab
File `resources/views` **tidak lengkap** di server. Biasanya karena:
- ZIP extract tidak sempurna
- File upload terputus
- Permission salah

---

## ✅ Solusi — Jalankan di Terminal:

### 1. Cek Apakah Folder Views Ada
```bash
cd /home/u77oazzk/public_html/educate
ls -la resources/views | head -10
```

Harusnya muncul daftar folder seperti:
```
admin/
apps/
auth/
components/
layouts/
partials/
... dll
```

❌ **Kalau kosong atau error** → file tidak ter-upload dengan benar!

### 2. Hapus Cache View yang Corrupt
```bash
rm -rf storage/framework/views/*
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:clear
```

### 3. Buat Ulang Cache View
```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache
```

### 4. Kalau Masih Error — Re-upload dari GitHub

Karena file mungkin hilang/rusak, cara paling aman:

**Di cPanel File Manager:**
1. Hapus folder `/public_html/educate/resources/`
2. Download ulang ZIP dari GitHub
3. Extract ZIP baru
4. Copy folder `resources/` dari hasil extract ke `/public_html/educate/`
5. Jangan timpa file lain, cukup overwrite folder `resources/`

**Atau pakai terminal:**
```bash
# Backup dulu
mv resources resources.bak

# Download ulang dari GitHub (ganti dengan URL terbaru)
wget https://github.com/veyratech/veyraeducate/archive/refs/heads/main.zip
unzip main.zip
mv veyraeducate-main/resources ./
rm main.zip
rm -rf veyraeducate-main

# Clear cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:clear
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
```

---

## 📋 Checklist Setelah Fix

```bash
# Test satu per satu
/opt/cpanel/ea-php84/root/usr/bin/php artisan optimize:clear
/opt/cpanel/ea-php84/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan route:cache
/opt/cpanel/ea-php84/root/usr/bin/php artisan view:cache

# Kalau tidak ada error → coba akses website
curl -s -o /dev/null -w "%{http_code}" https://educate.veyracreative.site/admin/login
```

Harusnya muncul `200` atau `302` (redirect ke login).

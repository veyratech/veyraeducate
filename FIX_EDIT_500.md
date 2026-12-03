# 🔧 Fix Error 500 di Halaman Edit Homepage

## Masalah
Error 500 saat mengakses halaman edit homepage section.

## Penyebab Kemungkinan
1. JavaScript fetch API ke endpoint yang tidak ada
2. Route model binding bermasalah
3. View partial yang tidak ditemukan

---

## ✅ Solusi - Langkah 1: Cek Browser Console

Buka browser → F12 → Console tab
Lihat pesan error lengkap apa yang muncul.

Kemungkinan besar ada request ke:
- `/admin/beranda/{id}` (GET) - halaman edit
- Atau ada AJAX call ke endpoint tertentu

## Langkah 2: Test Endpoint via Command Line

```bash
cd /home/u77oazzk/public_html/educate

# Test halaman index dulu
curl -s https://educate.veyracreative.site/admin/beranda -D- | head -20
```

Kalau redirect ke login, berarti perlu cek session.

## Langkah 3: Cek Apakah Ada File JavaScript yang Bermasalah

```bash
# Cari semua fetch/ajax call di file blade
grep -r "fetch\|axios\|XMLHttpRequest" resources/views/admin/homepage/ --include="*.blade.php"
```

## Langkah 4: Verifikasi Database Ada Data

```bash
/opt/cpanel/ea-php84/root/usr/bin/php artisan tinker --execute="
\$sections = App\Models\HomepageSection::all();
echo 'Total sections: ' . \$sections->count() . PHP_EOL;
foreach(\$sections as \$s) {
    echo '- [' . \$s->id . '] ' . \$s->key . ': ' . \$s->title . PHP_EOL;
}
"
```

Kirim hasil dari command di atas! 🙏

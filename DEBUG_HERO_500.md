# 🔧 Debug Error Hero Banner 500

## Masalah
Error 500 saat edit dan simpan hero banner.

---

## ✅ Langkah Debug:

### 1. Cek Debug Mode Sudah Aktif
```bash
cd /home/u77oazzk/public_html/educate
grep APP_DEBUG .env
```

Harusnya: `APP_DEBUG=true`

### 2. Coba Simpan Lagi & Screenshot Error
Setelah debug aktif:
1. Buka browser normal
2. Login → Pengaturan Homepage
3. Edit Hero Banner
4. Ganti foto → klik Simpan
5. **Screenshot halaman error** yang muncul!

### 3. Atau Cek Log Server
```bash
tail -50 storage/logs/laravel.log
```

Kirim pesan error lengkapnya ke saya! 🙏

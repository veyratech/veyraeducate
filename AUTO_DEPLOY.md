# Veyra Educate — Panduan Deploy Otomatis

## 📋 Ringkasan Sistem

Karena keterbatasan **cPanel shared hosting** (tidak bisa jalankan `exec()` atau git langsung dari PHP), sistem ini menggunakan pendekatan **webhook + scheduler** yang berjalan di cron job server kamu.

```
GitHub Push → Webhook Server → File Trigger → Cron Laravel → Deploy Otomatis
```

| Komponen | Fungsi |
|----------|--------|
| `POST /deploy/webhook` | Terima sinyal dari GitHub saat push |
| `DeployRunCommand` | Perintah artisan yang dijalankan cron setiap menit |
| Cron Job | Mengecek & menjalankan deploy otomatis |
| Log | `storage/logs/deploy.log` |

---

## 🚀 Langkah Setup (Hanya Sekali)

### 1️⃣ Generate Secret Webhook

Login ke cPanel → masuk **Terminal** (atau SSH), lalu jalankan:

```bash
cd /home/u77oazzk/public_html/educate
php artisan deploy:secret
```

Simpan nilai secret yang muncul.

Kemudian tambahkan ke file `.env` di server (bukan lokal):
```ini
DEPLOY_WEBHOOK_SECRET=isi_dengan_nilai_dari_command_di_atas
```

### 2️⃣ Konfigurasi Cron Job di cPanel

Masuk cPanel → **Cron Jobs**, tambahkan baris berikut:

```
* * * * * cd /home/u77oazzk/public_html/educate && php artisan schedule:run >> /dev/null 2>&1
```

Ini sudah wajib ada agar deploy otomatis berjalan.

### 3️⃣ Setting GitHub Secrets

Pergi ke repository GitHub kamu → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**

Tambahkan dua secret ini:

| Nama Secret | Nilai |
|-------------|-------|
| `DEPLOY_WEBHOOK_URL` | `https://educate.veyracreative.site/deploy/webhook` |
| `DEPLOY_WEBHOOK_SECRET` | isi dengan secret dari langkah 1 |

---

## 🔄 Cara Kerja Setelah Setup Selesai

Setiap kali kamu melakukan **push** ke branch `main`:

1. **GitHub Actions** mengirim request POST ke webhook server kamu
2. Webhook menyimpan sinyal ke file `storage/deploy-trigger.json`
3. **Cron job** setiap menit membaca file tersebut
4. Jika ada sinyal, Laravel menjalankan `deploy:run` yang akan:
   - Backup database
   - Git pull kode terbaru
   - Clear cache & rebuild autoload
   - Jalankan migration
   - Re-cache konfigurasi
5. Hasil dicatat di `storage/logs/deploy.log`

---

## 🎯 Manual Trigger (Jika Ada Masalah)

Jika deploy otomatis tidak jalan (misalnya `exec()` diblokir cPanel), kamu bisa menjalankan manual via terminal cPanel:

```bash
# Cek apakah ada trigger yang menanti
cat storage/deploy-trigger.json

# Jalankan deploy manual
php artisan deploy:run

# Lihat log deploy
tail -f storage/logs/deploy.log
```

---

## 📊 Artisan Commands

```bash
# Generate secret webhook baru
php artisan deploy:secret

# Tampilkan info webhook & konfigurasi
php artisan deploy:info

# Jalankan deploy secara manual
php artisan deploy:run

# Lihat log deploy
tail -f storage/logs/deploy.log
```

---

## ⚠️ Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Webhook gagal menghubungi server | Pastikan domain `educate.veyracreative.site` terbuka dan SSL aktif |
| Deploy tidak jalan setelah push | Cek `storage/logs/deploy.log` untuk detail error |
| `exec()` diblokir cPanel | Gunakan cara manual: `php artisan deploy:run` lewat terminal |
| Git pull ditolak (permission) | Pastikan folder VEYRA punya permission yang benar (775) |
| Migration报错 | Cek koneksi database di `.env`, pastikan kredensial benar |
| Halaman error 500 | Buka `APP_DEBUG=true` sementara, cek `storage/logs/laravel.log` |
| Cron tidak berjalan | Verifikasi di cPanel → Cron Jobs bahwa task sudah tercatat |

---

## 📁 File yang Dibuat untuk Fitur Ini

| Path | Tipe |
|------|------|
| `config/deploy.php` | Konfigurasi deploy |
| `app/Http/Controllers/Admin/DeployController.php` | Webhook controller |
| `app/Console/Commands/DeployRunCommand.php` | Command artisan untuk eksekusi deploy |
| `app/Console/Commands/DeploySecretCommand.php` | Command generate secret |
| `app/Console/Commands/DeployInfoCommand.php` | Command info/status |
| `.github/workflows/deploy.yml` | GitHub Actions otomatis saat push |
| `.github/workflows/deploy-manual.yml` | GitHub Actions bisa dipicu manual dari UI |
| `routes/admin.php` | Ditambah route `/deploy/webhook` & `/deploy/info` |
| `routes/console.php` | Ditambah scheduled command `deploy:run` setiap menit |
| `config/logging.php` | Ditambah channel `deploy` untuk log terpisah |
| `.env.production` | Ditambah variabel `DEPLOY_*` |

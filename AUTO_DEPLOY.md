# 🚀 Veyra Educate — Auto-Deploy System

## Status: ✅ SIAP DIGUNAKAN

Webhook auto-deploy sudah berjalan di server kamu. Berikut cara kerjanya:

```
GitHub Push → Webhook → File Trigger → Cron Laravel → Deploy Otomatis
```

---

## 📋 Setup yang Sudah Selesai

| Item | Status |
|------|--------|
| Webhook endpoint `/deploy/webhook` | ✅ Berfungsi |
| Secret validation | ✅ Aktif |
| Trigger file di `storage/deploy-trigger.json` | ✅ Berfungsi |
| Command `deploy:run` | ✅ Berfungsi |
| Cron job untuk scheduler | ⏳ Perlu setup di cPanel |
| GitHub Secrets | ⏳ Perlu setup di GitHub |

---

## 🔧 Langkah Terakhir (3 Menit)

### 1. Setup Cron Job di cPanel

Login cPanel → **Cron Jobs** → Tambah baru:

```cron
* * * * * cd /home/u77oazzk/public_html/educate && /opt/cpanel/ea-php83/root/usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

Simpan dan selesai! Cron akan jalan setiap menit mengecek trigger deploy.

### 2. Setup GitHub Secrets

Pergi ke repository GitHub → **Settings** → **Secrets and variables** → **Actions** → **New repository secret**

Tambahkan 2 secrets:

| Name | Value |
|------|-------|
| `DEPLOY_WEBHOOK_URL` | `https://educate.veyracreative.site/deploy/webhook` |
| `DEPLOY_WEBHOOK_SECRET` | `c78678a069fe6f2f05e20b4ed2cc0978fcb88ddd3d143860ea382c1974fcb1a3` |

---

## 📲 Cara Pakai Sehari-hari

### Otomatis (Recommended)
Setelah setup selesai di atas, cukup:
```bash
git add .
git commit -m "feat: ... "
git push origin main
```
GitHub akan otomatis kirim webhook → server deploy sendiri dalam ≤1 menit.

### Manual (Jika maaraf)
Di terminal cPanel:
```bash
cd /home/u77oazzk/public_html/educate
git pull origin main
/opt/cpanel/ea-php83/root/usr/bin/php artisan optimize
```

---

## 🛠️ Commands yang Tersedia

```bash
# Generate secret baru (jika perlu rotate)
/opt/cpanel/ea-php83/root/usr/bin/php artisan deploy:secret

# Cek info webhook
curl https://educate.veyracreative.site/deploy/info

# Test trigger manual
curl -X POST https://educate.veyracreative.site/deploy/webhook \
  -H "Content-Type: application/json" \
  -H "X-Webhook-Secret: <secret>" \
  -d '{"ref":"refs/heads/main","head_commit":{"id":"test"}}'

# Jalankan deploy manual
/opt/cpanel/ea-php83/root/usr/bin/php artisan deploy:run

# Cek log deploy
tail -f storage/logs/laravel.log
```

---

## 🔐 Keamanan

- Webhook memerlukan header `X-Webhook-Secret` yang sama dengan value di `.env`
- Jika secret tidak cocok, response `403 Unauthorized`
- Secret disimpan di GitHub Secrets (tidak terpapar di kode)

---

## 📁 File yang Dibuat

| File | Fungsi |
|------|--------|
| `app/Http/Controllers/Admin/DeployController.php` | Webhook handler |
| `app/Console/Commands/DeployRunCommand.php` | Eksekutor deploy |
| `app/Console/Commands/DeploySecretCommand.php` | Generate secret |
| `config/deploy.php` | Konfigurasi deploy |
| `.github/workflows/deploy.yml` | GitHub Actions workflow |
| `routes/web.php` | Route webhook (di luar auth) |
| `routes/console.php` | Scheduled command |
| `config/logging.php` | Channel log deploy |

---

## ❓ Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Webhook 500 | Pastikan route ada di LUAR grup `middleware('auth')` |
| Trigger file tidak muncul | Cek permission `storage/` harus writable (775) |
| Deploy tidak jalan otomatis | Cek cron job di cPanel → Cron Jobs |
| Secret tidak cocok | Verify value di GitHub Secrets matches `.env` |

---

**Selamat! Auto-deploy sistem kamu sudah siap!** 🎉
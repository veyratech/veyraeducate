# ============================================
# COPY PASTE SCRIPT — Fix Deploy Webhook
# Jalankan di terminal cPanel (/home/u77oazzk/public_html/educate)
# ============================================

cd /home/u77oazzk/public_html/educate

echo "=== 1. Perbaiki permission storage ==="
chmod -R 775 storage/framework/
chmod -R 775 bootstrap/cache/
ls -la storage/framework/ | grep views

echo ""
echo "=== 2. Kembalikan APP_DEBUG=false ==="
sed -i 's/^APP_DEBUG=true$/APP_DEBUG=false/' .env
grep "^APP_DEBUG" .env

echo ""
echo "=== 3. Compile views secara manual ==="
/opt/cpanel/ea-php83/root/usr/bin/php artisan view:cache || echo "View cache gagal, lanjut..."

echo ""
echo "=== 4. Rebuild semua cache ==="
/opt/cpanel/ea-php83/root/usr/bin/php artisan config:clear
/opt/cpanel/ea-php83/root/usr/bin/php artisan route:clear
/opt/cpanel/ea-php83/root/usr/bin/php artisan cache:clear
/opt/cpanel/ea-php83/root/usr/bin/php artisan config:cache
/opt/cpanel/ea-php83/root/usr/bin/php artisan route:cache

echo ""
echo "=== 5. Test GET /deploy/info ==="
curl -s -w "\nHTTP:%{http_code}\n" https://educate.veyracreative.site/deploy/info

echo ""
echo "=== 6. Test POST /deploy/webhook ==="
curl -s -w "\nHTTP:%{http_code}\n" -X POST https://educate.veyracreative.site/deploy/webhook \
  -H "Content-Type: application/json" \
  -H "X-Webhook-Secret: c78678a069fe6f2f05e20b4ed2cc0978fcb88ddd3d143860ea382c1974fcb1a3" \
  -d '{"ref":"refs/heads/main","head_commit":{"id":"testabc123"}}'

echo ""
echo "=== 7. Cek trigger file ==="
ls -la storage/deploy-trigger.json 2>/dev/null && cat storage/deploy-trigger.json || echo "Belum ada trigger"

echo ""
echo "=== 8. Cek log ==="
tail -5 storage/logs/laravel.log 2>/dev/null || echo "Tidak ada log"
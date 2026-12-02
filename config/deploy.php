<?php

return [
    /**
     * Path absolute folder aplikasi di server.
     *sesuaikan dengan path cPanel kamu.
     */
    'path' => env('DEPLOY_PATH', '/home/u77oazzk/public_html/educate'),

    /**
     * Branch mana saja yang memicu deploy otomatis.
     * Pisahkan koma: 'main,master,production'
     */
    'allowed_branches' => explode(',', env('DEPLOY_ALLOWED_BRANCHES', 'main')),

    /**
     * Secret token untuk validasi webhook.
     * Generate dengan: php artisan deploy:secret
     * Kirim bersama header X-Webhook-Secret atau query ?secret=xxx
     */
    'secret' => env('DEPLOY_WEBHOOK_SECRET', ''),

    /**
     * Apakah otomatis jalankan backup sebelum pull?
     */
    'backup_before_deploy' => (bool) env('DEPLOY_BACKUP_BEFORE', true),

    /**
     * Apakah otomatis jalankan migration?
     */
    'migrate_after_deploy' => (bool) env('DEPLOY_MIGRATE_AFTER', true),

    /**
     * Log hasil deploy ke file ini.
     */
    'log_path' => storage_path('logs/deploy.log'),
];

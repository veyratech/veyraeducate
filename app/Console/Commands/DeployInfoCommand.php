<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class DeployInfoCommand extends Command
{
    protected $signature = 'deploy:info';

    protected $description = 'Tampilkan informasi endpoint webhook auto-deploy.';

    public function handle(): int
    {
        $baseUrl = Config::get('app.url', 'https://educate.veyracreative.site');
        $webhookUrl = rtrim($baseUrl, '/') . '/deploy/webhook';
        $secret = Config::get('deploy.secret', '');
        $branches = Config::get('deploy.allowed_branches', ['main']);
        $deployPath = Config::get('deploy.path', base_path());
        $doBackup = Config::get('deploy.backup_before_deploy', true);
        $doMigrate = Config::get('deploy.migrate_after_deploy', true);

        $this->title('🚀 Veyra Educate — Auto Deploy Info');
        $this->newLine();

        $this->section('Endpoint Webhook');
        $this->line("  URL  : <comment>{$webhookUrl}</comment>");
        $this->line("  Method: POST");
        $this->newLine();

        $this->section('Keamanan');
        $status = empty($secret) ? '<warning>BELUM DISET</warning>' : '<info>✅ SUDAH DISET</info>';
        $this->line("  Secret: {$status}");
        if (! empty($secret)) {
            $this->line("  Value : <comment>" . substr($secret, 0, 8) . '...' . substr($secret, -4) . "</comment>");
        }
        $this->newLine();

        $this->section('Konfigurasi');
        $this->table(
            ['Item', 'Nilai'],
            [
                ['Branch allowed', implode(', ', $branches)],
                ['Deploy path', $deployPath],
                ['Backup sebelum deploy', $doBackup ? 'Ya' : 'Tidak'],
                ['Migrate setelah pull', $doMigrate ? 'Ya' : 'Tidak'],
            ]
        );

        $this->newLine();
        $this->section('Setup di GitHub Repository');
        $this->line('  Pergi ke: Repository → Settings → Secrets and variables → Actions');
        $this->line('  Tambahkan 2 secrets:');
        $this->newLine();
        $this->table(
            ['Nama Secret', 'Isi'],
            [
                ['DEPLOY_WEBHOOK_URL', $webhookUrl],
                ['DEPLOY_WEBHOOK_SECRET', empty($secret) ? '(Generate dulu)' : '••••••••'],
            ]
        );

        $this->newLine();
        $this->section('Perintah Useful');
        $this->line('  Generate secret baru : <comment>php artisan deploy:secret</comment>');
        $this->line('  Lihat info           : <comment>php artisan deploy:info</comment>');
        $this->line('  Trigger manual       : <comment>php artisan deploy:trigger</comment>');

        return self::SUCCESS;
    }
}

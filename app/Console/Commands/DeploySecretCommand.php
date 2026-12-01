<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class DeploySecretCommand extends Command
{
    protected $signature = 'deploy:secret {--show : Tampilkan secret yang sudah ada (jika sudah di-generate)}';

    protected $description = 'Generate atau tampilkan webhook secret untuk auto-deploy.';

    public function handle(): int
    {
        $secret = config('deploy.secret');

        if ($this->option('show') && ! empty($secret)) {
            $this->info('Webhook Secret saat ini:');
            $this->comment($secret);
            $this->newLine();
            $this->warn('Simpan secret ini di GitHub Secrets dengan nama: DEPLOY_WEBHOOK_SECRET');

            return self::SUCCESS;
        }

        $newSecret = bin2hex(random_bytes(32));

        $this->info('🔑 Webhook Secret baru berhasil di-generate!');
        $this->newLine();
        $this->table(
            ['Item', 'Nilai'],
            [
                ['Secret', $newSecret],
                ['Length', strlen($newSecret) . ' karakter'],
            ]
        );

        $this->newLine();
        $this->warn('LANGKAH SELANJUTNYA:');
        $this->line('  1. Tambahkan ke .env.production:');
        $this->comment("DEPLOY_WEBHOOK_SECRET={$newSecret}");
        $this->line('  2. Simpan juga di GitHub Repository Secrets:');
        $this->comment('     Name: DEPLOY_WEBHOOK_SECRET  |  Value: ' . $newSecret);
        $this->line('  3. Ambil URL webhook dari halaman admin setelah deployed.');

        // Simpan secret secara permanen ke config cache jika masih kosong
        if (empty($secret)) {
            Config::put('deploy.secret', $newSecret);
            $this->info('✅ Secret disimpan ke config cache.');
        }

        return self::SUCCESS;
    }
}

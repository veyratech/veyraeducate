<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class DeployRunCommand extends Command
{
    protected $signature = 'deploy:run';

    protected $description = 'Eksekusi deploy jika ada trigger dari webhook.';

    public function handle(): int
    {
        // Cek trigger dari /tmp dulu (lebih reliable), lalu fallback ke storage
        $triggerPath = '/tmp/veyra-deploy-trigger.json';
        if (!is_file($triggerPath)) {
            $triggerPath = storage_path('deploy-trigger.json');
        }

        if (!is_file($triggerPath)) {
            $this->info('Tidak ada trigger deploy. Skip.');
            return self::SUCCESS;
        }

        $content = @file_get_contents($triggerPath);
        if (!$content) {
            $this->warn('File trigger kosong atau tidak bisa dibaca.');
            return self::FAILURE;
        }

        $triggerData = json_decode($content, true);
        if (!$triggerData) {
            $this->error('File trigger corrupt.');
            return self::FAILURE;
        }

        $branch = $triggerData['branch'] ?? 'unknown';
        $sha = $triggerData['sha'] ?? 'unknown';

        $this->info("🚀 Memulai deploy branch={$branch} sha={$sha}");

        $deployPath = Config::get('deploy.path', base_path());
        $output = [];
        $startTime = microtime(true);

        // Step 1: Backup
        $this->line('  [1/4] Backup database...');
        $backupOk = $this->runCmd($deployPath, 'php artisan backup:run --only-db', $output);
        $this->line('        ' . ($backupOk ? '✅ OK' : '⚠️ SKIP'));

        // Step 2: Git pull
        $this->line('  [2/4] Pull kode terbaru...');
        $pullCmd = sprintf('cd %s && git fetch origin && git pull origin %s 2>&1', escapeshellarg($deployPath), escapeshellarg($branch));
        $pullOutput = $this->exec($pullCmd);
        $isUpToDate = stripos($pullOutput, 'already up to date') !== false
            || stripos($pullOutput, 'nothing to commit') !== false;

        if ($isUpToDate) {
            $this->line('        ✅ Sudah versi terbaru');
        } elseif (empty(trim($pullOutput))) {
            $this->line('        ⚠️ Tidak ada perubahan baru');
        } else {
            $this->line('        ✅ Pull berhasil');
            foreach (array_filter(explode("\n", trim($pullOutput))) as $line) {
                $this->line('          ' . $line);
            }
        }

        // Step 3: Clear & rebuild cache
        $this->line('  [3/4] Clear cache & autoload...');
        $this->runCmd($deployPath, 'php composer dump-autoload --optimize --no-dev', $output);
        $this->runCmd($deployPath, 'php artisan config:clear', $output);
        $this->runCmd($deployPath, 'php artisan route:clear', $output);
        $this->runCmd($deployPath, 'php artisan view:clear', $output);
        $this->runCmd($deployPath, 'php artisan cache:clear', $output);
        $this->line('        ✅ Cache dibersihkan');

        // Step 4: Migrate + re-cache
        $this->line('  [4/4] Migration & re-cache...');
        $migrateOk = $this->runCmd($deployPath, 'php artisan migrate --force', $output);
        $this->runCmd($deployPath, 'php artisan config:cache', $output);
        $this->runCmd($deployPath, 'php artisan route:cache', $output);
        $this->runCmd($deployPath, 'php artisan view:cache', $output);
        $this->line('        ✅ Migration & cache selesai');

        $duration = round(microtime(true) - $startTime, 2);
        $this->newLine();
        $this->info("✅ Deploy selesai dalam {$duration} detik.");

        // Hapus file trigger
        @unlink($triggerPath);

        // Simpan log
        $logLines = array_map(fn ($l) => "  {$l}", array_filter($output));
        Log::channel('deploy')->info(
            "Deploy selesai branch={$branch} sha={$sha} duration={$duration}s\n" . implode("\n", $logLines)
        );

        return self::SUCCESS;
    }

    private function runCmd(string $path, string $cmd, array &$output = []): bool
    {
        $full = sprintf('cd %s && %s 2>&1', escapeshellarg($path), $cmd);
        $result = trim(exec($full, $out, $code));
        $output = $out;

        return $code === 0;
    }

    private function exec(string $command): string
    {
        return trim(exec($command, $out, $code));
    }
}

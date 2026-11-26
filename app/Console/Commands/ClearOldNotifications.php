<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ClearOldNotifications extends Command
{
    protected $signature = 'veyra:notifications:clean';

    protected $description = 'Hapus notifikasi lama (>30 hari) untuk menjaga performa database';

    public function handle(): int
    {
        $cutoff = now()->subDays(30);

        $deleted = DB::table('notifications')
            ->where('created_at', '<', $cutoff)
            ->delete();

        $this->info("Selesai. {$deleted} notifikasi lama dihapus (lebih dari 30 hari).");

        return Command::SUCCESS;
    }
}

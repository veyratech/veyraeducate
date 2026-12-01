<?php

use App\Console\Commands\BackupCommand;
use App\Console\Commands\ClearOldNotifications;
use App\Console\Commands\DeployRunCommand;
use App\Console\Commands\SendSubscriptionExpiryNotifications;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(BackupCommand::class)->daily()->at('03:00');
Schedule::command(ClearOldNotifications::class)->daily()->at('04:00');
Schedule::command(SendSubscriptionExpiryNotifications::class)->daily();

// Auto-deploy: cek trigger file setiap menit (max 1x per menit agar tidak spam)
Schedule::command(DeployRunCommand::class)->everyMinute()->withoutOverlapping();

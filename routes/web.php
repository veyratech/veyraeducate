<?php

use App\Http\Controllers\Api\AppApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\AppGuideController;
use App\Http\Controllers\AppsController;
use App\Http\Controllers\AppShowController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\MarketingPagesController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolBroadcastController;
use App\Http\Controllers\SchoolCardController;
use App\Http\Controllers\SchoolReferralController;
use App\Http\Controllers\SchoolSettingController;
use App\Http\Controllers\SsoController;
use App\Http\Controllers\SubdomainHealthController;
use App\Http\Controllers\WebhookController;
use App\Models\HomepageSection;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Custom storage file serving — served directly via readfile() to avoid finfo dependency
Route::get('storage/{path}', function (string $path) {
    try {
        $cleanPath = str_replace(['..', "\0"], '', $path);

        if ($cleanPath === '') {
            abort(404, 'Empty storage path');
        }

        $fullPath = storage_path('app/public/' . $cleanPath);

        if (!file_exists($fullPath)) {
            return response()->json(['error' => 'File not found', 'path' => $cleanPath], 404);
        }

        header('Cache-Control: public, max-age=31536000, immutable');
        readfile($fullPath);
        exit;
    } catch (\Throwable $e) {
        report($e);
        return response()->json(['error' => 'Internal storage error', 'message' => class_basename($e)], 500);
    }
})->where('path', '.*')->name('storage.fallback');

// Media file serving — stream uploaded assets from public/storage through the
// Laravel front controller. On shared cPanel the Apache static /storage/...
// path returns 403, so we serve via a /media/... route instead (which Apache
// does not intercept and therefore forwards to index.php).
Route::get('/media/{path}', function (string $path) {
    $cleanPath = str_replace(['..', "\0"], '', $path);

    if ($cleanPath === '') {
        abort(404, 'Empty media path');
    }

    $root = realpath(public_path('storage'));
    if ($root === false) {
        abort(404, 'Media directory not found');
    }

    $fullPath = realpath($root . '/' . $cleanPath);
    if ($fullPath === false || ! str_starts_with($fullPath, $root . \DIRECTORY_SEPARATOR) || ! is_file($fullPath)) {
        abort(404, 'File not found');
    }

    $mime = match (strtolower(pathinfo($fullPath, \PATHINFO_EXTENSION))) {
        'jpg', 'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'pdf' => 'application/pdf',
        default => 'application/octet-stream',
    };

    return response()->file($fullPath, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=31536000, immutable',
    ]);
})->where('path', '.+')->name('media.show');

// Allow GET requests to boost browser-logs endpoint (POST-only by default, but some tools probe with GET)
Route::get('/_boost/browser-logs', function () {
    return response()->json(['status' => 'ok', 'method' => 'GET']);
});

Route::middleware(['https.redirect', 'throttle:global'])->group(function () {
    Route::get('/', function () {
        $sections = HomepageSection::getActiveOrdered();

        return view('welcome', compact('sections'));
    })->name('home');

    Route::get('/health', function () {
        $checks = [];

        try {
            DB::connection()->getPdo();
            $checks['database'] = ['status' => 'ok', 'message' => 'Connected'];
        } catch (Throwable $e) {
            $checks['database'] = ['status' => 'fail', 'message' => $e->getMessage()];
        }

        try {
            Cache::get('_health_check');
            $checks['cache'] = ['status' => 'ok', 'message' => config('cache.default', 'file')];
        } catch (Throwable $e) {
            $checks['cache'] = ['status' => 'fail', 'message' => $e->getMessage()];
        }

        $storagePublic = storage_path('app/public');
        $storageLink = public_path('storage');
        $checks['storage'] = [
            'status' => is_dir($storageLink) || is_link($storageLink) ? 'ok' : 'warn',
            'message' => is_link($storageLink) ? 'symlink' : (is_dir($storageLink) ? 'directory' : 'missing symlink'),
        ];

        try {
            $queueConnection = config('queue.default', 'sync');
            $queueConfigured = $queueConnection !== 'sync' || config('queue.connections.sync');
            $checks['queue'] = [
                'status' => 'ok',
                'message' => "driver={$queueConnection}",
            ];
        } catch (Throwable $e) {
            $checks['queue'] = ['status' => 'fail', 'message' => $e->getMessage()];
        }

        $allOk = collect($checks)->every(fn ($c) => $c['status'] === 'ok');

        return response()->json([
            'status' => $allOk ? 'healthy' : 'degraded',
            'timestamp' => now()->toIso8601String(),
            'checks' => $checks,
        ], $allOk ? 200 : 503);
    })->name('health.check');

    Route::get('/demo', [DemoController::class, 'show'])->name('demo');
    Route::post('/demo/login', [DemoController::class, 'login'])->middleware('throttle:auth')->name('demo.login');

    foreach ([
        'fitur' => 'pages.fitur',
        'harga' => 'pages.harga',
        'tentang' => 'pages.tentang',
        'kontak' => 'pages.kontak',
        'faq' => 'pages.faq',
        'kabar' => 'pages.kabar',
        'kebijakan-privasi' => 'pages.kebijakan-privasi',
        'syarat-ketentuan' => 'pages.syarat-ketentuan',
    ] as $slug => $view) {
        Route::view($slug, $view)->name($slug);
    }

    Route::get('/brosur', fn () => app(\App\Http\Controllers\MarketingPagesController::class)->show('brosur'))->name('brosur');
    Route::get('/proposal', fn () => app(\App\Http\Controllers\MarketingPagesController::class)->show('proposal'))->name('proposal');

    // Deploy webhook — publicly accessible, no auth required
    Route::post('/deploy/webhook', function (\Illuminate\Http\Request $request) {
        $secret = config('deploy.secret', '');
        if (!empty($secret)) {
            $received = $request->header('X-Webhook-Secret') ?? $request->input('secret', '');
            if ($received !== $secret) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }
        }
        
        $payload = $request->all();
        $branch = $payload['ref'] ?? 'refs/heads/main';
        $branchName = last(explode('/', $branch));
        $sha = $payload['head_commit']['id'] ?? $payload['after'] ?? 'unknown';
        
        $triggerPath = base_path('storage/deploy-trigger.json');
        @mkdir(dirname($triggerPath), 0777, true);
        file_put_contents($triggerPath, json_encode([
            'triggered_at' => date('c'),
            'branch' => $branchName,
            'sha' => $sha,
        ], JSON_PRETTY_PRINT), LOCK_EX);
        
        return response()->json(['status' => 'queued', 'branch' => $branchName, 'sha' => substr((string)$sha, 0, 8)]);
    })->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class])->name('deploy.webhook');
    
    Route::get('/deploy/info', function () {
        return response()->json([
            'webhook_url' => '/deploy/webhook',
            'secret_configured' => !empty(config('deploy.secret', '')),
        ]);
    })->name('deploy.info');

    Route::middleware('auth')->group(function () {
        Route::get('/checkout/{planCode}', [CheckoutController::class, 'show'])
            ->where('planCode', '[a-z0-9\-]+')
            ->name('checkout.show');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->middleware('throttle:checkout')
            ->name('checkout.store');

        Route::get('/tagihan', [PaymentController::class, 'history'])
            ->middleware('verified')
            ->name('pembayaran.history');

        Route::get('/pembayaran/{orderId}', [PaymentController::class, 'show'])
            ->where('orderId', '[A-Za-z0-9\-]+')
            ->name('pembayaran.show');

        Route::get('/pembayaran/{orderId}/invoice', [PaymentController::class, 'invoice'])
            ->where('orderId', '[A-Za-z0-9\-]+')
            ->name('pembayaran.invoice');

        Route::get('/pembayaran/{orderId}/bast', [PaymentController::class, 'bast'])
            ->where('orderId', '[A-Za-z0-9\-]+')
            ->name('pembayaran.bast');

        Route::post('/pembayaran/{orderId}/bukti', [PaymentController::class, 'uploadProof'])
            ->where('orderId', '[A-Za-z0-9\-]+')
            ->name('pembayaran.upload-proof');

        Route::get('/dashboard', DashboardController::class)
            ->middleware('verified')
            ->name('dashboard');

        Route::get('/apps', AppsController::class)
            ->middleware('verified')
            ->name('apps.index');

        Route::get('/apps/{slug}', AppShowController::class)
            ->middleware('verified')
            ->where('slug', '[a-z0-9\-_]+')
            ->name('apps.show');

        Route::post('/apps/marketplace/{marketplaceApp}/pasang', [AppsController::class, 'installMarketplace'])
            ->middleware('verified')
            ->name('apps.marketplace.install');

        Route::get('/panduan', [AppGuideController::class, 'index'])
            ->middleware('verified')
            ->name('guides.index');
        Route::post('/panduan', [AppGuideController::class, 'store'])
            ->middleware('verified')
            ->name('guides.store');
        Route::get('/panduan/{guide}/preview', [AppGuideController::class, 'preview'])
            ->middleware('verified')
            ->name('guides.preview');
        Route::get('/panduan/{guide}/download', [AppGuideController::class, 'download'])
            ->middleware('verified')
            ->name('guides.download');
        Route::delete('/panduan/{guide}', [AppGuideController::class, 'destroy'])
            ->middleware('verified')
            ->name('guides.destroy');

        Route::get('/pengaturan', [SchoolSettingController::class, 'index'])
            ->middleware('verified')
            ->name('school.settings');
        Route::patch('/pengaturan/school', [SchoolSettingController::class, 'updateSchool'])
            ->middleware('verified')
            ->name('school.settings.school');
        Route::post('/pengaturan/logo', [SchoolSettingController::class, 'updateLogo'])
            ->middleware('verified')
            ->name('school.settings.logo');
        Route::patch('/pengaturan/profile', [SchoolSettingController::class, 'updateProfile'])
            ->middleware('verified')
            ->name('school.settings.profile');
        Route::patch('/pengaturan/password', [SchoolSettingController::class, 'updatePassword'])
            ->middleware('verified')
            ->name('school.settings.password');
        Route::post('/pengaturan/tim', [SchoolSettingController::class, 'storeMember'])
            ->middleware('verified')
            ->name('school.settings.team.store');
        Route::delete('/pengaturan/tim/{member}', [SchoolSettingController::class, 'deleteMember'])
            ->middleware('verified')
            ->name('school.settings.team.destroy');
        Route::get('/pengaturan/template-dapodik/{type}', [SchoolSettingController::class, 'downloadTemplate'])
            ->middleware('verified')
            ->where('type', 'siswa|guru|soal|tatatertib')
            ->name('school.settings.template-dapodik');

        Route::prefix('dapodik')->name('dapodik.')->middleware('verified')->group(function () {
            Route::get('/', [\App\Http\Controllers\DapodikController::class, 'index'])->name('index');
            Route::post('/import-siswa', [\App\Http\Controllers\DapodikController::class, 'importSiswa'])->name('import-siswa');
            Route::post('/import-guru', [\App\Http\Controllers\DapodikController::class, 'importGuru'])->name('import-guru');
            Route::get('/export-siswa', [\App\Http\Controllers\DapodikController::class, 'exportSiswa'])->name('export-siswa');
            Route::get('/export-guru', [\App\Http\Controllers\DapodikController::class, 'exportGuru'])->name('export-guru');
        });

        Route::get('/cetak-kartu', [SchoolCardController::class, 'index'])
            ->middleware('verified')
            ->name('school.cards.index');
        Route::match(['get', 'post'], '/cetak-kartu/cetak', [SchoolCardController::class, 'print'])
            ->middleware('verified')
            ->name('school.cards.print');

        Route::get('/referral', [SchoolReferralController::class, 'index'])
            ->middleware('verified')
            ->name('school.referral.index');
        Route::post('/referral/klaim', [SchoolReferralController::class, 'claim'])
            ->middleware('verified')
            ->name('school.referral.claim');

        Route::get('/broadcast', [SchoolBroadcastController::class, 'index'])
            ->middleware('verified')
            ->name('school.broadcast.index');
        Route::post('/broadcast/kirim', [SchoolBroadcastController::class, 'send'])
            ->middleware('verified')
            ->name('school.broadcast.send');
        Route::delete('/broadcast/riwayat', [SchoolBroadcastController::class, 'clearHistory'])
            ->middleware('verified')
            ->name('school.broadcast.clear');

        Route::post('/pengaturan/tema', [SchoolSettingController::class, 'updateTheme'])
            ->middleware('verified')
            ->name('school.theme.update');

        Route::post('/pengaturan/agenda', [SchoolSettingController::class, 'storeAgenda'])
            ->middleware('verified')
            ->name('school.agenda.store');

        Route::delete('/pengaturan/agenda/{id}', [SchoolSettingController::class, 'destroyAgenda'])
            ->middleware('verified')
            ->where('id', '[A-Za-z0-9\-_]+')
            ->name('school.agenda.destroy');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/school', [ProfileController::class, 'updateSchoolIdentity'])->name('profile.school.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::prefix('api/notifications')->name('api.notifications.')->group(function () {
            Route::get('/', [NotificationApiController::class, 'index'])->middleware('verified')->name('index');
            Route::get('/unread-badge', [NotificationApiController::class, 'unreadBadge'])->middleware('verified')->name('unread-badge');
            Route::post('/{id}/read', [NotificationApiController::class, 'markRead'])->middleware('verified')->name('mark-read');
            Route::post('/read-all', [NotificationApiController::class, 'markAllRead'])->middleware('verified')->name('mark-all-read');
            Route::delete('/{id}', [NotificationApiController::class, 'deleteNotification'])->middleware('verified')->name('delete');
        });

        Route::prefix('guru')->name('guru.')->middleware('role:teacher')->group(function () {
            Route::get('/', \App\Http\Controllers\GuruDashboardController::class)->name('dashboard');
            Route::get('/nilai', [\App\Http\Controllers\NilaiController::class, 'guruIndex'])->name('nilai.index');
            Route::post('/nilai', [\App\Http\Controllers\NilaiController::class, 'store'])->name('nilai.store');
            Route::get('/absensi', [\App\Http\Controllers\AbsensiController::class, 'guruIndex'])->name('absensi.index');
            Route::post('/absensi', [\App\Http\Controllers\AbsensiController::class, 'store'])->name('absensi.store');
            Route::get('/siswa', [\App\Http\Controllers\GuruSiswaController::class, '__invoke'])->name('siswa');
            Route::get('/mapel', [\App\Http\Controllers\GuruMapelController::class, 'index'])->name('mapel.index');
            Route::get('/mapel/buat', [\App\Http\Controllers\GuruMapelController::class, 'create'])->name('mapel.create');
            Route::post('/mapel', [\App\Http\Controllers\GuruMapelController::class, 'store'])->name('mapel.store');
            Route::get('/mapel/{mapel}/edit', [\App\Http\Controllers\GuruMapelController::class, 'edit'])->name('mapel.edit');
            Route::put('/mapel/{mapel}', [\App\Http\Controllers\GuruMapelController::class, 'update'])->name('mapel.update');
            Route::delete('/mapel/{mapel}', [\App\Http\Controllers\GuruMapelController::class, 'destroy'])->name('mapel.destroy');
            Route::get('/raport', [\App\Http\Controllers\GuruRaportController::class, 'index'])->name('raport.index');
            Route::get('/raport/buat', [\App\Http\Controllers\GuruRaportController::class, 'create'])->name('raport.create');
            Route::post('/raport', [\App\Http\Controllers\GuruRaportController::class, 'store'])->name('raport.store');
            Route::get('/raport/{semester}/{siswaId}', [\App\Http\Controllers\GuruRaportController::class, 'preview'])->name('raport.preview');
            Route::get('/raport/{semester}/{siswaId}/pdf', [\App\Http\Controllers\GuruRaportController::class, 'exportPdf'])->name('raport.pdf');
        });

        Route::prefix('siswa')->name('siswa.')->middleware('role:siswa')->group(function () {
            Route::get('/', \App\Http\Controllers\SiswaDashboardController::class)->name('dashboard');
            Route::get('/nilai', [\App\Http\Controllers\NilaiController::class, 'siswaIndex'])->name('nilai.index');
            Route::get('/absensi', [\App\Http\Controllers\AbsensiController::class, 'siswaIndex'])->name('absensi.index');
            Route::get('/rapor/{semester}', [\App\Http\Controllers\SiswaRaporController::class, 'show'])->name('rapor.show');
        });

        Route::prefix('developer')->name('developer.')->middleware('role:developer')->group(function () {
            Route::get('/apps', [\App\Http\Controllers\Developer\DeveloperAppController::class, 'index'])->name('apps.index');
            Route::get('/apps/buat', [\App\Http\Controllers\Developer\DeveloperAppController::class, 'create'])->name('apps.create');
            Route::post('/apps', [\App\Http\Controllers\Developer\DeveloperAppController::class, 'store'])->name('apps.store');
            Route::get('/apps/{marketplaceApp}', [\App\Http\Controllers\Developer\DeveloperAppController::class, 'show'])->name('apps.show');
            Route::get('/apps/{marketplaceApp}/edit', [\App\Http\Controllers\Developer\DeveloperAppController::class, 'edit'])->name('apps.edit');
            Route::put('/apps/{marketplaceApp}', [\App\Http\Controllers\Developer\DeveloperAppController::class, 'update'])->name('apps.update');
            Route::delete('/apps/{marketplaceApp}', [\App\Http\Controllers\Developer\DeveloperAppController::class, 'destroy'])->name('apps.destroy');
        });
    });

    Route::post('/webhooks/midtrans', WebhookController::class)
        ->withoutMiddleware([PreventRequestForgery::class])
        ->middleware('throttle:webhook')
        ->name('webhooks.midtrans');

    // Single Sign-On (SSO) Routes
    Route::get('/sso/redirect', [SsoController::class, 'redirect'])->name('sso.redirect');
    Route::get('/sso/logout', [SsoController::class, 'logout'])->name('sso.logout');
    Route::middleware('auth')->get('/sso/launch/{slug?}', [SsoController::class, 'launch'])->name('sso.launch');
    Route::middleware('auth')->get('/api/subdomain-status', [SubdomainHealthController::class, 'check'])->name('subdomain.status');

    require __DIR__.'/seo.php';
    require __DIR__.'/auth.php';
    require __DIR__.'/school-app.php';
    require __DIR__.'/admin.php';
    // PWA Manifest
    Route::get('/manifest.json', function () {
        $path = base_path('public/manifest.json');
        if (file_exists($path)) {
            return response()->file($path, ['Content-Type' => 'application/manifest+json']);
        }
        abort(404);
    });
});

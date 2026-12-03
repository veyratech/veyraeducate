<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\ApiTokenController;
use App\Http\Controllers\Admin\AppGuideController as AdminAppGuideController;
use App\Http\Controllers\Admin\AppRequestController as AdminAppRequestController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeploymentController;
use App\Http\Controllers\Admin\HealthController;
use App\Http\Controllers\Admin\HomepageSectionController;
use App\Http\Controllers\Admin\LinkAccessController;
use App\Http\Controllers\Admin\MarketingPagesController;
use App\Http\Controllers\Admin\PaymentOrderController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ReferralClaimController;
use App\Http\Controllers\Admin\ScheduleMonitorController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SystemController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\MarketplaceController;
use App\Http\Controllers\Admin\WebAppController;
use Illuminate\Support\Facades\Route;

// Public routes (no auth required)
Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store']);

Route::middleware(['auth', 'admin', 'throttle:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/analitik', AnalyticsController::class)->name('analytics');

    Route::get('/sekolah', [SchoolController::class, 'index'])->name('schools.index');
    Route::post('/sekolah', [SchoolController::class, 'store'])->name('schools.store');
    Route::get('/sekolah/{school}', [SchoolController::class, 'show'])->name('schools.show');
    Route::get('/sekolah/{school}/edit', [SchoolController::class, 'edit'])->name('schools.edit');
    Route::put('/sekolah/{school}', [SchoolController::class, 'update'])->name('schools.update');
    Route::post('/sekolah/{school}/langganan', [SchoolController::class, 'grantSubscription'])->name('schools.grant-subscription');
    Route::get('/sekolah/import', [SchoolController::class, 'import'])->name('schools.import');
    Route::post('/sekolah/process-import', [SchoolController::class, 'processImport'])->name('schools.process-import');
    Route::delete('/sekolah/{school}', [SchoolController::class, 'destroy'])->name('schools.destroy');
    Route::get('/sekolah/lookup-sekolah/{code}', [SchoolController::class, 'lookupSekolah'])
        ->where('code', '\d{8,13}')
        ->name('schools.lookup-sekolah');
    Route::get('/sekolah/lookup-npsn/{npsn}', [SchoolController::class, 'lookupNpsn'])
        ->where('npsn', '\d{8}')
        ->name('schools.lookup-npsn');
    Route::get('/sekolah/lookup-nsm/{nsm}', [SchoolController::class, 'lookupNsm'])
        ->where('nsm', '\d{10,13}')
        ->name('schools.lookup-nsm');

    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/baru', [UserController::class, 'create'])->name('users.create');
    Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
    Route::get('/pengguna/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/pengguna/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/paket', [PlanController::class, 'index'])->name('plans.index');
    Route::get('/paket/baru', [PlanController::class, 'create'])->name('plans.create');
    Route::post('/paket', [PlanController::class, 'store'])->name('plans.store');
    Route::get('/paket/{plan}/edit', [PlanController::class, 'edit'])->name('plans.edit');
    Route::put('/paket/{plan}', [PlanController::class, 'update'])->name('plans.update');
    Route::delete('/paket/{plan}', [PlanController::class, 'destroy'])->name('plans.destroy');

    Route::get('/pembayaran', [PaymentOrderController::class, 'index'])->name('payments.index');
    Route::get('/pembayaran/{order}', [PaymentOrderController::class, 'show'])->name('payments.show');
    Route::post('/pembayaran/{order}/approve', [PaymentOrderController::class, 'approve'])->name('payments.approve');
    Route::post('/pembayaran/{order}/reject', [PaymentOrderController::class, 'reject'])->name('payments.reject');
    Route::post('/pembayaran/{order}/lunas', [PaymentOrderController::class, 'markPaid'])->name('payments.mark-paid');
    Route::get('/pembayaran/export', [PaymentOrderController::class, 'export'])->name('payments.export');

    Route::get('/aplikasi', [WebAppController::class, 'index'])->name('web-apps.index');
    Route::post('/aplikasi', [WebAppController::class, 'store'])->name('web-apps.store');
    Route::post('/aplikasi/upload', [WebAppController::class, 'upload'])->name('web-apps.upload');
    Route::get('/aplikasi/{slug}', [WebAppController::class, 'show'])->name('web-apps.show');
    Route::put('/aplikasi/{slug}', [WebAppController::class, 'update'])->name('web-apps.update');
    Route::delete('/aplikasi/{slug}', [WebAppController::class, 'uninstall'])->name('web-apps.uninstall');
    Route::patch('/aplikasi/{slug}/toggle', [WebAppController::class, 'toggle'])->name('web-apps.toggle');
    Route::get('/aplikasi/{slug}/edit', [WebAppController::class, 'edit'])->name('web-apps.edit');

    Route::get('/beranda', [HomepageSectionController::class, 'index'])->name('homepage-sections.index');
    Route::get('/beranda/baru', [HomepageSectionController::class, 'create'])->name('homepage-sections.create');
    Route::post('/beranda', [HomepageSectionController::class, 'store'])->name('homepage-sections.store');
    Route::get('/beranda/{section}/edit', [HomepageSectionController::class, 'edit'])->name('homepage-sections.edit');
    Route::put('/beranda/{section}', [HomepageSectionController::class, 'update'])->name('homepage-sections.update');
    Route::delete('/beranda/{section}', [HomepageSectionController::class, 'destroy'])->name('homepage-sections.destroy');
    Route::patch('/beranda/{section}/toggle', [HomepageSectionController::class, 'toggle'])->name('homepage-sections.toggle');
    Route::post('/beranda/{section}/move', [HomepageSectionController::class, 'move'])->name('homepage-sections.move');
    Route::post('/beranda/reset-default', [HomepageSectionController::class, 'resetToDefault'])->name('homepage-sections.reset-default');

    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    Route::post('/pengaturan/test-whatsapp', [SettingController::class, 'testWhatsApp'])->name('settings.test-whatsapp');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    Route::get('/database', [BackupController::class, 'index'])->name('backup.index');
    Route::get('/database/download/{filename?}', [BackupController::class, 'download'])->name('backup.download');
    Route::post('/database/optimize', [BackupController::class, 'optimize'])->name('backup.optimize');

    Route::get('/deployment', [DeploymentController::class, 'index'])->name('deployments.index');
    Route::get('/deployment/{slug}', [DeploymentController::class, 'show'])->name('deployments.show');

    Route::get('/api-tokens', [ApiTokenController::class, 'index'])->name('api-tokens.index');
    Route::get('/api-tokens/baru', [ApiTokenController::class, 'create'])->name('api-tokens.create');
    Route::post('/api-tokens', [ApiTokenController::class, 'store'])->name('api-tokens.store');
    Route::get('/api-tokens/dokumentasi', [ApiTokenController::class, 'docs'])->name('api-tokens.docs');
    Route::delete('/api-tokens/{token}', [ApiTokenController::class, 'destroy'])->name('api-tokens.destroy');

    Route::get('/link-access', [LinkAccessController::class, 'index'])->name('link-access.index');
    Route::post('/link-access', [LinkAccessController::class, 'store'])->name('link-access.store');
    Route::patch('/link-access/{slug}', [LinkAccessController::class, 'update'])->name('link-access.update');

    Route::get('/marketplace/apps', [MarketplaceController::class, 'index'])->name('marketplace.apps');

    Route::get('/jadwal-monitor', [ScheduleMonitorController::class, 'index'])->name('schedule-monitor.index');
    Route::post('/jadwal-monitor/run-now', [ScheduleMonitorController::class, 'runNow'])->name('schedule-run-now');

    Route::get('/referral-claims', [ReferralClaimController::class, 'index'])->name('referral-claims.index');

    Route::get('/system-health', [HealthController::class, 'index'])->name('system.health');
    Route::get('/system-health/api', [HealthController::class, 'api'])->name('system.health.api');
    Route::get('/sistem/diagnosa', [SystemController::class, 'index'])->name('system.diagnose');
    Route::post('/sistem/diagnosa/run', [SystemController::class, 'diagnose'])->name('system.diagnose.run');
    Route::post('/sistem/backup/run', [SystemController::class, 'runBackup'])->name('system.backup.run');

    Route::get('/permintaan-aplikasi', [AdminAppRequestController::class, 'index'])->name('app-requests.index');
    Route::put('/permintaan-aplikasi/{appRequest}/status', [AdminAppRequestController::class, 'updateStatus'])->name('app-requests.update-status');

    Route::get('/halaman-marketing', [MarketingPagesController::class, 'index'])->name('marketing-pages.index');
    Route::get('/halaman-marketing/baru', [MarketingPagesController::class, 'create'])->name('marketing-pages.create');
    Route::post('/halaman-marketing', [MarketingPagesController::class, 'store'])->name('marketing-pages.store');
    Route::get('/halaman-marketing/{marketingPage}/edit', [MarketingPagesController::class, 'edit'])->name('marketing-pages.edit');
    Route::put('/halaman-marketing/{marketingPage}', [MarketingPagesController::class, 'update'])->name('marketing-pages.update');
    Route::delete('/halaman-marketing/{marketingPage}', [MarketingPagesController::class, 'destroy'])->name('marketing-pages.destroy');

    Route::get('/panduan', [AdminAppGuideController::class, 'index'])->name('guides.index');
    Route::post('/panduan', [AdminAppGuideController::class, 'store'])->name('guides.store');
    Route::put('/panduan/{guide}', [AdminAppGuideController::class, 'update'])->name('guides.update');
    Route::delete('/panduan/{guide}', [AdminAppGuideController::class, 'destroy'])->name('guides.destroy');
    Route::get('/panduan/health', [AdminAppGuideController::class, 'healthCheck'])->name('guides.health');

    Route::get('/referral', [ReferralClaimController::class, 'index'])->name('referrals.index');
    Route::patch('/referral/{school}/{claimId}', [ReferralClaimController::class, 'updateStatus'])
        ->where('claimId', '[A-Za-z0-9\-]+')
        ->name('referrals.update-status');

    Route::get('/announcement', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcement/baru', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcement', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::post('/announcement/broadcast', [AnnouncementController::class, 'broadcast'])->name('announcements.broadcast');
    Route::get('/announcement/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcement/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::post('/announcement/{announcement}/toggle', [AnnouncementController::class, 'toggle'])->name('announcements.toggle');
    Route::delete('/announcement/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
});

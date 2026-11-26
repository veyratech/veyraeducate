<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceApp;
use App\Models\User;
use App\Models\WebApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    public function __construct()
    {
        $this->middleware('super.admin');
    }

    public function index(): View
    {
        $status = request()->query('status', 'pending');

        $apps = MarketplaceApp::query()
            ->with(['developer', 'approver'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.marketplace.index', compact('apps', 'status'));
    }

    public function show(MarketplaceApp $marketplaceApp): View
    {
        $marketplaceApp->load(['developer', 'approver']);

        return view('admin.marketplace.show', compact('marketplaceApp'));
    }

    public function approve(MarketplaceApp $marketplaceApp): RedirectResponse
    {
        if ($marketplaceApp->status !== 'pending') {
            return back()->with('error', 'Hanya aplikasi pending yang dapat disetujui.');
        }

        $marketplaceApp->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()
            ->route('admin.marketplace.show', $marketplaceApp)
            ->with('status', 'Aplikasi "'.$marketplaceApp->name.'" telah disetujui. Siap diterbitkan ke katalog sekolah.');
    }

    public function reject(Request $request, MarketplaceApp $marketplaceApp): RedirectResponse
    {
        if ($marketplaceApp->status !== 'pending') {
            return back()->with('error', 'Hanya aplikasi pending yang dapat ditolak.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        $marketplaceApp->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()
            ->route('admin.marketplace.index')
            ->with('status', 'Aplikasi "'.$marketplaceApp->name.'" ditolak.');
    }

    public function publish(MarketplaceApp $marketplaceApp): RedirectResponse
    {
        if ($marketplaceApp->status !== 'approved') {
            return back()->with('error', 'Hanya aplikasi approved yang dapat diterbitkan.');
        }

        $existing = WebApp::where('slug', $marketplaceApp->slug)->first();
        if ($existing) {
            return back()->with('error', 'Slug "'.$marketplaceApp->slug.'" sudah digunakan oleh aplikasi lain.');
        }

        $webApp = WebApp::query()->create($marketplaceApp->toWebAppArray());

        return redirect()
            ->route('admin.web-apps.show', $webApp->slug)
            ->with('status', 'Aplikasi "'.$marketplaceApp->name.'" berhasil diterbitkan ke katalog aplikasi sekolah.');
    }

    public function stats(): View
    {
        $total = MarketplaceApp::count();
        $pending = MarketplaceApp::pending()->count();
        $approved = MarketplaceApp::approved()->count();
        $rejected = MarketplaceApp::rejected()->count();
        $developers = User::where('role', User::ROLE_DEVELOPER)->count();

        return view('admin.marketplace.stats', compact('total', 'pending', 'approved', 'rejected', 'developers'));
    }
}

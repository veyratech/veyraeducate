<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\MarketplaceApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeveloperAppController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:developer');
    }

    public function index(): View
    {
        $apps = MarketplaceApp::where('developer_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('developer.apps.index', compact('apps'));
    }

    public function create(): View
    {
        return view('developer.apps.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9\-_]+$/', 'unique:marketplace_apps,slug,unique:web_apps,slug'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'string', 'in:akademik,keuangan,perpustakaan,kesiswaan,kepegawaian,ekskul,komunikasi,umum,lainnya'],
            'icon' => ['nullable', 'string', 'max:64'],
            'access_url' => ['nullable', 'string', 'url', 'max:255'],
            'demo_url' => ['nullable', 'string', 'url', 'max:255'],
            'documentation_url' => ['nullable', 'string', 'url', 'max:255'],
            'price_idr' => ['nullable', 'integer', 'min:0'],
            'revenue_share_percent' => ['nullable', 'integer', 'min:10', 'max:90'],
        ]);

        MarketplaceApp::query()->create([
            'developer_id' => auth()->id(),
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'icon' => $validated['icon'] ?? 'app',
            'access_url' => $validated['access_url'] ?? null,
            'demo_url' => $validated['demo_url'] ?? null,
            'documentation_url' => $validated['documentation_url'] ?? null,
            'price_idr' => $validated['price_idr'] ?? 0,
            'revenue_share_percent' => $validated['revenue_share_percent'] ?? 80,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('developer.apps.index')
            ->with('status', 'Aplikasi "'.$validated['name'].'" berhasil diajukan untuk review.');
    }

    public function show(MarketplaceApp $marketplaceApp): View
    {
        $this->authorizeDeveloper($marketplaceApp);

        return view('developer.apps.show', compact('marketplaceApp'));
    }

    public function edit(MarketplaceApp $marketplaceApp): View
    {
        $this->authorizeDeveloper($marketplaceApp);

        if ($marketplaceApp->status !== 'pending') {
            return redirect()
                ->route('developer.apps.show', $marketplaceApp)
                ->with('error', 'Aplikasi yang sudah diproses tidak dapat diedit.');
        }

        return view('developer.apps.edit', compact('marketplaceApp'));
    }

    public function update(Request $request, MarketplaceApp $marketplaceApp): RedirectResponse
    {
        $this->authorizeDeveloper($marketplaceApp);

        if ($marketplaceApp->status !== 'pending') {
            return back()->with('error', 'Aplikasi yang sudah diproses tidak dapat diedit.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9\-_]+$/', 'unique:marketplace_apps,slug,'.$marketplaceApp->id.',unique:web_apps,slug'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'string', 'in:akademik,keuangan,perpustakaan,kesiswaan,kepegawaian,ekskul,komunikasi,umum,lainnya'],
            'icon' => ['nullable', 'string', 'max:64'],
            'access_url' => ['nullable', 'string', 'url', 'max:255'],
            'demo_url' => ['nullable', 'string', 'url', 'max:255'],
            'documentation_url' => ['nullable', 'string', 'url', 'max:255'],
            'price_idr' => ['nullable', 'integer', 'min:0'],
            'revenue_share_percent' => ['nullable', 'integer', 'min:10', 'max:90'],
        ]);

        $marketplaceApp->update([
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'category' => $validated['category'],
            'icon' => $validated['icon'] ?? 'app',
            'access_url' => $validated['access_url'] ?? null,
            'demo_url' => $validated['demo_url'] ?? null,
            'documentation_url' => $validated['documentation_url'] ?? null,
            'price_idr' => $validated['price_idr'] ?? 0,
            'revenue_share_percent' => $validated['revenue_share_percent'] ?? 80,
        ]);

        return redirect()
            ->route('developer.apps.show', $marketplaceApp)
            ->with('status', 'Aplikasi "'.$validated['name'].'" berhasil diperbarui.');
    }

    public function destroy(MarketplaceApp $marketplaceApp): RedirectResponse
    {
        $this->authorizeDeveloper($marketplaceApp);

        if ($marketplaceApp->status !== 'pending' && $marketplaceApp->status !== 'rejected') {
            return back()->with('error', 'Hanya aplikasi pending atau rejected yang dapat dihapus.');
        }

        $marketplaceApp->delete();

        return redirect()
            ->route('developer.apps.index')
            ->with('status', 'Aplikasi berhasil dihapus.');
    }

    private function authorizeDeveloper(MarketplaceApp $app): void
    {
        if ($app->developer_id !== auth()->id() && !auth()->user()?->isSuperAdmin()) {
            abort(403, 'Anda tidak memiliki akses ke aplikasi ini.');
        }
    }
}

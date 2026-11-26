<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentOrder;
use App\Models\Plan;
use App\Models\School;
use App\Models\Subscription;
use App\Models\User;
use App\Scopes\SchoolScope;
use App\SubscriptionStatus;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(): View
    {
        $revenueByMonth = $this->revenueByMonth();
        $registrationTraffic = $this->registrationTraffic();
        $planBreakdown = $this->planBreakdown();
        $dailyActiveUsers = $this->dailyActiveUsers();
        $paymentFunnel = $this->paymentFunnel();
        $schoolGrowth = $this->schoolGrowth();

        return view('admin.analytics.index', [
            'revenueByMonth' => $revenueByMonth,
            'registrationTraffic' => $registrationTraffic,
            'planBreakdown' => $planBreakdown,
            'dailyActiveUsers' => $dailyActiveUsers,
            'paymentFunnel' => $paymentFunnel,
            'schoolGrowth' => $schoolGrowth,
        ]);
    }

    private function revenueByMonth(): Collection
    {
        $months = 12;
        $start = now()->startOfMonth()->subMonths($months - 1);

        $rows = PaymentOrder::query()
            ->withoutGlobalScope(SchoolScope::class)
            ->where('status', PaymentStatus::Paid)
            ->whereNotNull('paid_at')
            ->where('paid_at', '>=', $start)
            ->get()
            ->groupBy(fn (PaymentOrder $o) => $o->paid_at->format('Y-m'))
            ->map(fn ($group) => (object) [
                'month' => $group->first()->paid_at->format('Y-m'),
                'amount' => $group->sum('amount_idr'),
                'orders' => $group->count(),
            ]);

        return Collection::make(range(0, $months - 1))
            ->map(function (int $offset) use ($rows, $months) {
                $date = now()->startOfMonth()->subMonths($months - 1 - $offset);
                $key = $date->format('Y-m');

                return [
                    'key' => $key,
                    'label' => $date->translatedFormat('M Y'),
                    'shortLabel' => $date->format('M'),
                    'amount' => (int) ($rows[$key]->amount ?? 0),
                    'orders' => (int) ($rows[$key]->orders ?? 0),
                ];
            });
    }

    private function registrationTraffic(): Collection
    {
        $days = 30;
        $start = now()->subDays($days - 1)->startOfDay();

        $counts = School::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        return Collection::make(range(0, $days - 1))
            ->map(function (int $offset) use ($counts, $days) {
                $date = now()->startOfDay()->subDays($days - 1 - $offset);
                $key = $date->toDateString();

                return [
                    'date' => $key,
                    'label' => $date->format('d M'),
                    'dayName' => $date->format('D'),
                    'count' => (int) ($counts[$key] ?? 0),
                ];
            });
    }

    private function planBreakdown(): array
    {
        $plans = Plan::query()
            ->withCount([
                'subscriptions as active_count' => fn ($q) => $q->where('status', SubscriptionStatus::Active)->where('ends_at', '>', now()),
                'subscriptions as total_count',
            ])
            ->orderByDesc('total_count')
            ->get(['id', 'label', 'code']);

        return $plans->map(fn ($p) => [
            'label' => $p->label,
            'active' => (int) $p->active_count,
            'total' => (int) $p->total_count,
            'color' => $this->planColor($p->code),
        ])->toArray();
    }

    private function planColor(?string $code): string
    {
        return match (strtolower($code ?? '')) {
            'starter' => '#3b82f6',
            'professional' => '#8b5cf6',
            'enterprise' => '#f59e0b',
            'super' => '#10b981',
            default => '#64748b',
        };
    }

    private function dailyActiveUsers(): Collection
    {
        $days = 7;
        $start = now()->subDays($days - 1)->startOfDay();

        $counts = User::query()
            ->where('role', '!=', User::ROLE_ADMIN)
            ->where('last_login_at', '>=', $start)
            ->selectRaw('DATE(last_login_at) as date, COUNT(DISTINCT id) as count')
            ->groupBy('date')
            ->pluck('count', 'date');

        return Collection::make(range(0, $days - 1))
            ->map(function (int $offset) use ($counts, $days) {
                $date = now()->startOfDay()->subDays($days - 1 - $offset);
                $key = $date->toDateString();

                return [
                    'date' => $key,
                    'label' => $date->format('D'),
                    'fullLabel' => $date->format('d M'),
                    'count' => (int) ($counts[$key] ?? 0),
                ];
            });
    }

    private function paymentFunnel(): array
    {
        $all = PaymentOrder::query()->withoutGlobalScope(SchoolScope::class)->count();
        $pending = PaymentOrder::query()->withoutGlobalScope(SchoolScope::class)->where('status', PaymentStatus::Pending)->count();
        $proof = PaymentOrder::query()->withoutGlobalScope(SchoolScope::class)->where('status', PaymentStatus::Pending)->whereNotNull('proof_path')->count();
        $paid = PaymentOrder::query()->withoutGlobalScope(SchoolScope::class)->where('status', PaymentStatus::Paid)->count();
        $failed = PaymentOrder::query()->withoutGlobalScope(SchoolScope::class)->where('status', PaymentStatus::Failed)->count();
        $expired = PaymentOrder::query()->withoutGlobalScope(SchoolScope::class)->where('status', PaymentStatus::Expired)->count();

        $conversionRate = $all > 0 ? round(($paid / $all) * 100, 1) : 0;

        return [
            ['label' => 'Total Order', 'value' => $all, 'color' => '#64748b'],
            ['label' => 'Bukti Transfer', 'value' => $proof, 'color' => '#f59e0b'],
            ['label' => 'Pending Tanpa Bukti', 'value' => max(0, $pending - $proof), 'color' => '#f97316'],
            ['label' => 'Lunas', 'value' => $paid, 'color' => '#10b981'],
            ['label' => 'Gagal', 'value' => $failed, 'color' => '#ef4444'],
            ['label' => 'Kedaluwarsa', 'value' => $expired, 'color' => '#a3a3a3'],
        ];
    }

    private function schoolGrowth(): Collection
    {
        $months = 6;
        $start = now()->startOfMonth()->subMonths($months - 1);

        $cumulative = 0;
        $rows = School::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE_FORMAT(created_at, \'%Y-%m\') as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $result = [];
        for ($i = 0; $i < $months; $i++) {
            $date = now()->startOfMonth()->subMonths($months - 1 - $i);
            $key = $date->format('Y-m');
            $increment = (int) ($rows->firstWhere('month', $key)?->count ?? 0);
            $cumulative += $increment;
            $result[] = [
                'key' => $key,
                'label' => $date->translatedFormat('M Y'),
                'new' => $increment,
                'cumulative' => $cumulative,
            ];
        }

        return collect($result);
    }
}

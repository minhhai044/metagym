<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CustomerType;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Reward;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalCustomers = Customer::query()->count();
        $openedCustomers = Customer::query()->whereNotNull('opened_at')->count();
        $claimedCustomers = Customer::query()->where('is_claimed', true)->count();
        $newCustomersCount = Customer::query()->where('customer_type', CustomerType::New->value)->count();
        $renewalCustomersCount = Customer::query()->where('customer_type', CustomerType::Renewal->value)->count();

        $rewards = Reward::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $activeProbabilitySum = (float) $rewards
            ->where('is_active', true)
            ->sum(fn (Reward $reward): float => (float) $reward->probability);

        $eligibleProbabilitySum = (float) $rewards
            ->filter(fn (Reward $reward): bool => $reward->is_active && ! $reward->isOutOfStock())
            ->sum(fn (Reward $reward): float => (float) $reward->probability);

        $recentWinners = Customer::query()
            ->whereNotNull('opened_at')
            ->latest('opened_at')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'total_customers' => $totalCustomers,
                'opened_customers' => $openedCustomers,
                'unopened_customers' => max(0, $totalCustomers - $openedCustomers),
                'claimed_customers' => $claimedCustomers,
                'unclaimed_customers' => max(0, $openedCustomers - $claimedCustomers),
                'new_customers' => $newCustomersCount,
                'renewal_customers' => $renewalCustomersCount,
                'active_probability_sum' => round($activeProbabilitySum, 2),
                'eligible_probability_sum' => round($eligibleProbabilitySum, 2),
            ],
            'rewards' => $rewards,
            'recentWinners' => $recentWinners,
        ]);
    }
}

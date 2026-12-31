<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveRewardRequest;
use App\Models\Reward;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminRewardController extends Controller
{
    public function index(): View
    {
        $rewards = Reward::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $activeProbabilitySum = round(
            (float) $rewards->where('is_active', true)->sum(fn (Reward $reward): float => (float) $reward->probability),
            2
        );

        $eligibleProbabilitySum = round(
            (float) $rewards
                ->filter(fn (Reward $reward): bool => $reward->is_active && ! $reward->isOutOfStock())
                ->sum(fn (Reward $reward): float => (float) $reward->probability),
            2
        );

        return view('admin.rewards.index', [
            'rewards' => $rewards,
            'activeProbabilitySum' => $activeProbabilitySum,
            'eligibleProbabilitySum' => $eligibleProbabilitySum,
        ]);
    }

    public function store(SaveRewardRequest $request): RedirectResponse
    {
        Reward::query()->create($request->validated());

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Đã thêm phần thưởng lì xì mới thành công!');
    }

    public function update(SaveRewardRequest $request, Reward $reward): RedirectResponse
    {
        $reward->update($request->validated());

        return redirect()->route('admin.rewards.index')
            ->with('success', "Đã cập nhật phần thưởng \"{$reward->name}\".");
    }

    public function toggle(Reward $reward): RedirectResponse
    {
        $reward->update([
            'is_active' => ! $reward->is_active,
        ]);

        $statusLabel = $reward->is_active ? 'bật' : 'tạm tắt';

        return redirect()->route('admin.rewards.index')
            ->with('success', "Đã {$statusLabel} phần thưởng \"{$reward->name}\".");
    }

    public function destroy(Reward $reward): RedirectResponse
    {
        $name = $reward->name;
        $reward->delete();

        return redirect()->route('admin.rewards.index')
            ->with('success', "Đã xóa phần thưởng \"{$name}\". Lịch sử khách đã trúng vẫn được giữ nguyên.");
    }
}

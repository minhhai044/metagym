@extends('layouts.admin')

@section('title', 'Tổng Quan - META GYM Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-gold-gradient">Tổng Quan Chương Trình Lì Xì</h1>
            <p class="text-sm text-zinc-400 mt-1">Theo dõi lượt tham gia, tỉ lệ mở thưởng và tiến độ trao quà tại META GYM.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.rewards.index') }}" class="px-4 py-2 rounded-xl btn-gold-gradient text-xs sm:text-sm font-bold">
                Cấu hình Lì xì
            </a>
            <a href="{{ route('admin.customers.export') }}" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/15 text-xs sm:text-sm font-semibold text-zinc-200 transition">
                Xuất CSV
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
        <div class="rounded-2xl bg-[#16161c] border border-white/10 p-5">
            <p class="text-xs uppercase tracking-wider text-zinc-400 font-semibold">Tổng khách đăng ký</p>
            <p class="mt-2 text-3xl font-black text-white">{{ number_format($stats['total_customers']) }}</p>
            <p class="mt-1.5 text-xs text-zinc-400">
                Mới: <span class="text-[#f9e29c] font-semibold">{{ $stats['new_customers'] }}</span> &middot;
                Gia hạn: <span class="text-sky-300 font-semibold">{{ $stats['renewal_customers'] }}</span>
            </p>
        </div>

        <div class="rounded-2xl bg-[#16161c] border border-white/10 p-5">
            <p class="text-xs uppercase tracking-wider text-zinc-400 font-semibold">Đã mở lì xì</p>
            <p class="mt-2 text-3xl font-black text-[#f9e29c]">{{ number_format($stats['opened_customers']) }}</p>
            <p class="mt-1.5 text-xs text-zinc-400">
                Chưa mở: <span class="text-zinc-200 font-semibold">{{ $stats['unopened_customers'] }}</span>
            </p>
        </div>

        <div class="rounded-2xl bg-[#16161c] border border-white/10 p-5">
            <p class="text-xs uppercase tracking-wider text-zinc-400 font-semibold">Đã trao quà tại quầy</p>
            <p class="mt-2 text-3xl font-black text-emerald-400">{{ number_format($stats['claimed_customers']) }}</p>
            <p class="mt-1.5 text-xs text-zinc-400">
                Chờ trao: <span class="text-amber-300 font-semibold">{{ $stats['unclaimed_customers'] }}</span>
            </p>
        </div>

        <div class="rounded-2xl bg-[#16161c] border border-white/10 p-5">
            <p class="text-xs uppercase tracking-wider text-zinc-400 font-semibold">Tổng tỉ lệ khả dụng</p>
            <p class="mt-2 text-3xl font-black {{ abs($stats['eligible_probability_sum'] - 100) < 0.01 ? 'text-emerald-400' : 'text-amber-400' }}">
                {{ number_format($stats['eligible_probability_sum'], 2) }}%
            </p>
            <p class="mt-1.5 text-xs text-zinc-400">
                {{ abs($stats['eligible_probability_sum'] - 100) < 0.01 ? 'Đạt chuẩn 100%' : 'Tự động chuẩn hóa khi quay' }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Reward Stock Breakdown --}}
        <div class="lg:col-span-5 rounded-2xl bg-[#16161c] border border-white/10 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-white">Tình trạng kho phần thưởng</h2>
                <a href="{{ route('admin.rewards.index') }}" class="text-xs font-semibold text-[#e6c15a] hover:underline">Chỉnh sửa</a>
            </div>

            <div class="space-y-3.5">
                @forelse ($rewards as $reward)
                    @php
                        $remaining = $reward->remainingQuantity();
                        $percentUsed = ($reward->quantity !== null && $reward->quantity > 0)
                            ? min(100, round(($reward->awarded_count / $reward->quantity) * 100))
                            : 0;
                    @endphp
                    <div class="rounded-xl bg-black/35 border border-white/5 p-3.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $reward->name }}</p>
                                <p class="text-xs text-zinc-400 mt-0.5">
                                    Tỉ lệ: <span class="text-[#f9e29c] font-semibold">{{ number_format((float) $reward->probability, 2) }}%</span>
                                    &middot;
                                    @if (! $reward->is_active)
                                        <span class="text-zinc-500">Đang tắt</span>
                                    @elseif ($reward->isOutOfStock())
                                        <span class="text-red-400 font-semibold">Đã hết suất</span>
                                    @else
                                        <span class="text-emerald-400">Đang mở</span>
                                    @endif
                                </p>
                            </div>
                            <span class="text-xs font-bold text-zinc-200 shrink-0">
                                @if ($reward->quantity === null)
                                    {{ $reward->awarded_count }} / ∞
                                @else
                                    {{ $reward->awarded_count }} / {{ $reward->quantity }}
                                @endif
                            </span>
                        </div>
                        @if ($reward->quantity !== null)
                            <div class="mt-2.5 h-1.5 w-full rounded-full bg-white/10 overflow-hidden">
                                <div class="h-full rounded-full {{ $reward->isOutOfStock() ? 'bg-red-500' : 'bg-gradient-to-r from-[#a81c26] to-[#e6c15a]' }}"
                                     style="width: {{ $percentUsed }}%"></div>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-zinc-400 text-center py-6">Chưa có phần thưởng nào được cấu hình.</p>
                @endforelse
            </div>
        </div>

        {{-- Recent Winners --}}
        <div class="lg:col-span-7 rounded-2xl bg-[#16161c] border border-white/10 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-white">Khách hàng mở lì xì gần nhất</h2>
                <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-[#e6c15a] hover:underline">Xem tất cả</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-white/10 text-xs uppercase text-zinc-400">
                            <th class="pb-3 pr-3">Khách hàng</th>
                            <th class="pb-3 pr-3">Phần thưởng</th>
                            <th class="pb-3 pr-3">Mã</th>
                            <th class="pb-3 text-right">Trao quà</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse ($recentWinners as $winner)
                            <tr>
                                <td class="py-3 pr-3">
                                    <p class="font-semibold text-white">{{ $winner->full_name }}</p>
                                    <p class="text-xs text-zinc-400">{{ $winner->phone }} &middot; {{ $winner->opened_at?->format('H:i d/m') }}</p>
                                </td>
                                <td class="py-3 pr-3">
                                    <p class="font-medium text-[#f9e29c]">{{ $winner->reward_name_snapshot }}</p>
                                </td>
                                <td class="py-3 pr-3 font-mono text-xs text-zinc-300">
                                    {{ $winner->claim_code }}
                                </td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('admin.customers.toggle-claim', $winner) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-lg text-xs font-semibold transition cursor-pointer {{ $winner->is_claimed ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/35 hover:bg-emerald-500/30' : 'bg-amber-500/15 text-amber-200 border border-amber-500/35 hover:bg-amber-500/25' }}">
                                            {{ $winner->is_claimed ? 'Đã trao' : 'Chưa trao' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-zinc-400">
                                    Chưa có khách hàng nào mở lì xì.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

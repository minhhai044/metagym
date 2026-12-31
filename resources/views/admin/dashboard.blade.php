@extends('layouts.admin')

@section('title', 'Tổng Quan - META GYM Admin')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-stone-900">Tổng Quan Chương Trình Lì Xì</h1>
            <p class="text-sm text-stone-500 mt-1">Theo dõi lượt tham gia, tỉ lệ mở thưởng và tiến độ trao quà tại META GYM.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.customers.export') }}" class="px-4 py-2 rounded-xl bg-white hover:bg-stone-50 border border-stone-200 text-xs sm:text-sm font-semibold text-stone-700 shadow-2xs transition">
                Xuất CSV
            </a>
            <a href="{{ route('admin.rewards.index') }}" class="px-4 py-2 rounded-xl btn-gold-gradient text-xs sm:text-sm font-bold">
                Cấu hình Lì xì
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-7">
        <div class="rounded-2xl bg-white border border-stone-200/90 p-5 shadow-2xs">
            <p class="text-xs uppercase tracking-wider text-stone-500 font-semibold">Tổng khách đăng ký</p>
            <p class="mt-2 text-3xl font-black text-stone-900">{{ number_format($stats['total_customers']) }}</p>
            <p class="mt-1.5 text-xs text-stone-500">
                Mới: <span class="text-[#9a6b13] font-bold">{{ $stats['new_customers'] }}</span> &middot;
                Gia hạn: <span class="text-sky-600 font-bold">{{ $stats['renewal_customers'] }}</span>
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-stone-200/90 p-5 shadow-2xs">
            <p class="text-xs uppercase tracking-wider text-stone-500 font-semibold">Đã mở lì xì</p>
            <p class="mt-2 text-3xl font-black text-[#c58f1c]">{{ number_format($stats['opened_customers']) }}</p>
            <p class="mt-1.5 text-xs text-stone-500">
                Chưa mở: <span class="text-stone-800 font-bold">{{ $stats['unopened_customers'] }}</span>
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-stone-200/90 p-5 shadow-2xs">
            <p class="text-xs uppercase tracking-wider text-stone-500 font-semibold">Đã trao quà tại quầy</p>
            <p class="mt-2 text-3xl font-black text-emerald-600">{{ number_format($stats['claimed_customers']) }}</p>
            <p class="mt-1.5 text-xs text-stone-500">
                Chờ trao: <span class="text-amber-600 font-bold">{{ $stats['unclaimed_customers'] }}</span>
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-stone-200/90 p-5 shadow-2xs">
            <p class="text-xs uppercase tracking-wider text-stone-500 font-semibold">Tổng tỉ lệ khả dụng</p>
            <p class="mt-2 text-3xl font-black {{ abs($stats['eligible_probability_sum'] - 100) < 0.01 ? 'text-emerald-600' : 'text-amber-600' }}">
                {{ number_format($stats['eligible_probability_sum'], 2) }}%
            </p>
            <p class="mt-1.5 text-xs text-stone-500">
                {{ abs($stats['eligible_probability_sum'] - 100) < 0.01 ? 'Đạt chuẩn 100%' : 'Tự động chuẩn hóa khi quay' }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Reward Stock Breakdown --}}
        <div class="lg:col-span-5 rounded-2xl bg-white border border-stone-200/90 p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-stone-900">Tình trạng kho phần thưởng</h2>
                <a href="{{ route('admin.rewards.index') }}" class="text-xs font-bold text-[#b91c28] hover:underline">Chỉnh sửa</a>
            </div>

            <div class="space-y-3.5">
                @forelse ($rewards as $reward)
                    @php
                        $remaining = $reward->remainingQuantity();
                        $percentUsed = ($reward->quantity !== null && $reward->quantity > 0)
                            ? min(100, round(($reward->awarded_count / $reward->quantity) * 100))
                            : 0;
                    @endphp
                    <div class="rounded-xl bg-stone-50/80 border border-stone-200/70 p-3.5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-sm font-semibold text-stone-900">{{ $reward->name }}</p>
                                <p class="text-xs text-stone-500 mt-0.5">
                                    Tỉ lệ: <span class="text-[#9a6b13] font-bold">{{ number_format((float) $reward->probability, 2) }}%</span>
                                    &middot;
                                    @if (! $reward->is_active)
                                        <span class="text-stone-400">Đang tắt</span>
                                    @elseif ($reward->isOutOfStock())
                                        <span class="text-red-600 font-semibold">Đã hết suất</span>
                                    @else
                                        <span class="text-emerald-600 font-semibold">Đang mở</span>
                                    @endif
                                </p>
                            </div>
                            <span class="text-xs font-bold text-stone-700 shrink-0">
                                @if ($reward->quantity === null)
                                    {{ $reward->awarded_count }} / ∞
                                @else
                                    {{ $reward->awarded_count }} / {{ $reward->quantity }}
                                @endif
                            </span>
                        </div>
                        @if ($reward->quantity !== null)
                            <div class="mt-2.5 h-2 w-full rounded-full bg-stone-200 overflow-hidden">
                                <div class="h-full rounded-full {{ $reward->isOutOfStock() ? 'bg-red-500' : 'bg-gradient-to-r from-[#b91c28] to-[#d4a537]' }}"
                                     style="width: {{ $percentUsed }}%"></div>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-stone-500 text-center py-6">Chưa có phần thưởng nào được cấu hình.</p>
                @endforelse
            </div>
        </div>

        {{-- Recent Winners --}}
        <div class="lg:col-span-7 rounded-2xl bg-white border border-stone-200/90 p-5 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-stone-900">Khách hàng mở lì xì gần nhất</h2>
                <a href="{{ route('admin.customers.index') }}" class="text-xs font-bold text-[#b91c28] hover:underline">Xem tất cả</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-stone-200 text-xs uppercase text-stone-500">
                            <th class="pb-3 pr-3">Khách hàng</th>
                            <th class="pb-3 pr-3">Phần thưởng</th>
                            <th class="pb-3 pr-3">Mã</th>
                            <th class="pb-3 text-right">Trao quà</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($recentWinners as $winner)
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="py-3 pr-3">
                                    <p class="font-semibold text-stone-900">{{ $winner->full_name }}</p>
                                    <p class="text-xs text-stone-500">{{ $winner->phone }} &middot; {{ $winner->opened_at?->format('H:i d/m') }}</p>
                                </td>
                                <td class="py-3 pr-3">
                                    <p class="font-semibold text-[#b91c28]">{{ $winner->reward_name_snapshot }}</p>
                                </td>
                                <td class="py-3 pr-3 font-mono text-xs font-semibold text-stone-700">
                                    {{ $winner->claim_code }}
                                </td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('admin.customers.toggle-claim', $winner) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-lg text-xs font-semibold transition cursor-pointer {{ $winner->is_claimed ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100' }}">
                                            {{ $winner->is_claimed ? 'Đã trao' : 'Chưa trao' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-stone-500">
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

@extends('layouts.app')

@section('title', 'META GYM - Chọn Bao Lì Xì May Mắn')

@section('header-actions')
    <div class="hidden sm:flex flex-col items-end text-right">
        <span class="text-xs font-bold text-stone-900">{{ $customer->full_name }}</span>
        <span class="text-[11px] font-medium text-[#9a6b13]">{{ $customer->phone }} &middot; {{ $customer->customer_type->label() }}</span>
    </div>
    <form method="POST" action="{{ route('customer.logout') }}">
        @csrf
        <button type="submit" class="px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-stone-200/80 border border-stone-200 text-xs font-semibold text-stone-700 transition cursor-pointer">
            Đổi SĐT
        </button>
    </form>
@endsection

@section('content')
    <div class="max-w-4xl w-full mx-auto px-4 sm:px-6 py-7 sm:py-10">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-5 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-900 text-center">
                {{ session('info') }}
            </div>
        @endif

        {{-- Greeting Banner --}}
        <div class="text-center mb-8">
            <p class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-amber-50 border border-[#d4a537]/40 text-xs sm:text-xs uppercase tracking-[0.2em] text-[#9a6b13] font-bold">
                Chúc Mừng Hội Viên META GYM
            </p>
            <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold text-stone-900 leading-tight">
                Xin chào, <span class="text-gold-gradient">{{ $customer->full_name }}</span>!
            </h1>
            <p class="mt-2 text-sm sm:text-base text-stone-600 max-w-xl mx-auto">
                @if ($customer->hasOpenedEnvelope())
                    Cảm ơn bạn đã tham gia chương trình Mở Lì Xì META GYM. Dưới đây là phần thưởng may mắn của bạn!
                @else
                    Hãy chọn <strong class="text-[#b91c28]">1 bao lì xì bất kỳ</strong> bên dưới để nhận phần quà may mắn. Mỗi tài khoản chỉ được mở <strong>1 lần duy nhất</strong>.
                @endif
            </p>
        </div>

        {{-- Already Opened Reward Showcase --}}
        @if ($customer->hasOpenedEnvelope())
            <div class="mb-9 rounded-3xl bg-gradient-to-br from-white via-[#fffaf0] to-[#fef3dc] p-6 sm:p-8 gold-border-glow relative overflow-hidden">
                <div class="absolute -right-12 -top-12 w-44 h-44 rounded-full bg-[#d4a537]/15 blur-2xl pointer-events-none"></div>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative">
                    <div class="space-y-2.5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 border border-[#b91c28]/25 text-[#b91c28] text-xs font-bold uppercase tracking-wider">
                            Phần thưởng bạn đã mở được
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black text-gold-gradient">
                            {{ $customer->reward_name_snapshot }}
                        </h2>
                        @if ($customer->reward_description_snapshot)
                            <p class="text-sm text-stone-600 max-w-xl">
                                {{ $customer->reward_description_snapshot }}
                            </p>
                        @endif
                        <div class="pt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-stone-500">
                            <span>Bao lì xì số: <strong class="text-stone-800">#{{ $customer->envelope_index }}</strong></span>
                            <span>Thời gian mở: <strong class="text-stone-800">{{ $customer->opened_at?->format('H:i d/m/Y') }}</strong></span>
                            <span>Trạng thái:
                                @if ($customer->is_claimed)
                                    <strong class="text-emerald-600">Đã nhận quà tại quầy</strong>
                                @else
                                    <strong class="text-[#b91c28]">Chưa nhận quà</strong>
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="shrink-0 rounded-2xl bg-white border border-[#d4a537]/45 px-5 py-4 text-center min-w-[210px] shadow-sm">
                        <p class="text-[11px] uppercase tracking-widest text-stone-500 font-semibold">Mã nhận thưởng</p>
                        <p id="won-claim-code" class="mt-1 text-2xl font-black tracking-widest text-[#b91c28]">
                            {{ $customer->claim_code }}
                        </p>
                        <button
                            type="button"
                            data-copy-target="won-claim-code"
                            class="mt-2.5 w-full py-1.5 px-3 rounded-lg bg-amber-50 hover:bg-amber-100 border border-[#d4a537]/45 text-xs font-bold text-[#9a6b13] transition cursor-pointer"
                        >
                            Sao chép mã
                        </button>
                        <p class="mt-2 text-[11px] text-stone-500">Đưa mã này cho lễ tân META GYM</p>
                    </div>
                </div>
            </div>
        @endif

        @if (! $customer->hasOpenedEnvelope() && ! $hasAvailableRewards)
            <div class="mb-6 rounded-2xl border border-amber-300 bg-amber-50 px-5 py-4 text-center text-sm font-medium text-amber-900">
                Hiện tại tất cả phần thưởng đã được phát hết. Vui lòng liên hệ quầy lễ tân META GYM để được hỗ trợ!
            </div>
        @endif

        <div id="draw-error-box" class="hidden mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 text-center"></div>

        {{-- 9 Lucky Envelopes Grid (3x3) --}}
        <div
            id="envelope-grid"
            data-open-url="{{ route('lucky-draw.open') }}"
            data-already-opened="{{ $customer->hasOpenedEnvelope() ? '1' : '0' }}"
            class="grid grid-cols-3 gap-3 sm:gap-5 max-w-2xl mx-auto"
        >
            @for ($i = 1; $i <= $envelopeCount; $i++)
                @php
                    $isChosen = $customer->hasOpenedEnvelope() && $customer->envelope_index === $i;
                    $isLocked = $customer->hasOpenedEnvelope() && ! $isChosen;
                    $canClick = ! $customer->hasOpenedEnvelope() && $hasAvailableRewards;
                @endphp

                <button
                    type="button"
                    data-envelope-index="{{ $i }}"
                    {{ $canClick ? '' : 'disabled' }}
                    class="envelope-card rounded-2xl sm:rounded-3xl aspect-[3/4] flex flex-col items-center justify-between p-3 sm:p-5 text-center {{ $canClick ? 'is-interactive cursor-pointer' : '' }} {{ $isChosen ? 'is-opened-winner' : '' }} {{ $isLocked ? 'is-locked' : '' }}"
                >
                    <div class="envelope-shimmer"></div>

                    <div class="relative z-10 w-full flex items-center justify-between text-[10px] sm:text-xs font-bold {{ $isChosen ? 'text-[#9a6b13]' : 'text-[#f9e29c]/90' }}">
                        <span>#{{ $i }}</span>
                        <span>META GYM</span>
                    </div>

                    <div class="relative z-10 my-auto flex flex-col items-center">
                        <div class="envelope-seal w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center font-black text-sm sm:text-lg tracking-wider border-2 border-[#fff4c8]/80">
                            @if ($isChosen)
                                ✓
                            @else
                                LỘC
                            @endif
                        </div>

                        <p class="mt-2.5 text-[11px] sm:text-sm font-extrabold uppercase tracking-wide {{ $isChosen ? 'text-[#b91c28]' : 'text-[#fff4d2]' }}">
                            @if ($isChosen)
                                Đã chọn
                            @elseif ($isLocked)
                                Đã khóa
                            @else
                                Mở Lì Xì
                            @endif
                        </p>
                    </div>

                    <div class="relative z-10 text-[10px] sm:text-xs font-medium {{ $isChosen ? 'text-[#9a6b13]' : 'text-[#f9e29c]/80' }}">
                        @if ($isChosen)
                            Trúng thưởng
                        @else
                            Chạm để mở
                        @endif
                    </div>
                </button>
            @endfor
        </div>
    </div>

    {{-- Celebration Modal --}}
    <div id="reward-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-stone-900/55 backdrop-blur-sm">
        <div class="animate-modal-pop w-full max-w-md rounded-3xl bg-gradient-to-b from-white via-[#fffcf5] to-[#fef6e4] p-6 sm:p-8 gold-border-glow text-center relative">
            <div class="mx-auto w-16 h-16 rounded-full envelope-seal flex items-center justify-center text-2xl font-black mb-4">
                ★
            </div>

            <p class="text-xs uppercase tracking-[0.22em] text-[#b91c28] font-bold">Chúc Mừng Bạn Đã Trúng</p>
            <h2 id="modal-reward-name" class="mt-2 text-2xl sm:text-3xl font-black text-gold-gradient leading-snug"></h2>
            <p id="modal-reward-desc" class="mt-2.5 text-sm text-stone-600"></p>

            <div class="mt-5 rounded-2xl bg-white border border-[#d4a537]/45 p-4 shadow-xs">
                <p class="text-[11px] uppercase tracking-widest text-stone-500 font-semibold">Mã nhận thưởng của bạn</p>
                <p id="modal-reward-code" class="mt-1 text-2xl font-black tracking-widest text-[#b91c28]"></p>
                <p class="mt-1 text-[11px] text-stone-500">Thời gian mở: <span id="modal-reward-time"></span></p>
                <button
                    type="button"
                    data-copy-target="modal-reward-code"
                    class="mt-3 px-4 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 border border-[#d4a537]/45 text-xs font-bold text-[#9a6b13] transition cursor-pointer"
                >
                    Sao chép mã
                </button>
            </div>

            <button
                type="button"
                data-close-reward-modal
                class="mt-6 w-full py-3 px-5 rounded-xl btn-crimson-gradient font-extrabold text-sm uppercase tracking-wide cursor-pointer"
            >
                Xác Nhận &amp; Xem Màn Chính
            </button>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'META GYM - Chọn Bao Lì Xì May Mắn')

@section('header-actions')
    <div class="hidden sm:flex flex-col items-end text-right">
        <span class="text-xs font-semibold text-white">{{ $customer->full_name }}</span>
        <span class="text-[11px] text-[#e6c15a]">{{ $customer->phone }} &middot; {{ $customer->customer_type->label() }}</span>
    </div>
    <form method="POST" action="{{ route('customer.logout') }}">
        @csrf
        <button type="submit" class="px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-semibold text-zinc-200 transition cursor-pointer">
            Đổi SĐT
        </button>
    </form>
@endsection

@section('content')
    <div class="max-w-4xl w-full mx-auto px-4 sm:px-6 py-7 sm:py-10">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200 text-center">
                {{ session('success') }}
            </div>
        @endif

        @if (session('info'))
            <div class="mb-5 rounded-xl border border-[#e6c15a]/40 bg-[#e6c15a]/10 px-4 py-3 text-sm text-[#f9e29c] text-center">
                {{ session('info') }}
            </div>
        @endif

        {{-- Greeting Banner --}}
        <div class="text-center mb-8">
            <p class="text-xs sm:text-sm uppercase tracking-[0.22em] text-[#e6c15a] font-bold">
                Chúc Mừng Hội Viên META GYM
            </p>
            <h1 class="mt-2 text-2xl sm:text-4xl font-extrabold text-white leading-tight">
                Xin chào, <span class="text-gold-gradient">{{ $customer->full_name }}</span>!
            </h1>
            <p class="mt-2 text-sm sm:text-base text-zinc-300 max-w-xl mx-auto">
                @if ($customer->hasOpenedEnvelope())
                    Cảm ơn bạn đã tham gia chương trình Mở Lì Xì META GYM. Dưới đây là phần thưởng may mắn của bạn!
                @else
                    Hãy chọn <strong class="text-[#f9e29c]">1 bao lì xì bất kỳ</strong> bên dưới để nhận phần quà may mắn. Mỗi tài khoản chỉ được mở <strong>1 lần duy nhất</strong>.
                @endif
            </p>
        </div>

        {{-- Already Opened Reward Showcase --}}
        @if ($customer->hasOpenedEnvelope())
            <div class="mb-9 rounded-3xl bg-gradient-to-br from-[#2a1215] via-[#191417] to-[#1d160b] p-6 sm:p-8 gold-border-glow relative overflow-hidden">
                <div class="absolute -right-12 -top-12 w-44 h-44 rounded-full bg-[#e6c15a]/10 blur-2xl pointer-events-none"></div>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative">
                    <div class="space-y-2.5">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#e6c15a]/15 border border-[#e6c15a]/45 text-[#f9e29c] text-xs font-bold uppercase tracking-wider">
                            Phần thưởng bạn đã mở được
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-black text-gold-gradient">
                            {{ $customer->reward_name_snapshot }}
                        </h2>
                        @if ($customer->reward_description_snapshot)
                            <p class="text-sm text-zinc-300 max-w-xl">
                                {{ $customer->reward_description_snapshot }}
                            </p>
                        @endif
                        <div class="pt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-zinc-400">
                            <span>Bao lì xì số: <strong class="text-zinc-200">#{{ $customer->envelope_index }}</strong></span>
                            <span>Thời gian mở: <strong class="text-zinc-200">{{ $customer->opened_at?->format('H:i d/m/Y') }}</strong></span>
                            <span>Trạng thái:
                                @if ($customer->is_claimed)
                                    <strong class="text-emerald-400">Đã nhận quà tại quầy</strong>
                                @else
                                    <strong class="text-[#f9e29c]">Chưa nhận quà</strong>
                                @endif
                            </span>
                        </div>
                    </div>

                    <div class="shrink-0 rounded-2xl bg-black/55 border border-[#e6c15a]/40 px-5 py-4 text-center min-w-[210px]">
                        <p class="text-[11px] uppercase tracking-widest text-zinc-400 font-semibold">Mã nhận thưởng</p>
                        <p id="won-claim-code" class="mt-1 text-2xl font-black tracking-widest text-[#f9e29c]">
                            {{ $customer->claim_code }}
                        </p>
                        <button
                            type="button"
                            data-copy-target="won-claim-code"
                            class="mt-2.5 w-full py-1.5 px-3 rounded-lg bg-[#e6c15a]/15 hover:bg-[#e6c15a]/25 border border-[#e6c15a]/40 text-xs font-semibold text-[#f9e29c] transition cursor-pointer"
                        >
                            Sao chép mã
                        </button>
                        <p class="mt-2 text-[11px] text-zinc-400">Đưa mã này cho lễ tân META GYM</p>
                    </div>
                </div>
            </div>
        @endif

        @if (! $customer->hasOpenedEnvelope() && ! $hasAvailableRewards)
            <div class="mb-6 rounded-2xl border border-amber-500/40 bg-amber-500/10 px-5 py-4 text-center text-sm text-amber-200">
                Hiện tại tất cả phần thưởng đã được phát hết. Vui lòng liên hệ quầy lễ tân META GYM để được hỗ trợ!
            </div>
        @endif

        <div id="draw-error-box" class="hidden mb-5 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-200 text-center"></div>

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

                    <div class="relative z-10 w-full flex items-center justify-between text-[10px] sm:text-xs font-bold text-[#f9e29c]/85">
                        <span>#{{ $i }}</span>
                        <span>META GYM</span>
                    </div>

                    <div class="relative z-10 my-auto flex flex-col items-center">
                        <div class="envelope-seal w-12 h-12 sm:w-16 sm:h-16 rounded-full flex items-center justify-center font-black text-sm sm:text-lg tracking-wider border-2 border-[#fff4c8]/70">
                            @if ($isChosen)
                                ✓
                            @else
                                LỘC
                            @endif
                        </div>

                        <p class="mt-2.5 text-[11px] sm:text-sm font-extrabold uppercase tracking-wide {{ $isChosen ? 'text-[#f9e29c]' : 'text-[#fff4d2]' }}">
                            @if ($isChosen)
                                Đã chọn
                            @elseif ($isLocked)
                                Đã khóa
                            @else
                                Mở Lì Xì
                            @endif
                        </p>
                    </div>

                    <div class="relative z-10 text-[10px] sm:text-xs text-[#f9e29c]/75 font-medium">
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
    <div id="reward-modal" class="hidden fixed inset-0 z-50 items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
        <div class="animate-modal-pop w-full max-w-md rounded-3xl bg-gradient-to-b from-[#2b1014] via-[#191519] to-[#14110c] p-6 sm:p-8 gold-border-glow text-center relative">
            <div class="mx-auto w-16 h-16 rounded-full envelope-seal flex items-center justify-center text-2xl font-black mb-4">
                ★
            </div>

            <p class="text-xs uppercase tracking-[0.22em] text-[#e6c15a] font-bold">Chúc Mừng Bạn Đã Trúng</p>
            <h2 id="modal-reward-name" class="mt-2 text-2xl sm:text-3xl font-black text-gold-gradient leading-snug"></h2>
            <p id="modal-reward-desc" class="mt-2.5 text-sm text-zinc-300"></p>

            <div class="mt-5 rounded-2xl bg-black/55 border border-[#e6c15a]/45 p-4">
                <p class="text-[11px] uppercase tracking-widest text-zinc-400 font-semibold">Mã nhận thưởng của bạn</p>
                <p id="modal-reward-code" class="mt-1 text-2xl font-black tracking-widest text-[#f9e29c]"></p>
                <p class="mt-1 text-[11px] text-zinc-400">Thời gian mở: <span id="modal-reward-time"></span></p>
                <button
                    type="button"
                    data-copy-target="modal-reward-code"
                    class="mt-3 px-4 py-1.5 rounded-lg bg-[#e6c15a]/15 hover:bg-[#e6c15a]/25 border border-[#e6c15a]/40 text-xs font-semibold text-[#f9e29c] transition cursor-pointer"
                >
                    Sao chép mã
                </button>
            </div>

            <button
                type="button"
                data-close-reward-modal
                class="mt-6 w-full py-3 px-5 rounded-xl btn-gold-gradient font-extrabold text-sm uppercase tracking-wide cursor-pointer"
            >
                Xác Nhận &amp; Xem Màn Chính
            </button>
        </div>
    </div>
@endsection

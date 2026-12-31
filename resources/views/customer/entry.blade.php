@extends('layouts.app')

@section('title', 'META GYM - Đăng Ký Mở Lì Xì')

@section('header-actions')
    @if ($isAdmin)
        <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl btn-gold-gradient text-xs sm:text-sm font-bold">
            Vào Quản Trị
        </a>
    @elseif ($activeCustomer)
        <a href="{{ route('lucky-draw.show') }}" class="px-3.5 py-2 rounded-xl btn-gold-gradient text-xs sm:text-sm font-bold">
            Tiếp tục ({{ $activeCustomer->phone }})
        </a>
    @endif
@endsection

@section('content')
    <div class="flex-1 flex items-center justify-center px-4 py-8 sm:py-12">
        <div class="w-full max-w-xl">
            <div class="text-center mb-7">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#a81c26]/25 border border-[#e6c15a]/40 text-[#f9e29c] text-xs font-semibold tracking-wider uppercase mb-4">
                    <span class="w-2 h-2 rounded-full bg-[#f4d06f] animate-pulse"></span>
                    Quà Tặng Hội Viên META GYM
                </div>

                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    <span class="text-gold-gradient">MỞ LÌ XÌ MAY MẮN</span>
                </h1>
                <p class="mt-2.5 text-sm sm:text-base text-zinc-300 max-w-md mx-auto">
                    Điền thông tin cơ bản bên dưới để nhận <strong class="text-[#f9e29c]">1 lượt mở bao lì xì</strong> rinh ngay quà tặng hấp dẫn từ META GYM.
                </p>
            </div>

            @if (session('info'))
                <div class="mb-5 rounded-xl border border-[#e6c15a]/40 bg-[#e6c15a]/10 px-4 py-3 text-sm text-[#f9e29c] text-center">
                    {{ session('info') }}
                </div>
            @endif

            <div class="rounded-3xl bg-[#16161b]/90 backdrop-blur-xl p-6 sm:p-8 gold-border-glow">
                <form method="POST" action="{{ route('customer.enter') }}" class="space-y-5" novalidate>
                    @csrf

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-zinc-200 mb-1.5">
                            Số điện thoại <span class="text-[#e6c15a]">*</span>
                        </label>
                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            inputmode="numeric"
                            maxlength="10"
                            data-vn-phone
                            value="{{ old('phone') }}"
                            placeholder="Vui lòng nhập SĐT"
                            required
                            class="w-full rounded-xl bg-black/50 border {{ $errors->has('phone') ? 'border-red-500' : 'border-white/15 focus:border-[#e6c15a]' }} px-4 py-3 text-base text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-[#e6c15a]/25 transition"
                        >
                        @error('phone')
                            <p class="mt-1.5 text-xs font-medium text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="full_name" class="block text-sm font-semibold text-zinc-200 mb-1.5">
                            Họ và tên <span class="text-[#e6c15a]">*</span>
                        </label>
                        <input
                            id="full_name"
                            name="full_name"
                            type="text"
                            value="{{ old('full_name') }}"
                            placeholder="Nhập họ và tên của bạn"
                            required
                            class="w-full rounded-xl bg-black/50 border {{ $errors->has('full_name') ? 'border-red-500' : 'border-white/15 focus:border-[#e6c15a]' }} px-4 py-3 text-base text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-[#e6c15a]/25 transition"
                        >
                        @error('full_name')
                            <p class="mt-1.5 text-xs font-medium text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-semibold text-zinc-200 mb-1.5">
                            Địa chỉ <span class="text-[#e6c15a]">*</span>
                        </label>
                        <input
                            id="address"
                            name="address"
                            type="text"
                            value="{{ old('address') }}"
                            placeholder="Nhập địa chỉ của bạn"
                            required
                            class="w-full rounded-xl bg-black/50 border {{ $errors->has('address') ? 'border-red-500' : 'border-white/15 focus:border-[#e6c15a]' }} px-4 py-3 text-base text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-[#e6c15a]/25 transition"
                        >
                        @error('address')
                            <p class="mt-1.5 text-xs font-medium text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <span class="block text-sm font-semibold text-zinc-200 mb-2">
                            Bạn là <span class="text-[#e6c15a]">*</span>
                        </span>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($customerTypes as $value => $label)
                                <label class="relative cursor-pointer">
                                    <input
                                        type="radio"
                                        name="customer_type"
                                        value="{{ $value }}"
                                        class="peer sr-only"
                                        {{ old('customer_type', 'new') === $value ? 'checked' : '' }}
                                    >
                                    <div class="rounded-xl border border-white/15 bg-black/40 px-4 py-3.5 text-sm font-semibold text-zinc-300 peer-checked:border-[#e6c15a] peer-checked:bg-[#a81c26]/25 peer-checked:text-[#f9e29c] transition text-center">
                                        {{ $label }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('customer_type')
                            <p class="mt-1.5 text-xs font-medium text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3.5 px-6 rounded-xl btn-gold-gradient font-extrabold text-base uppercase tracking-wide cursor-pointer mt-2"
                    >
                        Tham Gia Mở Lì Xì Ngay
                    </button>
                </form>

                <div class="mt-5 pt-4 border-t border-white/10 flex flex-wrap items-center justify-center gap-x-5 gap-y-1 text-xs text-zinc-400">
                    <span>✓ Không cần mật khẩu</span>
                    <span>✓ 100% có cơ hội nhận quà</span>
                    <span>✓ Mỗi SĐT mở 1 lần duy nhất</span>
                </div>
            </div>
        </div>
    </div>
@endsection

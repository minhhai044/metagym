@extends('layouts.app')

@section('title', 'META GYM - Xác Thực Quản Trị')

@section('content')
    <div class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-md rounded-3xl bg-white/95 p-7 sm:p-8 gold-border-glow">
            <div class="text-center mb-6">
                <span class="inline-block px-3 py-1 rounded-full bg-amber-50 border border-[#d4a537]/45 text-[#9a6b13] text-xs font-bold uppercase tracking-wider mb-3">
                    Khu Vực Quản Trị
                </span>
                <h1 class="text-2xl font-extrabold text-gold-gradient">Xác Thực SĐT Admin</h1>
                <p class="mt-2 text-sm text-stone-500">
                    Nhập số điện thoại Quản trị viên đã được cấu hình để truy cập trang quản lý lì xì META GYM.
                </p>
            </div>

            @if (session('error'))
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 text-center">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.verify') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="admin-phone" class="block text-sm font-semibold text-stone-800 mb-1.5">
                        Số điện thoại Quản trị viên
                    </label>
                    <input
                        id="admin-phone"
                        name="phone"
                        type="tel"
                        inputmode="numeric"
                        maxlength="10"
                        data-vn-phone
                        value="{{ old('phone') }}"
                        placeholder="09xxxxxxxx"
                        required
                        autofocus
                        class="w-full rounded-xl bg-[#faf8f5] border {{ $errors->has('phone') ? 'border-red-500' : 'border-stone-200 focus:border-[#d4a537]' }} px-4 py-3 text-base text-stone-900 placeholder-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#d4a537]/25 transition"
                    >
                    @error('phone')
                        <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-3 rounded-xl btn-crimson-gradient font-extrabold text-sm uppercase tracking-wide cursor-pointer">
                    Vào Trang Quản Trị
                </button>
            </form>

            <div class="mt-5 text-center">
                <a href="{{ route('home') }}" class="text-xs font-medium text-stone-500 hover:text-[#b91c28] transition">
                    &larr; Quay lại trang khách hàng
                </a>
            </div>
        </div>
    </div>
@endsection

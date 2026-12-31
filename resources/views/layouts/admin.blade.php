<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản Trị - META GYM Lì Xì')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f6f7f9] min-h-screen text-stone-900 antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 border-b border-stone-200/80 bg-white/95 backdrop-blur-md shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/meta-gym-logo.png') }}?v=2" alt="META GYM" class="h-10 w-auto object-contain">
                        <span class="hidden sm:inline-block px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-xs font-bold text-[#9a6b13] tracking-wide uppercase">Admin Portal</span>
                    </a>

                    <nav class="flex items-center gap-1 sm:gap-2">
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#b91c28] text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                            Tổng quan
                        </a>
                        <a href="{{ route('admin.rewards.index') }}"
                           class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition {{ request()->routeIs('admin.rewards.*') ? 'bg-[#b91c28] text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                            Cấu hình Lì xì
                        </a>
                        <a href="{{ route('admin.customers.index') }}"
                           class="px-3.5 py-2 rounded-xl text-xs sm:text-sm font-semibold transition {{ request()->routeIs('admin.customers.*') ? 'bg-[#b91c28] text-white shadow-sm' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900' }}">
                            Khách hàng &amp; Quà
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('home') }}" target="_blank"
                       class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-stone-200 bg-white text-xs font-semibold text-stone-600 hover:border-[#d4a537] hover:text-[#9a6b13] transition">
                        Trang khách hàng
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1.5 rounded-xl bg-stone-100 hover:bg-red-50 border border-stone-200 hover:border-red-200 text-xs font-semibold text-stone-700 hover:text-[#b91c28] transition cursor-pointer">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold mb-1">Vui lòng kiểm tra lại thông tin:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>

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
<body class="bg-[#0d0d11] min-h-screen text-zinc-100 antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 border-b border-[#e6c15a]/20 bg-[#141419]/95 backdrop-blur-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/meta-gym-logo.png') }}?v=2" alt="META GYM" class="h-10 w-auto object-contain drop-shadow-[0_2px_8px_rgba(230,193,90,0.28)]">
                        <span class="hidden sm:inline-block text-sm font-bold text-[#e6c15a] tracking-wide uppercase">Admin Portal</span>
                    </a>

                    <nav class="flex items-center gap-1 sm:gap-2">
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3 py-2 rounded-lg text-xs sm:text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#a81c26] text-[#f9e29c] shadow-sm' : 'text-zinc-300 hover:bg-white/5 hover:text-white' }}">
                            Tổng quan
                        </a>
                        <a href="{{ route('admin.rewards.index') }}"
                           class="px-3 py-2 rounded-lg text-xs sm:text-sm font-semibold transition {{ request()->routeIs('admin.rewards.*') ? 'bg-[#a81c26] text-[#f9e29c] shadow-sm' : 'text-zinc-300 hover:bg-white/5 hover:text-white' }}">
                            Cấu hình Lì xì
                        </a>
                        <a href="{{ route('admin.customers.index') }}"
                           class="px-3 py-2 rounded-lg text-xs sm:text-sm font-semibold transition {{ request()->routeIs('admin.customers.*') ? 'bg-[#a81c26] text-[#f9e29c] shadow-sm' : 'text-zinc-300 hover:bg-white/5 hover:text-white' }}">
                            Khách hàng &amp; Quà
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('home') }}" target="_blank"
                       class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-white/10 text-xs font-medium text-zinc-300 hover:border-[#e6c15a]/50 hover:text-[#f9e29c] transition">
                        Trang khách hàng
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1.5 rounded-lg bg-white/5 hover:bg-[#a81c26]/30 border border-white/10 hover:border-[#a81c26] text-xs font-semibold text-zinc-200 transition cursor-pointer">
                            Đăng xuất
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-500/35 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm text-red-200">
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

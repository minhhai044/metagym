<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'META GYM - Mở Lì Xì May Mắn')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-meta-festive min-h-screen text-[#1e1b18] antialiased selection:bg-[#b91c28] selection:text-white">
    <div class="relative min-h-screen flex flex-col">
        <header class="w-full border-b border-[#e8dfce] bg-white/85 backdrop-blur-md sticky top-0 z-30 shadow-[0_2px_12px_rgba(139,92,42,0.05)]">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 sm:h-20 flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/meta-gym-logo.png') }}?v=2" alt="META GYM" class="h-11 sm:h-13 w-auto object-contain drop-shadow-[0_2px_6px_rgba(180,130,30,0.2)] group-hover:scale-[1.03] transition">
                    <div class="hidden sm:block">
                        <p class="text-xs uppercase tracking-[0.2em] text-[#b91c28] font-bold">Chương trình tri ân</p>
                        <p class="text-sm font-bold text-[#1e1b18] leading-tight">Mở Lì Xì May Mắn</p>
                    </div>
                </a>

                <div class="flex items-center gap-2 sm:gap-3">
                    @yield('header-actions')
                </div>
            </div>
        </header>

        <main class="flex-1 flex flex-col">
            @yield('content')
        </main>

        <footer class="border-t border-[#e8dfce] bg-white/70 py-5 text-center text-xs text-stone-500">
            <div class="max-w-5xl mx-auto px-4">
                <p>&copy; {{ date('Y') }} <span class="text-[#b91c28] font-bold">META GYM</span>. Chúc quý hội viên sức khỏe &amp; bứt phá mọi giới hạn!</p>
            </div>
        </footer>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'DompetKito')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-[#3B2314] antialiased selection:bg-[#5C3419] selection:text-white"
      style="margin: 0; background-color: #2A170B;">

    {{-- Kontainer Layar HP --}}
    <div style="min-height: 100vh; max-width: 448px; margin: 0 auto; position: relative; overflow-x: hidden; background-color: #FBF9F6; background-image: linear-gradient(rgba(251, 249, 246, 0.45), rgba(251, 249, 246, 0.55)), url('{{ asset('images/wallet-login.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; box-shadow: 0 0 60px rgba(0,0,0,0.45); display: flex; flex-direction: column;">

        {{-- Area Konten Utama --}}
        <main class="flex-1 pb-24 relative z-10">
            @yield('content')
        </main>

        {{-- Navigasi Bawah (Bottom Navigation Bar) --}}
        <nav class="fixed bottom-0 left-0 right-0 z-50 max-w-md mx-auto bg-white border-t border-[#EADFD3] px-2 pt-2 pb-3 shadow-[0_-4px_20px_rgba(92,52,25,0.06)]">
            <div class="grid grid-cols-4 gap-1">
                {{-- Menu 1: Beranda --}}
                <a href="{{ route('dashboard') }}?mode=mobile"
                   class="flex flex-col items-center justify-center py-1.5 rounded-2xl transition {{ request()->routeIs('dashboard') ? 'text-[#5C3419]' : 'text-[#A08B7B] hover:text-[#5C3419]' }}">
                    <div class="w-9 h-8 rounded-xl flex items-center justify-center mb-0.5 {{ request()->routeIs('dashboard') ? 'bg-[#F3E6D8]' : '' }}">
                        <svg class="w-5 h-5" fill="{{ request()->routeIs('dashboard') ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                    </div>
                    <span class="text-[11px] {{ request()->routeIs('dashboard') ? 'font-bold' : 'font-medium' }}">Beranda</span>
                </a>

                {{-- Menu 2: Transaksi --}}
                <a href="{{ Route::has('transaksi.index') ? route('transaksi.index') . '?mode=mobile' : '#' }}"
                   class="flex flex-col items-center justify-center py-1.5 rounded-2xl transition {{ request()->routeIs('transaksi.*') ? 'text-[#5C3419]' : 'text-[#A08B7B] hover:text-[#5C3419]' }}">
                    <div class="w-9 h-8 rounded-xl flex items-center justify-center mb-0.5 {{ request()->routeIs('transaksi.*') ? 'bg-[#F3E6D8]' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <span class="text-[11px] {{ request()->routeIs('transaksi.*') ? 'font-bold' : 'font-medium' }}">Transaksi</span>
                </a>

                {{-- Menu 3: Kantong --}}
                <a href="{{ Route::has('kantong.index') ? route('kantong.index') . '?mode=mobile' : '#' }}"
                   class="flex flex-col items-center justify-center py-1.5 rounded-2xl transition {{ request()->routeIs('kantong.*') ? 'text-[#5C3419]' : 'text-[#A08B7B] hover:text-[#5C3419]' }}">
                    <div class="w-9 h-8 rounded-xl flex items-center justify-center mb-0.5 {{ request()->routeIs('kantong.*') ? 'bg-[#F3E6D8]' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <span class="text-[11px] {{ request()->routeIs('kantong.*') ? 'font-bold' : 'font-medium' }}">Kantong</span>
                </a>

                {{-- Menu 4: Akun --}}
                <a href="{{ route('profile.edit') }}?mode=mobile"
                   class="flex flex-col items-center justify-center py-1.5 rounded-2xl transition {{ request()->routeIs('profile.*') ? 'text-[#5C3419]' : 'text-[#A08B7B] hover:text-[#5C3419]' }}">
                    <div class="w-9 h-8 rounded-xl flex items-center justify-center mb-0.5 {{ request()->routeIs('profile.*') ? 'bg-[#F3E6D8]' : '' }}">
                        <svg class="w-5 h-5" fill="{{ request()->routeIs('profile.*') ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span class="text-[11px] {{ request()->routeIs('profile.*') ? 'font-bold' : 'font-medium' }}">Akun</span>
                </a>
            </div>
        </nav>

    </div>

</body>
</html>
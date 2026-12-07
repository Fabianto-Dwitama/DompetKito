<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Beranda - DompetKito</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-[#3B2314] antialiased selection:bg-[#5C3419] selection:text-white"
      style="margin: 0; background-color: #2A170B;">

    {{-- Kontainer Layar HP --}}
    <div style="min-height: 100vh; max-width: 448px; margin: 0 auto; position: relative; overflow-x: hidden; background-color: #FBF9F6; background-image: linear-gradient(rgba(251, 249, 246, 0.45), rgba(251, 249, 246, 0.55)), url('{{ asset('images/wallet-login.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; box-shadow: 0 0 60px rgba(0,0,0,0.45); display: flex; flex-direction: column; padding-bottom: 96px;">

        {{-- Header Cokelat Espresso --}}
        <header class="bg-[#5C3419] text-white pt-6 pb-16 px-5 rounded-b-[32px] relative z-10">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-dompetkito.jpeg') }}"
                         alt="Logo DompetKito"
                         class="w-9 h-9 rounded-xl object-cover bg-[#FBF9F6] p-0.5 shadow-sm shrink-0">
                    <div>
                        <span class="text-lg font-extrabold tracking-tight text-white block leading-tight">
                            Dompet<span class="text-[#DFB88F]">Kito</span>
                        </span>
                        <p class="text-[11px] text-[#E4D1BE]">Halo, {{ Auth::user()->name ?? 'Pengguna' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('laporan.index') }}?mode=mobile"
                       class="inline-flex items-center gap-1.5 bg-[#764626] hover:bg-[#8A5430] text-[#F3E6D8] px-3 py-1.5 rounded-full text-xs font-semibold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                        </svg>
                        <span>Laporan</span>
                    </a>

                    <a href="{{ route('profile.edit') }}?mode=mobile"
                       class="w-9 h-9 rounded-full bg-[#DFB88F] text-[#3B2314] flex items-center justify-center text-xs font-extrabold shadow-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </a>
                </div>
            </div>

            {{-- Deretan Pintasan Kantong Dana --}}
            <div class="flex items-center gap-3 overflow-x-auto pb-1">
                <a href="{{ route('kantong.index') }}?mode=mobile" class="flex flex-col items-center shrink-0">
                    <div class="w-13 h-13 p-3 rounded-2xl bg-[#764626] border border-[#9E6B4B] flex items-center justify-center shadow-inner">
                        <svg class="w-6 h-6 text-[#F3E6D8]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold mt-1.5 text-[#F3E6D8]">Semua ({{ $kantongs->count() }})</span>
                </a>

                @foreach($kantongs->take(4) as $k)
                    <a href="{{ route('kantong.index') }}?mode=mobile" class="flex flex-col items-center shrink-0 opacity-90 hover:opacity-100">
                        <div class="w-13 h-13 p-2.5 rounded-2xl bg-[#6B3E20]/80 border border-[#8A5430]/50 flex items-center justify-center font-extrabold text-sm text-[#DFB88F]">
                            <x-smart-icon :name="$k->nama" type="kantong" class="w-5 h-5" />
                        </div>
                        <span class="text-[10px] font-medium mt-1.5 text-[#E4D1BE] max-w-[60px] truncate">{{ $k->nama }}</span>
                    </a>
                @endforeach

                <a href="{{ route('kantong.index') }}?mode=mobile" class="flex flex-col items-center shrink-0 opacity-85 hover:opacity-100">
                    <div class="w-13 h-13 p-3 rounded-2xl bg-[#6B3E20]/50 border border-dashed border-[#A67856] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#F3E6D8]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-medium mt-1.5 text-[#E4D1BE]">Tambah</span>
                </a>
            </div>
        </header>

        {{-- Konten Utama --}}
        <main class="px-4 -mt-8 space-y-5 flex-1 relative z-10">

            {{-- Kartu Ringkasan Saldo & Arus Kas Bulan Ini --}}
            <div class="bg-white rounded-3xl p-5 shadow-[0_6px_24px_rgba(92,52,25,0.08)] border border-[#EFE6DC]">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#8C7564]">
                            Periode {{ now()->translatedFormat('F Y') }}
                        </span>
                    </div>
                    <button type="button" onclick="toggleSaldo()"
                        class="p-2 rounded-xl bg-[#FBF9F6] text-[#5C3419] hover:bg-[#F3E6D8] border border-[#EFE6DC] transition"
                        title="Sembunyikan/Tampilkan Saldo">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>

                {{-- Total Saldo Utama --}}
                <div class="pb-4 mb-4 border-b border-[#F3ECE2]">
                    <p class="text-xs text-[#8C7564] font-medium">Total Semua Saldo</p>
                    <p class="saldo-text text-2xl font-extrabold text-[#3B2314] mt-0.5 tracking-tight"
                       data-original="Rp {{ number_format($totalSaldo, 0, ',', '.') }}">
                        Rp {{ number_format($totalSaldo, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Pemasukan & Pengeluaran Bulan Ini --}}
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-2xl bg-emerald-50 border border-emerald-100">
                        <div class="text-[11px] font-semibold text-emerald-700">
                            <span>Pemasukan</span>
                        </div>
                        <p class="saldo-text text-sm font-extrabold text-emerald-700 mt-1 truncate"
                           data-original="+Rp {{ number_format($totalPemasukan, 0, ',', '.') }}">
                            +Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="p-3 rounded-2xl bg-rose-50 border border-rose-100">
                        <div class="text-[11px] font-semibold text-rose-700">
                            <span>Pengeluaran</span>
                        </div>
                        <p class="saldo-text text-sm font-extrabold text-rose-700 mt-1 truncate"
                           data-original="-Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}">
                            -Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Aksi Cepat (Catat Transaksi, Laporan Grafik, Kategori) --}}
            <div class="grid grid-cols-3 gap-2.5">
                <a href="{{ route('transaksi.index') }}?mode=mobile"
                   class="bg-white rounded-2xl p-3.5 border border-[#EFE6DC] shadow-sm flex flex-col items-center text-center hover:bg-[#F5ECE2]/70 transition">
                    <div class="w-10 h-10 rounded-xl bg-[#5C3419] text-white flex items-center justify-center mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#3B2314]">Catat</span>
                </a>

                <a href="{{ route('laporan.index') }}?mode=mobile"
                   class="bg-white rounded-2xl p-3.5 border border-[#EFE6DC] shadow-sm flex flex-col items-center text-center hover:bg-[#F5ECE2]/70 transition">
                    <div class="w-10 h-10 rounded-xl bg-[#F3E6D8] text-[#5C3419] flex items-center justify-center mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#3B2314]">Grafik</span>
                </a>

                <a href="{{ route('kategori.index') }}?mode=mobile"
                   class="bg-white rounded-2xl p-3.5 border border-[#EFE6DC] shadow-sm flex flex-col items-center text-center hover:bg-[#F5ECE2]/70 transition">
                    <div class="w-10 h-10 rounded-xl bg-[#F3E6D8] text-[#5C3419] flex items-center justify-center mb-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#3B2314]">Kategori</span>
                </a>
            </div>

            {{-- Ringkasan Kantong Saya --}}
            <div>
                <div class="flex items-center justify-between mb-2.5 px-1">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#5C3419]">Kantong Dana</h2>
                    <a href="{{ route('kantong.index') }}?mode=mobile" class="text-xs font-bold text-[#5C3419] hover:underline">
                        Kelola
                    </a>
                </div>

                @if($kantongs->isEmpty())
                    <div class="bg-white rounded-2xl p-4 border border-[#EFE6DC] flex items-center justify-between">
                        <p class="text-xs text-[#8C7564]">Belum ada kantong dana.</p>
                        <a href="{{ route('kantong.index') }}?mode=mobile" class="text-xs font-bold text-[#5C3419]">+ Buat Kantong</a>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2.5">
                        @foreach($kantongs->take(4) as $k)
                            <div class="bg-white rounded-2xl p-3.5 border border-[#EFE6DC] shadow-[0_2px_10px_rgba(92,52,25,0.06)]">
                                <div class="flex items-center gap-2 mb-1.5">
                                    <span class="w-8 h-8 rounded-xl bg-[#F5ECE2] text-[#5C3419] flex items-center justify-center text-xs font-extrabold shrink-0 overflow-hidden">
                                        <x-smart-icon :name="$k->nama" type="kantong" class="w-4 h-4" />
                                    </span>
                                    <p class="text-xs font-bold text-[#3B2314] truncate">{{ $k->nama }}</p>
                                </div>
                                <p class="saldo-text text-sm font-extrabold text-[#5C3419] truncate"
                                   data-original="Rp {{ number_format($k->saldo, 0, ',', '.') }}">
                                    Rp {{ number_format($k->saldo, 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Transaksi Terbaru --}}
            <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.08)] border border-[#EFE6DC]">
                <div class="flex items-center justify-between pb-3 border-b border-[#F3ECE2]">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C7564]">Transaksi Terbaru</h2>
                    <a href="{{ route('transaksi.index') }}?mode=mobile" class="text-xs font-bold text-[#5C3419] hover:underline">
                        Lihat Semua
                    </a>
                </div>

                <div class="divide-y divide-[#F6F0E8]">
                    @forelse($transaksiTerbaru as $t)
                        @php $isMasuk = $t->jenis === 'pemasukan'; @endphp
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl {{ $isMasuk ? 'bg-emerald-50 text-emerald-600' : 'bg-[#F5ECE2] text-[#5C3419]' }} flex items-center justify-center shrink-0">
                                    <x-smart-icon :name="($t->kategori->nama ?? '') . ' ' . ($t->catatan ?? '')" type="kategori" class="w-5 h-5" />
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#3B2314] truncate">
                                        {{ $t->catatan ?: ($t->kategori->nama ?? 'Transaksi') }}
                                    </p>
                                    <p class="text-[11px] text-[#8C7564] truncate">
                                        {{ $t->tanggal_transaksi->format('d M Y') }} • {{ $t->kantong->nama ?? '-' }}
                                    </p>
                                </div>
                            </div>
                            <p class="text-xs font-extrabold {{ $isMasuk ? 'text-emerald-600' : 'text-rose-600' }} shrink-0">
                                {{ $isMasuk ? '+' : '-' }}Rp {{ number_format($t->nominal, 0, ',', '.') }}
                            </p>
                        </div>
                    @empty
                        <div class="py-6 text-center">
                            <p class="text-xs font-bold text-[#3B2314]">Belum ada transaksi tercatat</p>
                            <a href="{{ route('transaksi.index') }}?mode=mobile"
                               class="inline-block mt-2 px-4 py-1.5 rounded-xl bg-[#5C3419] text-white text-xs font-bold">
                                + Catat Transaksi Pertama
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

        </main>

        {{-- Bottom Navigation Bar --}}
        <nav style="position: fixed; bottom: 0; left: 0; right: 0; margin: 0 auto; width: 100%; max-width: 448px; box-sizing: border-box;"
             class="bg-white/95 backdrop-blur-md border-t border-[#EFE6DC] px-6 py-2.5 flex items-center justify-between z-30">
            <a href="{{ route('dashboard') }}?mode=mobile" class="flex flex-col items-center gap-1 text-[#5C3419]">
                <div class="p-1.5 rounded-xl bg-[#F3E6D8]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold">Beranda</span>
            </a>

            <a href="{{ route('transaksi.index') }}?mode=mobile" class="flex flex-col items-center gap-1 text-[#8C7564] hover:text-[#5C3419]">
                <div class="p-1.5 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-[10px] font-medium">Transaksi</span>
            </a>

            <a href="{{ route('kantong.index') }}?mode=mobile" class="flex flex-col items-center gap-1 text-[#8C7564] hover:text-[#5C3419]">
                <div class="p-1.5 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-medium">Kantong</span>
            </a>

            <a href="{{ route('profile.edit') }}?mode=mobile" class="flex flex-col items-center gap-1 text-[#8C7564] hover:text-[#5C3419]">
                <div class="p-1.5 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-medium">Akun</span>
            </a>
        </nav>

    </div>

    <script>
        let saldoHidden = false;
        function toggleSaldo() {
            saldoHidden = !saldoHidden;
            document.querySelectorAll('.saldo-text').forEach(el => {
                el.textContent = saldoHidden ? '••••••••' : el.getAttribute('data-original');
            });
        }
    </script>
</body>
</html>
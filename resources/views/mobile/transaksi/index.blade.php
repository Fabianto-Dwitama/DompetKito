<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Transaksi - DompetKito</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#EDE7DF] text-[#3B2314] antialiased selection:bg-[#5C3419] selection:text-white">

    @php
        $hasFilter = request()->filled('tanggal_mulai')
            || request()->filled('tanggal_selesai')
            || request()->filled('kantong_id')
            || request()->filled('kategori_id')
            || request()->filled('jenis');
    @endphp
<body class="min-h-screen text-[#3B2314] antialiased selection:bg-[#5C3419] selection:text-white"
      style="margin: 0; background-color: #2A170B;">

    <div style="min-height: 100vh; max-width: 448px; margin: 0 auto; position: relative; overflow-x: hidden; background-color: #FBF9F6; background-image: linear-gradient(rgba(251, 249, 246, 0.45), rgba(251, 249, 246, 0.55)), url('{{ asset('images/wallet-login.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; box-shadow: 0 0 60px rgba(0,0,0,0.45); display: flex; flex-direction: column; padding-bottom: 96px;">
    

        {{-- Header Cokelat Espresso --}}
        <div class="bg-[#5C3419] text-white px-5 pt-6 pb-16 rounded-b-[32px]">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h1 class="text-lg font-bold tracking-wide">Transaksi</h1>
                    <p class="text-[11px] text-[#E4D1BE]">Catat & pantau arus kas harianmu</p>
                </div>
                <button type="button" onclick="toggleFilterPanel()"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full {{ $hasFilter ? 'bg-[#DFB88F] text-[#3B2314] font-bold' : 'bg-[#764626] text-[#F3E6D8] font-medium' }} text-xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter {{ $hasFilter ? '• Aktif' : '' }}
                </button>
            </div>

            {{-- Ringkasan Pemasukan & Pengeluaran --}}
            <div class="grid grid-cols-2 gap-2.5">
                <div class="bg-[#6B3E20]/80 border border-[#8A5430]/60 rounded-2xl p-3.5">
                    <div class="flex items-center gap-1.5 text-[11px] text-[#E4D1BE]">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Pemasukan</span>
                    </div>
                    <p class="text-base font-extrabold text-emerald-300 mt-1 truncate">
                        +Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                    </p>
                </div>

                <div class="bg-[#6B3E20]/80 border border-[#8A5430]/60 rounded-2xl p-3.5">
                    <div class="flex items-center gap-1.5 text-[11px] text-[#E4D1BE]">
                        <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                        <span>Pengeluaran</span>
                    </div>
                    <p class="text-base font-extrabold text-rose-300 mt-1 truncate">
                        -Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Konten Utama --}}
        <div class="px-4 -mt-8 space-y-5 flex-1">

            {{-- Notifikasi Sukses / Error --}}
            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-[#EEF6EE] border border-[#C6E0C6] text-xs text-[#2D6A32] font-medium flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium flex items-center gap-2 shadow-sm">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Panel Filter Riwayat (Collapsible) --}}
            <div id="filterPanel" class="{{ $hasFilter ? '' : 'hidden' }} bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.06)] border border-[#EFE6DC]">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C7564]">Filter Riwayat</h2>
                    @if($hasFilter)
                        <a href="{{ route('transaksi.index') }}?mode=mobile" class="text-[11px] font-bold text-rose-600 hover:underline">
                            Reset Filter
                        </a>
                    @endif
                </div>

                <form method="GET" action="{{ route('transaksi.index') }}" class="space-y-3">
                    <input type="hidden" name="mode" value="mobile">

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#6E5340] mb-1">Dari Tanggal</label>
                            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                                class="w-full px-3 py-2 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:border-[#5C3419] outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#6E5340] mb-1">Sampai Tanggal</label>
                            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                                class="w-full px-3 py-2 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:border-[#5C3419] outline-none">
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <select name="kantong_id"
                            class="w-full px-2.5 py-2 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:border-[#5C3419] outline-none">
                            <option value="">Kantong</option>
                            @foreach($kantongs as $k)
                                <option value="{{ $k->id }}" {{ request('kantong_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                            @endforeach
                        </select>

                        <select name="kategori_id"
                            class="w-full px-2.5 py-2 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:border-[#5C3419] outline-none">
                            <option value="">Kategori</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                            @endforeach
                        </select>

                        <select name="jenis"
                            class="w-full px-2.5 py-2 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:border-[#5C3419] outline-none">
                            <option value="">Jenis</option>
                            <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>Masuk</option>
                            <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>Keluar</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full py-2.5 bg-[#5C3419] hover:bg-[#492812] text-white text-xs font-bold rounded-xl shadow-sm transition">
                        Terapkan Filter
                    </button>
                </form>
            </div>

            {{-- Form Tambah Transaksi Baru --}}
            <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.06)] border border-[#EFE6DC]">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C7564]">Catat Transaksi Baru</h2>
                    {{-- Pemilih Cepat Filter Kategori berdasarkan Jenis --}}
                    <div class="inline-flex bg-[#F3E6D8] p-0.5 rounded-xl text-[11px] font-bold">
                        <button type="button" id="btnFilterSemua" onclick="filterCreateKategori('semua')"
                            class="px-2.5 py-1 rounded-lg bg-[#5C3419] text-white transition">Semua</button>
                        <button type="button" id="btnFilterKeluar" onclick="filterCreateKategori('pengeluaran')"
                            class="px-2.5 py-1 rounded-lg text-[#6E5340] transition">Keluar</button>
                        <button type="button" id="btnFilterMasuk" onclick="filterCreateKategori('pemasukan')"
                            class="px-2.5 py-1 rounded-lg text-[#6E5340] transition">Masuk</button>
                    </div>
                </div>

                <form method="POST" action="{{ route('transaksi.store') }}" class="space-y-3">
                    @csrf

                    {{-- Input Nominal Besar --}}
                    <div>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-extrabold text-[#5C3419]">Rp</span>
                            <input type="number" name="nominal" value="{{ old('nominal') }}" placeholder="0" min="1" required
                                class="w-full pl-11 pr-4 py-3 text-lg font-extrabold bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                        </div>
                    </div>

                    {{-- Kantong & Kategori --}}
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-[#6E5340] mb-1">Kantong Dana</label>
                            <select name="kantong_id" required
                                class="w-full px-3 py-2.5 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                                <option value="">Pilih Kantong</option>
                                @foreach($kantongs as $k)
                                    <option value="{{ $k->id }}" {{ old('kantong_id') == $k->id ? 'selected' : '' }}>
                                        {{ $k->nama }} (Rp {{ number_format($k->saldo, 0, ',', '.') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-semibold text-[#6E5340] mb-1">Kategori</label>
                            <select id="createKategoriSelect" name="kategori_id" required
                                class="w-full px-3 py-2.5 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                                <option value="">Pilih Kategori</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}" data-jenis="{{ $kat->jenis }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                        [{{ $kat->jenis === 'pemasukan' ? 'Masuk' : 'Keluar' }}] {{ $kat->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Tanggal & Catatan --}}
                    <div class="grid grid-cols-5 gap-2.5">
                        <div class="col-span-2">
                            <label class="block text-[11px] font-semibold text-[#6E5340] mb-1">Tanggal</label>
                            <input type="date" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required
                                class="w-full px-2.5 py-2.5 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                        </div>

                        <div class="col-span-3">
                            <label class="block text-[11px] font-semibold text-[#6E5340] mb-1">Catatan (Opsional)</label>
                            <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Makan siang"
                                class="w-full px-3 py-2.5 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-3 bg-[#5C3419] hover:bg-[#492812] active:scale-[0.99] text-white text-xs font-bold rounded-2xl shadow-md transition">
                        + Simpan Transaksi
                    </button>
                </form>
            </div>

            {{-- Daftar Riwayat Transaksi --}}
            <div>
                <div class="flex items-center justify-between mb-2.5 px-1">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C7564]">
                        Riwayat Transaksi ({{ $transaksis->count() }})
                    </h2>
                </div>

                <div class="space-y-2.5">
                    @forelse($transaksis as $t)
                        @php
                            $isMasuk = $t->jenis === 'pemasukan';
                        @endphp
                        <div class="bg-white rounded-2xl p-3.5 border border-[#EFE6DC] shadow-[0_2px_12px_rgba(92,52,25,0.04)] flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl {{ $isMasuk ? 'bg-emerald-50 text-emerald-600' : 'bg-[#F5ECE2] text-[#5C3419]' }} flex items-center justify-center shrink-0">
                                    <x-smart-icon :name="($t->kategori->nama ?? '') . ' ' . ($t->catatan ?? '')" type="kategori" class="w-5 h-5" />
                                </div>

                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#3B2314] truncate">
                                        {{ $t->catatan ?: ($t->kategori->nama ?? 'Transaksi') }}
                                    </p>
                                    <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-[10px] text-[#8C7564]">
                                        <span>{{ $t->tanggal_transaksi->format('d M Y') }}</span>
                                        <span>•</span>
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-[#F5ECE2] text-[#5C3419] font-semibold">
                                            {{ $t->kantong->nama ?? '-' }}
                                        </span>
                                        <span class="px-1.5 py-0.5 rounded-md bg-[#FBF9F6] border border-[#EFE6DC] text-[#6E5340]">
                                            {{ $t->kategori->nama ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-col items-end gap-1.5 shrink-0">
                                <p class="text-xs font-extrabold {{ $isMasuk ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $isMasuk ? '+' : '-' }}Rp {{ number_format($t->nominal, 0, ',', '.') }}
                                </p>

                                <div class="flex items-center gap-1">
                                    <button type="button"
                                        onclick="openEditModal({{ $t->id }}, '{{ $t->tanggal_transaksi->format('Y-m-d') }}', {{ $t->kantong_id }}, {{ $t->kategori_id }}, {{ (int) $t->nominal }}, '{{ addslashes($t->catatan ?? '') }}')"
                                        class="p-1.5 rounded-lg bg-[#FBF9F6] hover:bg-[#F3E6D8] text-[#5C3419] border border-[#E5D9CC] transition"
                                        title="Edit Transaksi">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </button>

                                    <form method="POST" action="{{ route('transaksi.destroy', $t->id) }}" onsubmit="return confirm('Hapus transaksi ini? Saldo kantong akan disesuaikan kembali.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 transition"
                                            title="Hapus Transaksi">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-3xl p-8 border border-[#EFE6DC] text-center">
                            <div class="w-12 h-12 rounded-2xl bg-[#F5ECE2] text-[#8C7564] flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <p class="text-sm font-bold text-[#3B2314]">Belum ada riwayat transaksi</p>
                            <p class="text-xs text-[#8C7564] mt-1">Catat pemasukan atau pengeluaran pertamamu di formulir atas.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Bottom Navigation Bar --}}
        <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white/95 backdrop-blur-md border-t border-[#EFE6DC] px-6 py-2.5 flex items-center justify-between z-30">
            <a href="{{ route('dashboard') }}?mode=mobile" class="flex flex-col items-center gap-1 text-[#8C7564] hover:text-[#5C3419]">
                <div class="p-1.5 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <span class="text-[10px] font-medium">Beranda</span>
            </a>

            <a href="{{ route('transaksi.index') }}?mode=mobile" class="flex flex-col items-center gap-1 text-[#5C3419]">
                <div class="p-1.5 rounded-xl bg-[#F3E6D8]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold">Transaksi</span>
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

        {{-- Bottom Sheet Modal Edit Transaksi --}}
        <div id="editModal" class="fixed inset-0 z-50 hidden">
            <div onclick="closeEditModal()" class="absolute inset-0 bg-black/40 backdrop-blur-[1px]"></div>
            <div class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white rounded-t-3xl p-6 shadow-2xl border-t border-[#EFE6DC]">
                <div class="w-10 h-1 bg-[#E5D9CC] rounded-full mx-auto mb-4"></div>
                <h3 class="text-base font-bold text-[#3B2314] mb-4">Edit Transaksi</h3>
                <form id="editForm" method="POST" class="space-y-3.5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-[#5C3419] mb-1">Nominal (Rp)</label>
                        <input type="number" id="editNominal" name="nominal" min="1" required
                            class="w-full px-4 py-3 text-base font-bold bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-semibold text-[#5C3419] mb-1">Kantong Dana</label>
                            <select id="editKantong" name="kantong_id" required
                                class="w-full px-3 py-2.5 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                                @foreach($kantongs as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#5C3419] mb-1">Kategori</label>
                            <select id="editKategori" name="kategori_id" required
                                class="w-full px-3 py-2.5 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">[{{ ucfirst($kat->jenis) }}] {{ $kat->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-5 gap-2.5">
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold text-[#5C3419] mb-1">Tanggal</label>
                            <input type="date" id="editTanggal" name="tanggal_transaksi" required
                                class="w-full px-2.5 py-2.5 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                        </div>

                        <div class="col-span-3">
                            <label class="block text-xs font-semibold text-[#5C3419] mb-1">Catatan</label>
                            <input type="text" id="editCatatan" name="catatan" placeholder="Catatan"
                                class="w-full px-3 py-2.5 text-xs bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                        </div>
                    </div>

                    <div class="flex gap-2.5 pt-2">
                        <button type="button" onclick="closeEditModal()"
                            class="flex-1 py-3 rounded-2xl bg-[#F5ECE2] text-[#5C3419] text-xs font-bold">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 py-3 rounded-2xl bg-[#5C3419] text-white text-xs font-bold shadow-md">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function toggleFilterPanel() {
            document.getElementById('filterPanel').classList.toggle('hidden');
        }

        function filterCreateKategori(jenis) {
            const btns = {
                semua: document.getElementById('btnFilterSemua'),
                pengeluaran: document.getElementById('btnFilterKeluar'),
                pemasukan: document.getElementById('btnFilterMasuk'),
            };

            Object.entries(btns).forEach(([key, btn]) => {
                if (key === jenis) {
                    btn.className = 'px-2.5 py-1 rounded-lg bg-[#5C3419] text-white transition';
                } else {
                    btn.className = 'px-2.5 py-1 rounded-lg text-[#6E5340] transition';
                }
            });

            const select = document.getElementById('createKategoriSelect');
            Array.from(select.options).forEach(opt => {
                if (!opt.value) return;
                const optJenis = opt.getAttribute('data-jenis');
                opt.hidden = (jenis !== 'semua' && optJenis !== jenis);
            });

            if (select.selectedOptions[0]?.hidden) {
                select.value = '';
            }
        }

        function openEditModal(id, tanggal, kantongId, kategoriId, nominal, catatan) {
            const form = document.getElementById('editForm');
            form.action = `/transaksi/${id}`;
            document.getElementById('editTanggal').value = tanggal;
            document.getElementById('editKantong').value = kantongId;
            document.getElementById('editKategori').value = kategoriId;
            document.getElementById('editNominal').value = nominal;
            document.getElementById('editCatatan').value = catatan;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</body>
{{-- Background Ilustrasi Dompet Full Layar --}}
</html>
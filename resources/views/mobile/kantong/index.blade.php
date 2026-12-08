<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Kelola Kantong - DompetKito</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen text-[#3B2314] antialiased selection:bg-[#5C3419] selection:text-white"
      style="margin: 0; background-color: #2A170B;">

    <div style="min-height: 100vh; max-width: 448px; margin: 0 auto; position: relative; overflow-x: hidden; background-color: #FBF9F6; background-image: linear-gradient(rgba(251, 249, 246, 0.45), rgba(251, 249, 246, 0.55)), url('{{ asset('images/wallet-login.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; box-shadow: 0 0 60px rgba(0,0,0,0.45); display: flex; flex-direction: column; padding-bottom: 96px;">

        {{-- Header Cokelat Espresso --}}
        <div class="bg-[#5C3419] text-white px-5 pt-6 pb-16 rounded-b-[32px] relative z-10">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-lg font-bold tracking-wide">Kantong Dana</h1>
                    <p class="text-[11px] text-[#E4D1BE]">Kelola pos penyimpanan uangmu</p>
                </div>
                <a href="{{ route('kategori.index') }}?mode=mobile"
                   class="px-3.5 py-1.5 rounded-full bg-[#764626] hover:bg-[#8A5430] text-[#F3E6D8] text-xs font-semibold transition">
                    Kategori
                </a>
            </div>

            <div class="bg-[#6B3E20]/80 border border-[#8A5430]/60 rounded-2xl p-4">
                <p class="text-[11px] text-[#E4D1BE]">Total Semua Saldo</p>
                <p class="text-2xl font-extrabold text-white mt-0.5">
                    Rp {{ number_format($totalSaldo, 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Konten Utama --}}
        <div class="px-4 -mt-8 space-y-5 flex-1 relative z-10">

            @if(session('success'))
                <div class="p-3.5 rounded-2xl bg-[#EEF6EE] border border-[#C6E0C6] text-xs text-[#2D6A32] font-medium shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium shadow-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Form Tambah Kantong Baru --}}
            <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.06)] border border-[#EFE6DC]">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C7564] mb-3">Tambah Kantong Baru</h2>
                <form method="POST" action="{{ route('kantong.store') }}" class="space-y-3">
                    @csrf
                    <input type="text" name="nama" placeholder="Nama kantong (misal: Tunai, BCA, Tabungan)" required
                        class="w-full px-3.5 py-2.5 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">

                    <div class="flex gap-2">
                        <input type="number" name="saldo" placeholder="Saldo awal (opsional)" min="0"
                            class="flex-1 px-3.5 py-2.5 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                        <button type="submit"
                            class="px-5 py-2.5 bg-[#5C3419] hover:bg-[#492812] text-white text-xs font-bold rounded-xl shadow-sm transition shrink-0">
                            + Tambah
                        </button>
                    </div>
                </form>
            </div>

            {{-- Daftar Kantong Saya --}}
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#5C3419] mb-2.5 px-1">
                    Daftar Kantong Saya ({{ $kantongs->count() }})
                </h2>

                <div class="space-y-2.5">
                    @forelse($kantongs as $kantong)
                        <div class="bg-white rounded-2xl p-3.5 border border-[#EFE6DC] shadow-[0_2px_12px_rgba(92,52,25,0.06)] flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-[#F5ECE2] text-[#5C3419] flex items-center justify-center shrink-0">
                                    <x-smart-icon :name="$kantong->nama" type="kantong" class="w-5 h-5" />
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#3B2314] truncate">{{ $kantong->nama }}</p>
                                    <p class="text-xs font-extrabold text-[#5C3419] mt-0.5">
                                        Rp {{ number_format($kantong->saldo, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button"
                                    onclick="openEditModal({{ $kantong->id }}, '{{ addslashes($kantong->nama) }}', {{ (int) $kantong->saldo }})"
                                    class="p-2 rounded-xl bg-[#FBF9F6] hover:bg-[#F3E6D8] text-[#5C3419] border border-[#E5D9CC] transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                </button>

                                <form method="POST" action="{{ route('kantong.destroy', $kantong->id) }}" onsubmit="return confirm('Hapus kantong {{ addslashes($kantong->nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-3xl p-8 border border-[#EFE6DC] text-center">
                            <p class="text-sm font-bold text-[#3B2314]">Belum ada kantong dana</p>
                            <p class="text-xs text-[#8C7564] mt-1">Tambahkan kantong seperti Dompet Tunai, Rekening Bank, atau E-Wallet.</p>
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

            <a href="{{ route('transaksi.index') }}?mode=mobile" class="flex flex-col items-center gap-1 text-[#8C7564] hover:text-[#5C3419]">
                <div class="p-1.5 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <span class="text-[10px] font-medium">Transaksi</span>
            </a>

            <a href="{{ route('kantong.index') }}?mode=mobile" class="flex flex-col items-center gap-1 text-[#5C3419]">
                <div class="p-1.5 rounded-xl bg-[#F3E6D8]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                </div>
                <span class="text-[10px] font-bold">Kantong</span>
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

        {{-- Bottom Sheet Modal Edit Kantong --}}
        <div id="editModal" class="fixed inset-0 z-50 hidden">
            <div onclick="closeEditModal()" class="absolute inset-0 bg-black/40 backdrop-blur-[1px]"></div>
            <div class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white rounded-t-3xl p-6 shadow-2xl border-t border-[#EFE6DC]">
                <div class="w-10 h-1 bg-[#E5D9CC] rounded-full mx-auto mb-4"></div>
                <h3 class="text-base font-bold text-[#3B2314] mb-4">Edit Kantong</h3>
                <form id="editForm" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-[#5C3419] mb-1.5">Nama Kantong</label>
                        <input type="text" id="editNama" name="nama" required
                            class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#5C3419] mb-1.5">Saldo (Rp)</label>
                        <input type="number" id="editSaldo" name="saldo" min="0" required
                            class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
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
        function openEditModal(id, nama, saldo) {
            const form = document.getElementById('editForm');
            form.action = `/kantong/${id}`;
            document.getElementById('editNama').value = nama;
            document.getElementById('editSaldo').value = saldo;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</body>
</html>
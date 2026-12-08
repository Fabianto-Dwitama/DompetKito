<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Kelola Kategori - DompetKito</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#EDE7DF] text-[#3B2314] antialiased selection:bg-[#5C3419] selection:text-white">

    <div class="min-h-screen max-w-md mx-auto bg-[#FBF9F6] shadow-xl flex flex-col pb-24 relative">

        {{-- Header Cokelat Espresso --}}
        <div class="bg-[#5C3419] text-white px-5 pt-6 pb-14 rounded-b-[32px]">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="{{ route('kantong.index') }}?mode=mobile"
                       class="w-9 h-9 rounded-xl bg-[#764626] hover:bg-[#8A5430] flex items-center justify-center text-[#F3E6D8] transition"
                       title="Kembali ke Kantong">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-lg font-bold tracking-wide">Kategori Transaksi</h1>
                        <p class="text-[11px] text-[#E4D1BE]">Atur pos pemasukan & pengeluaran</p>
                    </div>
                </div>

                <a href="{{ route('kantong.index') }}?mode=mobile"
                   class="px-3 py-1.5 rounded-full bg-[#764626] hover:bg-[#8A5430] text-[#F3E6D8] text-xs font-medium transition">
                    Kantong
                </a>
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

            {{-- Form Tambah Kategori Baru --}}
            <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.06)] border border-[#EFE6DC]">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C7564] mb-3">Tambah Kategori Baru</h2>
                <form method="POST" action="{{ route('kategori.store') }}" class="space-y-3">
                    @csrf
                    <input type="text" name="nama" placeholder="Nama kategori (misal: Makan, Gaji, Transport)" required
                        class="w-full px-3.5 py-2.5 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">

                    <div class="flex gap-2">
                        <select name="jenis" required
                            class="flex-1 px-3.5 py-2.5 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none transition">
                            <option value="pengeluaran">Pengeluaran</option>
                            <option value="pemasukan">Pemasukan</option>
                        </select>

                        <button type="submit"
                            class="px-5 py-2.5 bg-[#5C3419] hover:bg-[#492812] active:scale-[0.98] text-white text-xs font-bold rounded-xl shadow-sm transition shrink-0">
                            + Tambah
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tab Switcher Pengeluaran vs Pemasukan --}}
            <div class="bg-[#F3E6D8] p-1 rounded-2xl grid grid-cols-2 gap-1">
                <button type="button" id="tabPengeluaran" onclick="switchTab('pengeluaran')"
                    class="py-2 rounded-xl text-xs font-bold bg-[#5C3419] text-white shadow-sm transition">
                    Pengeluaran ({{ $kategoriPengeluaran->count() }})
                </button>
                <button type="button" id="tabPemasukan" onclick="switchTab('pemasukan')"
                    class="py-2 rounded-xl text-xs font-bold text-[#6E5340] hover:text-[#3B2314] transition">
                    Pemasukan ({{ $kategoriPemasukan->count() }})
                </button>
            </div>

            {{-- Daftar Kategori Pengeluaran --}}
            <div id="panelPengeluaran" class="space-y-2.5">
                @forelse($kategoriPengeluaran as $kat)
                    <div class="bg-white rounded-2xl p-3.5 border border-[#EFE6DC] shadow-[0_2px_12px_rgba(92,52,25,0.04)] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#3B2314] truncate">{{ $kat->nama }}</p>
                                <span class="inline-block text-[10px] font-semibold px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 mt-0.5">
                                    Pengeluaran
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button"
                                onclick="openEditModal({{ $kat->id }}, '{{ addslashes($kat->nama) }}', 'pengeluaran')"
                                class="p-2 rounded-xl bg-[#FBF9F6] hover:bg-[#F3E6D8] text-[#5C3419] border border-[#E5D9CC] transition"
                                title="Ubah Kategori">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </button>

                            <form method="POST" action="{{ route('kategori.destroy', $kat->id) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 transition"
                                    title="Hapus Kategori">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl p-8 border border-[#EFE6DC] text-center">
                        <p class="text-sm font-bold text-[#3B2314]">Belum ada kategori pengeluaran</p>
                        <p class="text-xs text-[#8C7564] mt-1">Tambahkan kategori seperti Makan, Transportasi, atau Tagihan.</p>
                    </div>
                @endforelse
            </div>

            {{-- Daftar Kategori Pemasukan --}}
            <div id="panelPemasukan" class="space-y-2.5 hidden">
                @forelse($kategoriPemasukan as $kat)
                    <div class="bg-white rounded-2xl p-3.5 border border-[#EFE6DC] shadow-[0_2px_12px_rgba(92,52,25,0.04)] flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#3B2314] truncate">{{ $kat->nama }}</p>
                                <span class="inline-block text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 mt-0.5">
                                    Pemasukan
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button"
                                onclick="openEditModal({{ $kat->id }}, '{{ addslashes($kat->nama) }}', 'pemasukan')"
                                class="p-2 rounded-xl bg-[#FBF9F6] hover:bg-[#F3E6D8] text-[#5C3419] border border-[#E5D9CC] transition"
                                title="Ubah Kategori">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </button>

                            <form method="POST" action="{{ route('kategori.destroy', $kat->id) }}" onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 transition"
                                    title="Hapus Kategori">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-3xl p-8 border border-[#EFE6DC] text-center">
                        <p class="text-sm font-bold text-[#3B2314]">Belum ada kategori pemasukan</p>
                        <p class="text-xs text-[#8C7564] mt-1">Tambahkan kategori seperti Gaji, Uang Saku, atau Bonus.</p>
                    </div>
                @endforelse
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

        {{-- Bottom Sheet Modal Edit Kategori --}}
        <div id="editModal" class="fixed inset-0 z-50 hidden">
            <div onclick="closeEditModal()" class="absolute inset-0 bg-black/40 backdrop-blur-[1px]"></div>
            <div class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white rounded-t-3xl p-6 shadow-2xl border-t border-[#EFE6DC]">
                <div class="w-10 h-1 bg-[#E5D9CC] rounded-full mx-auto mb-4"></div>
                <h3 class="text-base font-bold text-[#3B2314] mb-4">Edit Kategori</h3>
                <form id="editForm" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-[#5C3419] mb-1.5">Nama Kategori</label>
                        <input type="text" id="editNama" name="nama" required
                            class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#5C3419] mb-1.5">Jenis Transaksi</label>
                        <select id="editJenis" name="jenis" required
                            class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] outline-none">
                            <option value="pengeluaran">Pengeluaran</option>
                            <option value="pemasukan">Pemasukan</option>
                        </select>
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
        function switchTab(tab) {
            const tabPengeluaran = document.getElementById('tabPengeluaran');
            const tabPemasukan = document.getElementById('tabPemasukan');
            const panelPengeluaran = document.getElementById('panelPengeluaran');
            const panelPemasukan = document.getElementById('panelPemasukan');

            if (tab === 'pengeluaran') {
                tabPengeluaran.className = 'py-2 rounded-xl text-xs font-bold bg-[#5C3419] text-white shadow-sm transition';
                tabPemasukan.className = 'py-2 rounded-xl text-xs font-bold text-[#6E5340] hover:text-[#3B2314] transition';
                panelPengeluaran.classList.remove('hidden');
                panelPemasukan.classList.add('hidden');
            } else {
                tabPemasukan.className = 'py-2 rounded-xl text-xs font-bold bg-[#5C3419] text-white shadow-sm transition';
                tabPengeluaran.className = 'py-2 rounded-xl text-xs font-bold text-[#6E5340] hover:text-[#3B2314] transition';
                panelPemasukan.classList.remove('hidden');
                panelPengeluaran.classList.add('hidden');
            }
        }

        function openEditModal(id, nama, jenis) {
            const form = document.getElementById('editForm');
            form.action = `/kategori/${id}`;
            document.getElementById('editNama').value = nama;
            document.getElementById('editJenis').value = jenis;
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</body>
</html>
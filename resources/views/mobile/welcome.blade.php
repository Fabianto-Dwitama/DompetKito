@extends('mobile.layouts.app')

@section('title', 'Beranda - DompetKito')

@section('content')
    {{-- Header Cokelat Espresso --}}
    <div class="bg-[#5C3419] text-white px-5 pt-6 pb-12">
        {{-- Baris Atas: Brand & Tombol Pintas (Laporan, Mode Laptop, Profil) --}}
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-[#DFB88F] text-[#3B2314] flex items-center justify-center font-extrabold text-sm shadow-sm">
                    D
                </div>
                <span class="text-base font-extrabold tracking-tight">Dompet<span class="text-[#DFB88F]">Kito</span></span>
            </div>

            <div class="flex items-center gap-1.5">
                {{-- Pintasan ke Laporan (Menyamai menu Laporan di Laptop) --}}
                <a href="{{ Route::has('laporan.index') ? route('laporan.index') . '?mode=mobile' : '#laporan-section' }}"
                   class="bg-[#F3E6D8] text-[#5C3419] px-2.5 py-1.5 rounded-full text-[11px] font-bold flex items-center gap-1 shadow-sm active:scale-95 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span>Laporan</span>
                </a>

                {{-- Pintasan Pindah ke Mode Laptop --}}
                <a href="{{ route('dashboard') }}?mode=desktop"
                   class="bg-[#734525] text-[#F3E6D8] px-2.5 py-1.5 rounded-full text-[11px] font-semibold active:scale-95 transition"
                   title="Pindah ke Mode Laptop">
                    💻 Laptop
                </a>
            </div>
        </div>

        {{-- Pilihan Cepat Kantong (Meniru gaya buku di referensi HP) --}}
        <div class="flex items-center gap-3.5 overflow-x-auto pb-1">
            <a href="{{ Route::has('kantong.index') ? route('kantong.index') . '?mode=mobile' : '#' }}"
               class="flex flex-col items-center shrink-0">
                <div class="w-14 h-14 rounded-2xl bg-[#754626] border border-[#A67856] flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-[#F3E6D8]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
                <span class="text-[11px] font-semibold mt-1.5 text-[#F3E6D8]">Semua</span>
            </a>

            <a href="{{ Route::has('kantong.index') ? route('kantong.index') . '?mode=mobile' : '#' }}"
               class="flex flex-col items-center shrink-0 opacity-85 hover:opacity-100">
                <div class="w-14 h-14 rounded-2xl bg-[#6B3E20] flex items-center justify-center">
                    <span class="text-lg">👛</span>
                </div>
                <span class="text-[11px] font-medium mt-1.5 text-[#DFB88F]">Harian</span>
            </a>

            <a href="{{ Route::has('kantong.index') ? route('kantong.index') . '?mode=mobile' : '#' }}"
               class="flex flex-col items-center shrink-0 opacity-85 hover:opacity-100">
                <div class="w-14 h-14 rounded-2xl bg-[#6B3E20] flex items-center justify-center">
                    <span class="text-lg">🏦</span>
                </div>
                <span class="text-[11px] font-medium mt-1.5 text-[#DFB88F]">Tabungan</span>
            </a>

            <a href="{{ Route::has('kantong.index') ? route('kantong.index') . '?mode=mobile' : '#' }}"
               class="flex flex-col items-center shrink-0 opacity-85 hover:opacity-100">
                <div class="w-14 h-14 rounded-2xl bg-[#6B3E20]/60 border border-dashed border-[#A67856] flex items-center justify-center">
                    <svg class="w-6 h-6 text-[#F3E6D8]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <span class="text-[11px] font-medium mt-1.5 text-[#DFB88F]">Tambah</span>
            </a>
        </div>
    </div>

    {{-- Kontainer Konten Melengkung --}}
    <div class="bg-[#FBF9F6] -mt-6 rounded-t-[28px] px-4 pt-5 space-y-5">

        {{-- Kartu Ringkasan Saldo & Periode --}}
        <div class="bg-white rounded-3xl p-5 shadow-[0_6px_24px_rgba(92,52,25,0.06)] border border-[#EADFD3]">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3 text-sm font-bold text-[#3B2314]">
                    <button type="button" class="p-1 rounded-lg hover:bg-[#FBF9F6] text-[#8C6D58]"><</button>
                    <span>12 / 2026</span>
                    <button type="button" class="p-1 rounded-lg hover:bg-[#FBF9F6] text-[#8C6D58]">></button>
                </div>

                <button type="button" onclick="toggleSaldo()" class="p-2 rounded-xl bg-[#FBF9F6] text-[#5C3419] hover:bg-[#F3E6D8] transition" title="Sembunyikan Saldo">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>

            {{-- Total, Pemasukan, Pengeluaran --}}
            <div class="grid grid-cols-3 gap-2 text-center py-2 border-b border-[#F3ECE2]">
                <div>
                    <p class="saldo-text text-sm font-extrabold text-[#3B2314]">Rp 1.450.000</p>
                    <p class="text-[11px] text-[#8C6D58] mt-0.5">Total Saldo</p>
                </div>
                <div>
                    <p class="saldo-text text-sm font-extrabold text-emerald-600">Rp 2.500.000</p>
                    <p class="text-[11px] text-[#8C6D58] mt-0.5">Pemasukan</p>
                </div>
                <div>
                    <p class="saldo-text text-sm font-extrabold text-rose-600">Rp 1.050.000</p>
                    <p class="text-[11px] text-[#8C6D58] mt-0.5">Pengeluaran</p>
                </div>
            </div>

            {{-- Filter Periode --}}
            <div class="mt-4 flex justify-center">
                <div class="inline-flex bg-[#F3E6D8] p-1 rounded-xl text-xs font-semibold">
                    <button type="button" onclick="setPeriod(this)" class="period-btn px-3.5 py-1.5 rounded-lg text-[#7A543E] transition">Mingguan</button>
                    <button type="button" onclick="setPeriod(this)" class="period-btn px-3.5 py-1.5 rounded-lg bg-[#DFB88F] text-[#3B2314] font-bold shadow-sm transition">Bulanan</button>
                    <button type="button" onclick="setPeriod(this)" class="period-btn px-3.5 py-1.5 rounded-lg text-[#7A543E] transition">Tahunan</button>
                </div>
            </div>
        </div>

        {{-- Target Kantong (Savings Goals) --}}
        <div>
            <div class="flex items-center justify-between mb-3 px-1">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#6E4D38]">Target Kantong</h2>
                <a href="{{ Route::has('kantong.index') ? route('kantong.index') . '?mode=mobile' : '#' }}" class="text-xs font-semibold text-[#5C3419]">Lihat Semua</a>
            </div>
            <div class="grid grid-cols-3 gap-2.5">
                <div class="bg-white rounded-2xl p-3 shadow-sm border border-[#EADFD3]">
                    <div class="w-9 h-9 rounded-full bg-[#F3E6D8] flex items-center justify-center mb-2 text-base">🏦</div>
                    <p class="text-xs font-bold text-[#3B2314] truncate">Dana Darurat</p>
                    <div class="w-full bg-[#F0E5D8] rounded-full h-3.5 mt-2 overflow-hidden relative">
                        <div class="bg-[#DFB88F] h-full rounded-full" style="width: 65%"></div>
                        <span class="absolute inset-0 flex items-center justify-center text-[9px] font-bold text-[#3B2314]">65%</span>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-3 shadow-sm border border-[#EADFD3]">
                    <div class="w-9 h-9 rounded-full bg-[#F3E6D8] flex items-center justify-center mb-2 text-base">🎓</div>
                    <p class="text-xs font-bold text-[#3B2314] truncate">Kuliah & Lab</p>
                    <div class="w-full bg-[#F0E5D8] rounded-full h-3.5 mt-2 overflow-hidden relative">
                        <div class="bg-[#DFB88F] h-full rounded-full" style="width: 80%"></div>
                        <span class="absolute inset-0 flex items-center justify-center text-[9px] font-bold text-[#3B2314]">80%</span>
                    </div>
                </div>
                <div class="bg-white rounded-2xl p-3 shadow-sm border border-[#EADFD3]">
                    <div class="w-9 h-9 rounded-full bg-[#F3E6D8] flex items-center justify-center mb-2 text-base">🛵</div>
                    <p class="text-xs font-bold text-[#3B2314] truncate">Servis Motor</p>
                    <div class="w-full bg-[#F0E5D8] rounded-full h-3.5 mt-2 overflow-hidden relative">
                        <div class="bg-[#DFB88F] h-full rounded-full" style="width: 40%"></div>
                        <span class="absolute inset-0 flex items-center justify-center text-[9px] font-bold text-[#3B2314]">40%</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan Laporan Singkat --}}
        <div id="laporan-section" class="bg-white rounded-3xl p-4 shadow-sm border border-[#EADFD3] space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-[#3B2314]">Laporan Pengeluaran Bulan Ini</span>
                <a href="{{ Route::has('laporan.index') ? route('laporan.index') . '?mode=mobile' : '#' }}" class="text-[11px] font-bold text-[#5C3419] bg-[#F3E6D8] px-2.5 py-1 rounded-lg">Detail Laporan</a>
            </div>
            <div class="space-y-2.5">
                <div>
                    <div class="flex justify-between text-[11px] font-semibold mb-1">
                        <span>🍜 Makanan & Minuman</span>
                        <span>52% (Rp 550.000)</span>
                    </div>
                    <div class="w-full bg-[#F3E6D8] h-2 rounded-full overflow-hidden">
                        <div class="bg-[#5C3419] h-full rounded-full" style="width: 52%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-[11px] font-semibold mb-1">
                        <span>⛽ Transportasi</span>
                        <span>29% (Rp 300.000)</span>
                    </div>
                    <div class="w-full bg-[#F3E6D8] h-2 rounded-full overflow-hidden">
                        <div class="bg-[#DFB88F] h-full rounded-full" style="width: 29%"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Transaksi Terakhir --}}
        <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.05)] border border-[#EADFD3]">
            <div class="flex items-center justify-between pb-3 border-b border-[#F3ECE2]">
                <span class="text-xs font-bold text-[#3B2314]">Kam, 03/12</span>
                <span class="text-xs font-semibold text-[#8C6D58]">Pengeluaran: <strong class="text-[#3B2314]">Rp 65.000</strong></span>
            </div>

            <div class="divide-y divide-[#F6F0E8]">
                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#F3E6D8] flex items-center justify-center text-lg">🍜</div>
                        <div>
                            <p class="text-sm font-bold text-[#3B2314]">Makan Siang</p>
                            <p class="text-[11px] text-[#8C6D58]">Kantong Harian</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-rose-600">-Rp 25.000</p>
                        <p class="text-[10px] text-[#8C6D58]">Tunai</p>
                    </div>
                </div>

                <div class="py-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#F3E6D8] flex items-center justify-center text-lg">⛽</div>
                        <div>
                            <p class="text-sm font-bold text-[#3B2314]">Isi Bensin</p>
                            <p class="text-[11px] text-[#8C6D58]">Kantong Harian</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-rose-600">-Rp 40.000</p>
                        <p class="text-[10px] text-[#8C6D58]">QRIS</p>
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-lg">💰</div>
                        <div>
                            <p class="text-sm font-bold text-[#3B2314]">Uang Bulanan</p>
                            <p class="text-[11px] text-[#8C6D58]">Rekening Utama</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-emerald-600">+Rp 1.500.000</p>
                        <p class="text-[10px] text-[#8C6D58]">Transfer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol Melayang Catat Transaksi (FAB) --}}
    <button type="button" onclick="document.getElementById('modal-transaksi').classList.remove('hidden')"
            class="fixed bottom-20 right-5 sm:right-[calc(50%-205px)] p-3.5 rounded-2xl bg-[#5C3419] text-[#F3E6D8] shadow-lg hover:bg-[#472813] active:scale-95 transition z-40"
            title="Catat Transaksi">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
        </svg>
    </button>

    {{-- Modal Form Catat Transaksi (UI Preview) --}}
    <div id="modal-transaksi" class="hidden fixed inset-0 bg-black/50 z-50 flex items-end justify-center">
        <div class="w-full max-w-md bg-[#FBF9F6] rounded-t-3xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold text-[#3B2314]">Catat Transaksi Baru</h3>
                <button type="button" onclick="document.getElementById('modal-transaksi').classList.add('hidden')" class="text-[#8C6D58] font-bold text-xl">×</button>
            </div>
            <div class="grid grid-cols-2 gap-2 bg-[#EADFD3] p-1 rounded-xl text-xs font-bold">
                <button type="button" class="py-2 rounded-lg bg-[#5C3419] text-white">Pengeluaran</button>
                <button type="button" class="py-2 rounded-lg text-[#6E4D38]">Pemasukan</button>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="text-xs font-bold text-[#6E4D38]">Nominal (Rp)</label>
                    <input type="number" placeholder="0" class="w-full mt-1 px-3.5 py-2.5 rounded-xl bg-white border border-[#EADFD3] text-sm font-bold focus:outline-none">
                </div>
                <div>
                    <label class="text-xs font-bold text-[#6E4D38]">Kategori</label>
                    <select class="w-full mt-1 px-3.5 py-2.5 rounded-xl bg-white border border-[#EADFD3] text-sm">
                        <option>🍜 Makanan & Minuman</option>
                        <option>⛽ Transportasi</option>
                        <option>📚 Kuliah & Tugas</option>
                        <option>💰 Uang Bulanan</option>
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-[#6E4D38]">Kantong</label>
                    <select class="w-full mt-1 px-3.5 py-2.5 rounded-xl bg-white border border-[#EADFD3] text-sm">
                        <option>Kantong Harian</option>
                        <option>Dana Darurat</option>
                        <option>Kuliah & Lab</option>
                    </select>
                </div>
            </div>
            <button type="button" onclick="document.getElementById('modal-transaksi').classList.add('hidden')" class="w-full py-3 rounded-xl bg-[#5C3419] text-white text-xs font-bold shadow">
                Simpan (Preview Tampilan)
            </button>
        </div>
    </div>

    <script>
        let saldoHidden = false;
        const originalSaldo = ['Rp 1.450.000', 'Rp 2.500.000', 'Rp 1.050.000'];
        function toggleSaldo() {
            const elements = document.querySelectorAll('.saldo-text');
            saldoHidden = !saldoHidden;
            elements.forEach((el, idx) => {
                el.textContent = saldoHidden ? '••••••••' : originalSaldo[idx];
            });
        }
        function setPeriod(btn) {
            document.querySelectorAll('.period-btn').forEach(b => {
                b.classList.remove('bg-[#DFB88F]', 'text-[#3B2314]', 'font-bold', 'shadow-sm');
                b.classList.add('text-[#7A543E]');
            });
            btn.classList.remove('text-[#7A543E]');
            btn.classList.add('bg-[#DFB88F]', 'text-[#3B2314]', 'font-bold', 'shadow-sm');
        }
    </script>
@endsection
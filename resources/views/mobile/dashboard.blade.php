<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DompetKito - Versi HP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #EFEAE4;
        }
        /* Hilangkan scrollbar horizontal agar tetap rapi di HP */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="text-[#3E2313] antialiased flex justify-center min-h-screen">

    <!-- Container Utama Layar HP -->
    <div class="w-full max-w-[430px] bg-[#FAF6F0] min-h-screen relative shadow-2xl flex flex-col pb-24">

        <!-- ========================================== -->
        <!-- HEADER COKELAT TUA (Tampil di Menu Utama)  -->
        <!-- ========================================== -->
        <header id="main-header" class="bg-[#5C351E] text-white pt-5 pb-10 px-5 transition-all duration-300">
            <!-- Baris Atas: Judul & Tombol Detail / Mode Laptop -->
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2">
                    <span class="text-lg font-extrabold tracking-tight text-white">Dompet<span class="text-[#E6C5A3]">Kito</span></span>
                </div>

                <div class="flex items-center gap-2">
                    <!-- Tombol Pintas ke Halaman Akun / Profil -->
                    <button onclick="switchTab('akun')" class="bg-[#F5EBE0] text-[#5C351E] px-3.5 py-1.5 rounded-full text-xs font-bold flex items-center gap-1.5 shadow-sm active:scale-95 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span>{{ Auth::user()->name ?? 'Lukie1' }}</span>
                    </button>
                </div>
            </div>

            <!-- Pilihan Buku / Kantong Cepat (Seperti referensi HP) -->
            <div class="flex items-center gap-3 overflow-x-auto no-scrollbar pb-1">
                <!-- Buku / Kantong Utama Aktif -->
                <div onclick="switchTab('kantong')" class="flex flex-col items-center cursor-pointer shrink-0">
                    <div class="w-14 h-14 rounded-2xl bg-[#73452A] border border-[#9E6B4B] flex items-center justify-center shadow-inner">
                        <svg class="w-7 h-7 text-[#F5EBE0]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <span class="text-[11px] font-medium mt-1.5 text-[#F5EBE0]">Semua Kantong</span>
                </div>

                <!-- Kantong Harian -->
                <div onclick="switchTab('kantong')" class="flex flex-col items-center cursor-pointer shrink-0 opacity-85 hover:opacity-100">
                    <div class="w-14 h-14 rounded-2xl bg-[#6B3F25]/70 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#E6C5A3]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <span class="text-[11px] font-medium mt-1.5 text-[#E6C5A3]">Harian</span>
                </div>

                <!-- Tambah Kantong -->
                <div onclick="switchTab('kantong')" class="flex flex-col items-center cursor-pointer shrink-0 opacity-85 hover:opacity-100">
                    <div class="w-14 h-14 rounded-2xl bg-[#6B3F25]/50 border border-dashed border-[#A67856] flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#F5EBE0]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <span class="text-[11px] font-medium mt-1.5 text-[#E6C5A3]">Tambah</span>
                </div>
            </div>
        </header>

        <!-- ========================================== -->
        <!-- AREA KONTEN UTAMA (Melengkung di Atas)     -->
        <!-- ========================================== -->
        <main class="flex-1 bg-[#FAF6F0] -mt-5 rounded-t-[28px] px-4 pt-5 space-y-5">

            <!-- ====================================== -->
            <!-- TAB 1: RINGKASAN (Sama dengan Laptop)  -->
            <!-- ====================================== -->
            <section id="tab-ringkasan" class="tab-content space-y-5">
                <!-- Kartu Ringkasan Saldo & Periode -->
                <div class="bg-white rounded-3xl p-5 shadow-[0_6px_24px_rgba(92,53,30,0.06)] border border-[#EFE6DA]">
                    <!-- Navigasi Bulan & Ikon Mata (Sembunyikan Saldo) -->
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center gap-3 text-sm font-bold text-[#3E2313]">
                            <button class="p-1 rounded-lg hover:bg-[#FAF6F0] text-[#7A543E]"><</button>
                            <span>12 / 2026</span>
                            <button class="p-1 rounded-lg hover:bg-[#FAF6F0] text-[#7A543E]">></button>
                        </div>
                        <button onclick="toggleSaldo()" class="p-2 rounded-xl bg-[#FAF6F0] text-[#5C351E] hover:bg-[#F2E7D9] transition" title="Sembunyikan/Tampilkan Saldo">
                            <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>

                    <!-- Angka Total, Pemasukan, Pengeluaran -->
                    <div class="grid grid-cols-3 gap-2 text-center py-2 border-b border-[#F3ECE2]">
                        <div>
                            <p class="saldo-text text-sm font-extrabold text-[#3E2313]">Rp 1.450.000</p>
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

                    <!-- Filter Periode (Mingguan / Bulanan / Tahunan) -->
                    <div class="mt-4 flex justify-center">
                        <div class="inline-flex bg-[#F3EAE0] p-1 rounded-xl text-xs font-semibold">
                            <button onclick="setPeriod(this)" class="period-btn px-3.5 py-1.5 rounded-lg text-[#7A543E] transition">Mingguan</button>
                            <button onclick="setPeriod(this)" class="period-btn px-3.5 py-1.5 rounded-lg bg-[#D9B38C] text-[#3E2313] font-bold shadow-sm transition">Bulanan</button>
                            <button onclick="setPeriod(this)" class="period-btn px-3.5 py-1.5 rounded-lg text-[#7A543E] transition">Tahunan</button>
                        </div>
                    </div>
                </div>

                <!-- Target Tabungan / Kantong (Savings Goals) -->
                <div>
                    <div class="flex items-center justify-between mb-3 px-1">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#6E4D38]">Target Kantong</h2>
                        <button onclick="switchTab('kantong')" class="text-xs font-semibold text-[#8C583A]">Lihat Semua</button>
                    </div>
                    <div class="grid grid-cols-3 gap-2.5">
                        <!-- Target 1 -->
                        <div class="bg-white rounded-2xl p-3 shadow-sm border border-[#EFE6DA] flex flex-col justify-between">
                            <div class="w-9 h-9 rounded-full bg-[#F5E6D3] flex items-center justify-center mb-2 text-base">💻</div>
                            <p class="text-xs font-bold text-[#3E2313] truncate">Dana Darurat</p>
                            <div class="w-full bg-[#F0E5D8] rounded-full h-3.5 mt-2 overflow-hidden relative">
                                <div class="bg-[#D9B38C] h-full rounded-full" style="width: 65%"></div>
                                <span class="absolute inset-0 flex items-center justify-center text-[9px] font-bold text-[#3E2313]">65%</span>
                            </div>
                        </div>
                        <!-- Target 2 -->
                        <div class="bg-white rounded-2xl p-3 shadow-sm border border-[#EFE6DA] flex flex-col justify-between">
                            <div class="w-9 h-9 rounded-full bg-[#F5E6D3] flex items-center justify-center mb-2 text-base">🎓</div>
                            <p class="text-xs font-bold text-[#3E2313] truncate">Skripsi & Lab</p>
                            <div class="w-full bg-[#F0E5D8] rounded-full h-3.5 mt-2 overflow-hidden relative">
                                <div class="bg-[#D9B38C] h-full rounded-full" style="width: 80%"></div>
                                <span class="absolute inset-0 flex items-center justify-center text-[9px] font-bold text-[#3E2313]">80%</span>
                            </div>
                        </div>
                        <!-- Target 3 -->
                        <div class="bg-white rounded-2xl p-3 shadow-sm border border-[#EFE6DA] flex flex-col justify-between">
                            <div class="w-9 h-9 rounded-full bg-[#F5E6D3] flex items-center justify-center mb-2 text-base">🛵</div>
                            <p class="text-xs font-bold text-[#3E2313] truncate">Servis Motor</p>
                            <div class="w-full bg-[#F0E5D8] rounded-full h-3.5 mt-2 overflow-hidden relative">
                                <div class="bg-[#D9B38C] h-full rounded-full" style="width: 40%"></div>
                                <span class="absolute inset-0 flex items-center justify-center text-[9px] font-bold text-[#3E2313]">40%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Transaksi Terbaru -->
                <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,53,30,0.05)] border border-[#EFE6DA]">
                    <div class="flex items-center justify-between pb-3 border-b border-[#F3ECE2]">
                        <span class="text-xs font-bold text-[#3E2313]">Kam, 03/12</span>
                        <span class="text-xs font-semibold text-[#8C6D58]">Pengeluaran: <strong class="text-[#3E2313]">Rp 65.000</strong></span>
                    </div>

                    <div class="divide-y divide-[#F6F0E8]">
                        <!-- Item 1 -->
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#F5E8D8] flex items-center justify-center text-lg">🍜</div>
                                <div>
                                    <p class="text-sm font-bold text-[#3E2313]">Makan Siang</p>
                                    <p class="text-[11px] text-[#8C6D58]">Kantong Harian</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-rose-600">-Rp 25.000</p>
                                <p class="text-[10px] text-[#8C6D58]">Tunai</p>
                            </div>
                        </div>

                        <!-- Item 2 -->
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-[#F5E8D8] flex items-center justify-center text-lg">⛽</div>
                                <div>
                                    <p class="text-sm font-bold text-[#3E2313]">Isi Bensin</p>
                                    <p class="text-[11px] text-[#8C6D58]">Kantong Harian</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-rose-600">-Rp 40.000</p>
                                <p class="text-[10px] text-[#8C6D58]">QRIS</p>
                            </div>
                        </div>

                        <!-- Item 3 -->
                        <div class="pt-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-lg">💰</div>
                                <div>
                                    <p class="text-sm font-bold text-[#3E2313]">Uang Bulanan</p>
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
            </section>

            <!-- ====================================== -->
            <!-- TAB 2: TRANSAKSI                       -->
            <!-- ====================================== -->
            <section id="tab-transaksi" class="tab-content hidden space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-lg font-extrabold text-[#3E2313]">Transaksi</h1>
                        <p class="text-xs text-[#8C6D58]">Daftar seluruh pemasukan dan pengeluaran</p>
                    </div>
                    <button onclick="openModalTransaksi()" class="bg-[#5C351E] text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow active:scale-95 transition">
                        + Catat
                    </button>
                </div>

                <!-- Filter Tipe Transaksi -->
                <div class="flex gap-2">
                    <span class="px-3.5 py-1.5 rounded-full bg-[#5C351E] text-white text-xs font-bold">Semua</span>
                    <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#E5D7C6] text-[#6E4D38] text-xs font-semibold">Pengeluaran</span>
                    <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#E5D7C6] text-[#6E4D38] text-xs font-semibold">Pemasukan</span>
                </div>

                <!-- Daftar Riwayat Transaksi -->
                <div class="bg-white rounded-3xl p-4 shadow-sm border border-[#EFE6DA] divide-y divide-[#F6F0E8]">
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#F5E8D8] flex items-center justify-center text-lg">🍜</div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Makan Siang</p>
                                <p class="text-[11px] text-[#8C6D58]">03 Des 2026 • Kantong Harian</p>
                            </div>
                        </div>
                        <p class="text-sm font-bold text-rose-600">-Rp 25.000</p>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#F5E8D8] flex items-center justify-center text-lg">⛽</div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Isi Bensin</p>
                                <p class="text-[11px] text-[#8C6D58]">03 Des 2026 • Kantong Harian</p>
                            </div>
                        </div>
                        <p class="text-sm font-bold text-rose-600">-Rp 40.000</p>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#F5E8D8] flex items-center justify-center text-lg">📚</div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Print Laporan & Jilid</p>
                                <p class="text-[11px] text-[#8C6D58]">01 Des 2026 • Skripsi & Lab</p>
                            </div>
                        </div>
                        <p class="text-sm font-bold text-rose-600">-Rp 35.000</p>
                    </div>
                    <div class="pt-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-lg">💰</div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Uang Bulanan</p>
                                <p class="text-[11px] text-[#8C6D58]">01 Des 2026 • Rekening Utama</p>
                            </div>
                        </div>
                        <p class="text-sm font-bold text-emerald-600">+Rp 1.500.000</p>
                    </div>
                </div>
            </section>

            <!-- ====================================== -->
            <!-- TAB 3: KANTONG                         -->
            <!-- ====================================== -->
            <section id="tab-kantong" class="tab-content hidden space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-lg font-extrabold text-[#3E2313]">Kantong Saya</h1>
                        <p class="text-xs text-[#8C6D58]">Pembagian saldo berdasarkan kebutuhan</p>
                    </div>
                    <button class="bg-[#5C351E] text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow active:scale-95 transition">
                        + Kantong Baru
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-3">
                    <!-- Kartu Kantong 1 -->
                    <div class="bg-white rounded-3xl p-4 shadow-sm border border-[#EFE6DA] flex items-center justify-between">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-[#5C351E] text-white flex items-center justify-center text-xl">👛</div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Kantong Harian</p>
                                <p class="text-xs text-[#8C6D58]">Makan, transport & jajan</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-extrabold text-[#3E2313]">Rp 450.000</p>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-semibold">Aktif</span>
                        </div>
                    </div>

                    <!-- Kartu Kantong 2 -->
                    <div class="bg-white rounded-3xl p-4 shadow-sm border border-[#EFE6DA] flex items-center justify-between">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-[#D9B38C] text-[#3E2313] flex items-center justify-center text-xl">🏦</div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Dana Darurat</p>
                                <p class="text-xs text-[#8C6D58]">Tabungan jangka panjang</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-extrabold text-[#3E2313]">Rp 750.000</p>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-[#F5E8D8] text-[#6E4D38] font-semibold">65% Target</span>
                        </div>
                    </div>

                    <!-- Kartu Kantong 3 -->
                    <div class="bg-white rounded-3xl p-4 shadow-sm border border-[#EFE6DA] flex items-center justify-between">
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-[#F5E8D8] text-[#5C351E] flex items-center justify-center text-xl">🎓</div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Kebutuhan Kuliah</p>
                                <p class="text-xs text-[#8C6D58]">Print, komponen & buku</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-extrabold text-[#3E2313]">Rp 250.000</p>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-[#F5E8D8] text-[#6E4D38] font-semibold">80% Target</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ====================================== -->
            <!-- TAB 4: LAPORAN                         -->
            <!-- ====================================== -->
            <section id="tab-laporan" class="tab-content hidden space-y-4">
                <div>
                    <h1 class="text-lg font-extrabold text-[#3E2313]">Laporan Keuangan</h1>
                    <p class="text-xs text-[#8C6D58]">Analisis pengeluaran bulan Desember 2026</p>
                </div>

                <!-- Ringkasan Arus Kas -->
                <div class="bg-white rounded-3xl p-5 shadow-sm border border-[#EFE6DA] space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-[#6E4D38]">Rasio Pengeluaran</span>
                        <span class="text-xs font-extrabold text-[#5C351E] bg-[#F5E8D8] px-2.5 py-1 rounded-lg">42% dari Pemasukan</span>
                    </div>

                    <!-- Bar Kategori Pengeluaran -->
                    <div class="space-y-3">
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span>🍜 Makanan & Minuman</span>
                                <span>Rp 550.000 (52%)</span>
                            </div>
                            <div class="w-full bg-[#F3EAE0] h-2.5 rounded-full overflow-hidden">
                                <div class="bg-[#5C351E] h-full rounded-full" style="width: 52%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span>⛽ Transportasi & Bensin</span>
                                <span>Rp 300.000 (29%)</span>
                            </div>
                            <div class="w-full bg-[#F3EAE0] h-2.5 rounded-full overflow-hidden">
                                <div class="bg-[#A67856] h-full rounded-full" style="width: 29%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-xs font-semibold mb-1">
                                <span>📚 Kuliah & Lainnya</span>
                                <span>Rp 200.000 (19%)</span>
                            </div>
                            <div class="w-full bg-[#F3EAE0] h-2.5 rounded-full overflow-hidden">
                                <div class="bg-[#D9B38C] h-full rounded-full" style="width: 19%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ====================================== -->
            <!-- TAB 5: AKUN (Profil, Mode Laptop, Logout) -->
            <!-- ====================================== -->
            <section id="tab-akun" class="tab-content hidden space-y-4">
                <div>
                    <h1 class="text-lg font-extrabold text-[#3E2313]">Akun Saya</h1>
                    <p class="text-xs text-[#8C6D58]">Pengaturan profil dan preferensi tampilan</p>
                </div>

                <!-- Kartu Info Pengguna -->
                <div class="bg-white rounded-3xl p-5 shadow-sm border border-[#EFE6DA] flex items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-[#5C351E] text-white flex items-center justify-center text-xl font-extrabold">
                        {{ strtoupper(substr(Auth::user()->name ?? 'L', 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-[#3E2313]">{{ Auth::user()->name ?? 'Lukie1' }}</h2>
                        <p class="text-xs text-[#8C6D58]">{{ Auth::user()->email ?? 'lukieinformatika@gmail.com' }}</p>
                    </div>
                </div>

                <!-- Daftar Menu Akun (Menyamai Fitur di Versi Laptop) -->
                <div class="bg-white rounded-3xl p-3 shadow-sm border border-[#EFE6DA] divide-y divide-[#F6F0E8]">
                    <!-- Profil Saya -->
                    <a href="{{ route('profile.edit') }}" class="flex items-center justify-between p-3.5 hover:bg-[#FAF6F0] rounded-2xl transition">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#F5E8D8] text-[#5C351E] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Profil Saya</p>
                                <p class="text-[11px] text-[#8C6D58]">Kelola nama, email, dan kata sandi</p>
                            </div>
                        </div>
                        <span class="text-[#8C6D58]">></span>
                    </a>

                    <!-- Coba Pindah ke Mode Laptop (Sama dengan tombol di gambar laptop) -->
                    <a href="{{ url('/set-mode/desktop') }}" class="flex items-center justify-between p-3.5 hover:bg-[#FAF6F0] rounded-2xl transition">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-[#F5E8D8] text-[#5C351E] flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-[#3E2313]">Pindah ke Mode Laptop</p>
                                <p class="text-[11px] text-[#8C6D58]">Beralih ke tampilan layar lebar (Desktop)</p>
                            </div>
                        </div>
                        <span class="text-[#8C6D58]">></span>
                    </a>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="p-1">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-between p-2.5 hover:bg-rose-50 rounded-2xl transition text-left">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-rose-600">Logout</p>
                                    <p class="text-[11px] text-[#8C6D58]">Keluar dari sesi akun saat ini</p>
                                </div>
                            </div>
                        </button>
                    </form>
                </div>
            </section>
        </main>

        <!-- ========================================== -->
        <!-- TOMBOL MELAYANG TAMBAH CATATAN (FAB)       -->
        <!-- ========================================== -->
        <button onclick="openModalTransaksi()" class="fixed bottom-20 right-5 sm:right-[calc(50%-195px)] w-13 h-13 p-3.5 rounded-2xl bg-[#5C351E] text-[#F5EBE0] shadow-lg hover:bg-[#472816] active:scale-95 transition z-30" title="Catat Transaksi Baru">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
        </button>

        <!-- ========================================== -->
        <!-- BOTTOM NAVIGATION BAR (5 Menu Utama)       -->
        <!-- ========================================== -->
        <nav class="fixed bottom-0 w-full max-w-[430px] bg-white border-t border-[#EAE0D5] px-2 py-2 flex justify-around items-center z-40 shadow-[0_-4px_16px_rgba(0,0,0,0.04)]">
            <!-- 1. Ringkasan -->
            <button onclick="switchTab('ringkasan')" id="nav-ringkasan" class="nav-btn flex flex-col items-center gap-1 px-2 py-1 text-[#5C351E] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="text-[10px]">Ringkasan</span>
            </button>

            <!-- 2. Transaksi -->
            <button onclick="switchTab('transaksi')" id="nav-transaksi" class="nav-btn flex flex-col items-center gap-1 px-2 py-1 text-[#9C8270] font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span class="text-[10px]">Transaksi</span>
            </button>

            <!-- 3. Kantong -->
            <button onclick="switchTab('kantong')" id="nav-kantong" class="nav-btn flex flex-col items-center gap-1 px-2 py-1 text-[#9C8270] font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                <span class="text-[10px]">Kantong</span>
            </button>

            <!-- 4. Laporan -->
            <button onclick="switchTab('laporan')" id="nav-laporan" class="nav-btn flex flex-col items-center gap-1 px-2 py-1 text-[#9C8270] font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                <span class="text-[10px]">Laporan</span>
            </button>

            <!-- 5. Akun -->
            <button onclick="switchTab('akun')" id="nav-akun" class="nav-btn flex flex-col items-center gap-1 px-2 py-1 text-[#9C8270] font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                <span class="text-[10px]">Akun</span>
            </button>
        </nav>

        <!-- ========================================== -->
        <!-- MODAL CATAT TRANSAKSI (UI Preview)         -->
        <!-- ========================================== -->
        <div id="modal-transaksi" class="hidden fixed inset-0 bg-black/50 z-50 flex items-end justify-center">
            <div class="w-full max-w-[430px] bg-[#FAF6F0] rounded-t-3xl p-6 space-y-4 animate-slide-up">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-[#3E2313]">Catat Transaksi Baru</h3>
                    <button onclick="closeModalTransaksi()" class="text-[#8C6D58] hover:text-[#3E2313] font-bold text-lg">×</button>
                </div>

                <!-- Pilihan Jenis -->
                <div class="grid grid-cols-2 gap-2 bg-[#EFE6DA] p-1 rounded-xl text-xs font-bold">
                    <button type="button" class="py-2 rounded-lg bg-[#5C351E] text-white">Pengeluaran</button>
                    <button type="button" class="py-2 rounded-lg text-[#6E4D38]">Pemasukan</button>
                </div>

                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-bold text-[#6E4D38]">Nominal (Rp)</label>
                        <input type="number" placeholder="0" class="w-full mt-1 px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D7C6] text-sm font-bold focus:outline-none focus:border-[#5C351E]">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-[#6E4D38]">Kategori</label>
                        <select class="w-full mt-1 px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D7C6] text-sm focus:outline-none">
                            <option>🍜 Makanan & Minuman</option>
                            <option>⛽ Transportasi</option>
                            <option>📚 Kuliah & Tugas</option>
                            <option>💰 Uang Bulanan</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-[#6E4D38]">Kantong</label>
                        <select class="w-full mt-1 px-3.5 py-2.5 rounded-xl bg-white border border-[#E5D7C6] text-sm focus:outline-none">
                            <option>Kantong Harian</option>
                            <option>Dana Darurat</option>
                            <option>Kebutuhan Kuliah</option>
                        </select>
                    </div>
                </div>

                <div class="pt-2 flex gap-2">
                    <button type="button" onclick="closeModalTransaksi()" class="flex-1 py-2.5 rounded-xl bg-[#5C351E] text-white text-xs font-bold shadow">
                        Simpan (Preview UI)
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- Script Interaksi Tab & UI -->
    <script>
        function switchTab(tabName) {
            // Sembunyikan semua konten tab
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            // Tampilkan tab yang dipilih
            document.getElementById('tab-' + tabName).classList.remove('hidden');

            // Reset warna tombol navigasi bawah
            document.querySelectorAll('.nav-btn').forEach(btn => {
                btn.classList.remove('text-[#5C351E]', 'font-bold');
                btn.classList.add('text-[#9C8270]', 'font-medium');
            });

            // Aktifkan warna tombol yang diklik
            const activeBtn = document.getElementById('nav-' + tabName);
            if (activeBtn) {
                activeBtn.classList.remove('text-[#9C8270]', 'font-medium');
                activeBtn.classList.add('text-[#5C351E]', 'font-bold');
            }
        }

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
                b.classList.remove('bg-[#D9B38C]', 'text-[#3E2313]', 'font-bold', 'shadow-sm');
                b.classList.add('text-[#7A543E]');
            });
            btn.classList.remove('text-[#7A543E]');
            btn.classList.add('bg-[#D9B38C]', 'text-[#3E2313]', 'font-bold', 'shadow-sm');
        }

        function openModalTransaksi() {
            document.getElementById('modal-transaksi').classList.remove('hidden');
        }

        function closeModalTransaksi() {
            document.getElementById('modal-transaksi').classList.add('hidden');
        }
    </script>
</body>
</html>
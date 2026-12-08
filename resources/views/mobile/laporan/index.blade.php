<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Laporan Bulanan - DompetKito</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#EDE7DF] text-[#3B2314] antialiased selection:bg-[#5C3419] selection:text-white">

    <div class="min-h-screen max-w-md mx-auto bg-[#FBF9F6] shadow-xl flex flex-col pb-24 relative">

        {{-- Header Cokelat Espresso --}}
        <div class="bg-[#5C3419] text-white px-5 pt-6 pb-16 rounded-b-[32px]">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}?mode=mobile"
                       class="w-9 h-9 rounded-xl bg-[#764626] hover:bg-[#8A5430] flex items-center justify-center text-[#F3E6D8] transition"
                       title="Kembali ke Beranda">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-lg font-bold tracking-wide">Laporan Keuangan</h1>
                        <p class="text-[11px] text-[#E4D1BE]">Rekap {{ $daftarBulan[$bulan] }} {{ $tahun }}</p>
                    </div>
                </div>
            </div>

            {{-- Filter Periode Bulan & Tahun --}}
            <form method="GET" action="{{ route('laporan.index') }}" class="flex gap-2">
                <input type="hidden" name="mode" value="mobile">
                <select name="bulan"
                    class="flex-1 px-3 py-2 text-xs font-semibold bg-[#6B3E20] text-white rounded-xl border border-[#8A5430] focus:outline-none">
                    @foreach($daftarBulan as $angkaBulan => $namaBulan)
                        <option value="{{ $angkaBulan }}" {{ $bulan == $angkaBulan ? 'selected' : '' }}>
                            {{ $namaBulan }}
                        </option>
                    @endforeach
                </select>

                <select name="tahun"
                    class="w-24 px-3 py-2 text-xs font-semibold bg-[#6B3E20] text-white rounded-xl border border-[#8A5430] focus:outline-none">
                    @foreach($daftarTahun as $thn)
                        <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>
                            {{ $thn }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                    class="px-4 py-2 bg-[#DFB88F] hover:bg-[#d5aa7d] text-[#3B2314] text-xs font-extrabold rounded-xl shadow-sm transition shrink-0">
                    Tampilkan
                </button>
            </form>
        </div>

        {{-- Konten Utama --}}
        <div class="px-4 -mt-8 space-y-5 flex-1">

            {{-- Kartu Rekap Pemasukan, Pengeluaran, & Selisih --}}
            <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.06)] border border-[#EFE6DC] space-y-3">
                <div class="grid grid-cols-2 gap-2.5">
                    <div class="p-3 rounded-2xl bg-emerald-50/70 border border-emerald-100">
                        <p class="text-[11px] font-semibold text-emerald-700">Total Pemasukan</p>
                        <p class="text-sm font-extrabold text-emerald-700 mt-0.5 truncate">
                            +Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="p-3 rounded-2xl bg-rose-50/70 border border-rose-100">
                        <p class="text-[11px] font-semibold text-rose-700">Total Pengeluaran</p>
                        <p class="text-sm font-extrabold text-rose-700 mt-0.5 truncate">
                            -Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="p-3.5 rounded-2xl bg-[#FBF9F6] border border-[#EFE6DC] flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-semibold text-[#8C7564]">Selisih (Surplus / Defisit)</p>
                        <p class="text-xs text-[#6E5340] mt-0.5">{{ $selisih >= 0 ? 'Arus kas surplus bulan ini' : 'Pengeluaran melebihi pemasukan' }}</p>
                    </div>
                    <p class="text-sm font-extrabold {{ $selisih >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                        {{ $selisih >= 0 ? '+' : '' }}Rp {{ number_format($selisih, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Rincian & Grafik Donut Pengeluaran per Kategori --}}
            <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.06)] border border-[#EFE6DC]">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C7564] mb-3">
                    Pengeluaran per Kategori
                </h2>

                @if($rekapKategori->isEmpty())
                    <div class="py-6 text-center">
                        <p class="text-sm font-bold text-[#3B2314]">Belum ada pengeluaran</p>
                        <p class="text-xs text-[#8C7564] mt-1">Tidak ada transaksi pengeluaran tercatat pada {{ $daftarBulan[$bulan] }} {{ $tahun }}.</p>
                    </div>
                @else
                    <div class="max-w-[220px] mx-auto my-3">
                        <canvas id="chartKategori"></canvas>
                    </div>

                    <div class="space-y-3 mt-4 pt-3 border-t border-[#F3ECE2]">
                        @php
                            $palette = ['#5C3419', '#A67856', '#D9B38C', '#E07A5F', '#3D405B', '#81B29A'];
                        @endphp
                        @foreach($rekapKategori as $idx => $item)
                            @php $barColor = $palette[$idx % count($palette)]; @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $barColor }}"></span>
                                        <span class="font-bold text-[#3B2314] truncate">{{ $item['nama'] }}</span>
                                    </div>
                                    <span class="font-semibold text-[#6E5340] shrink-0 ml-2">
                                        {{ $item['persentase'] }}% <span class="text-[#8C7564]">(Rp {{ number_format($item['total'], 0, ',', '.') }})</span>
                                    </span>
                                </div>
                                <div class="w-full h-2 bg-[#F3EAE0] rounded-full overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $item['persentase'] }}%; background-color: {{ $barColor }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Grafik Tren Pemasukan vs Pengeluaran 12 Bulan --}}
            <div class="bg-white rounded-3xl p-4 shadow-[0_6px_24px_rgba(92,52,25,0.06)] border border-[#EFE6DC]">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#8C7564]">
                        Tren Tahunan {{ $tahun }}
                    </h2>
                    <div class="flex items-center gap-3 text-[10px] font-semibold">
                        <span class="flex items-center gap-1 text-emerald-700"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Masuk</span>
                        <span class="flex items-center gap-1 text-rose-700"><span class="w-2 h-2 rounded-full bg-rose-500"></span>Keluar</span>
                    </div>
                </div>
                <div class="h-56">
                    <canvas id="chartTahunan"></canvas>
                </div>
            </div>

        </div>

        {{-- Bottom Navigation Bar --}}
        <nav class="fixed bottom-0 left-1/2 -translate-x-1/2 w-full max-w-md bg-white/95 backdrop-blur-md border-t border-[#EFE6DC] px-6 py-2.5 flex items-center justify-between z-30">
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
        const kategoriLabels = @json($chartKategoriLabels);
        const kategoriData = @json($chartKategoriData);

        if (kategoriLabels.length > 0) {
            new Chart(document.getElementById('chartKategori'), {
                type: 'doughnut',
                data: {
                    labels: kategoriLabels,
                    datasets: [{
                        data: kategoriData,
                        backgroundColor: ['#5C3419', '#A67856', '#D9B38C', '#E07A5F', '#3D405B', '#81B29A'],
                        borderWidth: 2,
                        borderColor: '#FFFFFF'
                    }]
                },
                options: {
                    cutout: '65%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }

        new Chart(document.getElementById('chartTahunan'), {
            type: 'bar',
            data: {
                labels: @json($chartBulanLabels),
                datasets: [
                    {
                        label: 'Pemasukan (Rp)',
                        data: @json($chartPemasukanBulanan),
                        backgroundColor: '#10B981',
                        borderRadius: 4
                    },
                    {
                        label: 'Pengeluaran (Rp)',
                        data: @json($chartPengeluaranBulanan),
                        backgroundColor: '#F43F5E',
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 }, color: '#8C7564' }
                    },
                    y: {
                        grid: { color: '#F3ECE2' },
                        ticks: {
                            font: { size: 10 },
                            color: '#8C7564',
                            callback: function(value) {
                                if (value >= 1000000) return (value / 1000000) + 'jt';
                                if (value >= 1000) return (value / 1000) + 'rb';
                                return value;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
@extends('desktop.layouts.app')

@section('title', 'Dasbor - DompetKito')
@section('page-heading', 'Ringkasan & Grafik Keuangan')

@section('content')
@php
    $user = auth()->user();
    $kantongs = $user ? $user->kantongs()->get() : collect();
    $totalSaldo = $kantongs->sum('saldo');

    $bulanIni = now()->month;
    $tahunIni = now()->year;

    $pemasukanBulanIni = $user
        ? $user->transaksis()->where('jenis', 'pemasukan')->whereMonth('tanggal_transaksi', $bulanIni)->whereYear('tanggal_transaksi', $tahunIni)->sum('nominal')
        : 0;

    $pengeluaranBulanIni = $user
        ? $user->transaksis()->where('jenis', 'pengeluaran')->whereMonth('tanggal_transaksi', $bulanIni)->whereYear('tanggal_transaksi', $tahunIni)->sum('nominal')
        : 0;

    $rasioKeluar = $pemasukanBulanIni > 0 ? round(($pengeluaranBulanIni / $pemasukanBulanIni) * 100) : 0;

    // Tren 6 bulan terakhir
    $tren6Bulan = collect();
    for ($i = 5; $i >= 0; $i--) {
        $tgl = now()->subMonths($i);
        $masuk = $user ? $user->transaksis()->where('jenis', 'pemasukan')->whereMonth('tanggal_transaksi', $tgl->month)->whereYear('tanggal_transaksi', $tgl->year)->sum('nominal') : 0;
        $keluar = $user ? $user->transaksis()->where('jenis', 'pengeluaran')->whereMonth('tanggal_transaksi', $tgl->month)->whereYear('tanggal_transaksi', $tgl->year)->sum('nominal') : 0;
        $tren6Bulan->push([
            'label' => $tgl->translatedFormat('M'),
            'masuk' => $masuk,
            'keluar' => $keluar,
        ]);
    }
    $maxTren = max($tren6Bulan->max('masuk'), $tren6Bulan->max('keluar'), 1);

    // Proporsi pengeluaran per kategori bulan ini
    $pengeluaranPerKat = $user
        ? $user->transaksis()->with('kategori')->where('jenis', 'pengeluaran')->whereMonth('tanggal_transaksi', $bulanIni)->whereYear('tanggal_transaksi', $tahunIni)->get()
            ->groupBy('kategori_id')
            ->map(function ($rows) use ($pengeluaranBulanIni) {
                $sub = $rows->sum('nominal');
                return [
                    'nama' => optional($rows->first()->kategori)->nama ?? 'Lainnya',
                    'total' => $sub,
                    'persen' => $pengeluaranBulanIni > 0 ? round(($sub / $pengeluaranBulanIni) * 100) : 0,
                ];
            })->sortByDesc('total')->values()
        : collect();
@endphp

<style>
    .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px; }
    @media (max-width: 900px) { .stats-grid { grid-template-columns: 1fr; } }
    .stat-card { background: #fffdf9; border: 1px solid #e8dfd3; border-radius: 18px; padding: 22px; box-shadow: 0 6px 20px rgba(75, 41, 38, 0.04); }
    .stat-card.highlight { background: linear-gradient(135deg, #4b2926 0%, #6e4238 100%); color: #fffaf2; border: none; }
    .stat-label { font-size: 13px; color: #8a7b73; margin-bottom: 8px; display: block; }
    .stat-card.highlight .stat-label { color: #e4c99e; }
    .stat-value { font-size: 26px; font-weight: bold; margin: 0; }
    .stat-badge { display: inline-block; margin-top: 10px; font-size: 12px; padding: 4px 10px; border-radius: 20px; background: #f5f1e9; color: #6e4d38; }
    .stat-card.highlight .stat-badge { background: rgba(255,255,255,0.14); color: #fffaf2; }
    .dash-charts { display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .dash-charts { grid-template-columns: 1fr; } }
    .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; gap: 10px; }
    .chart-title { font-size: 17px; font-weight: bold; margin: 0; color: #4b2926; }
    .chart-sub { font-size: 12px; color: #8a7b73; margin: 4px 0 0; }
</style>

<div class="stats-grid">
    <div class="stat-card highlight">
        <span class="stat-label">Total Saldo Semua Kantong</span>
        <p class="stat-value">Rp {{ number_format($totalSaldo, 0, ',', '.') }}</p>
        <span class="stat-badge">{{ $kantongs->count() }} Kantong Aktif</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Pemasukan Bulan Ini</span>
        <p class="stat-value" style="color: #059669;">+ Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</p>
        <span class="stat-badge">{{ now()->translatedFormat('F Y') }}</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Pengeluaran Bulan Ini</span>
        <p class="stat-value" style="color: #dc2626;">- Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</p>
        <span class="stat-badge">{{ $rasioKeluar }}% dari pemasukan</span>
    </div>
</div>

<div class="dash-charts">
    <div class="content-card">
        <div class="chart-header">
            <div>
                <h3 class="chart-title">Tren Pemasukan vs Pengeluaran</h3>
                <p class="chart-sub">Perbandingan arus kas 6 bulan terakhir</p>
            </div>
            <a href="/transaksi" style="font-size: 13px; padding: 8px 14px; background: #4b2926; color: #fffaf2; border-radius: 10px; text-decoration: none; font-weight: bold;">+ Catat Transaksi</a>
        </div>

        <div style="display: flex; align-items: flex-end; justify-content: space-between; height: 220px; padding: 20px 16px 10px; border-bottom: 2px solid #e8dfd3; gap: 12px;">
            @foreach($tren6Bulan as $item)
                @php
                    $hMasuk = $item['masuk'] > 0 ? max(round(($item['masuk'] / $maxTren) * 100), 4) : 0;
                    $hKeluar = $item['keluar'] > 0 ? max(round(($item['keluar'] / $maxTren) * 100), 4) : 0;
                @endphp
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                    <div style="display: flex; align-items: flex-end; gap: 6px; height: 170px;">
                        <div title="Pemasukan {{ $item['label'] }}: Rp {{ number_format($item['masuk'], 0, ',', '.') }}"
                             style="width: 18px; height: {{ $hMasuk }}%; background: #10b981; border-radius: 6px 6px 0 0;"></div>
                        <div title="Pengeluaran {{ $item['label'] }}: Rp {{ number_format($item['keluar'], 0, ',', '.') }}"
                             style="width: 18px; height: {{ $hKeluar }}%; background: #4b2926; border-radius: 6px 6px 0 0;"></div>
                    </div>
                    <span style="font-size: 12px; color: #8a7b73; font-weight: bold;">{{ $item['label'] }}</span>
                </div>
            @endforeach
        </div>

        <div style="display: flex; justify-content: center; gap: 24px; margin-top: 16px; font-size: 13px;">
            <span style="display: flex; align-items: center; gap: 8px;"><i style="width: 12px; height: 12px; background: #10b981; border-radius: 3px; display: inline-block;"></i> Pemasukan</span>
            <span style="display: flex; align-items: center; gap: 8px;"><i style="width: 12px; height: 12px; background: #4b2926; border-radius: 3px; display: inline-block;"></i> Pengeluaran</span>
        </div>
    </div>

    <div class="content-card">
        <div class="chart-header">
            <div>
                <h3 class="chart-title">Proporsi Pengeluaran</h3>
                <p class="chart-sub">Berdasarkan kategori bulan ini</p>
            </div>
        </div>

        @forelse($pengeluaranPerKat as $katItem)
            <div style="margin-bottom: 14px;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; margin-bottom: 6px;">
                    <span><strong>{{ $katItem['nama'] }}</strong></span>
                    <span>Rp {{ number_format($katItem['total'], 0, ',', '.') }} ({{ $katItem['persen'] }}%)</span>
                </div>
                <div style="width: 100%; height: 9px; background: #f3e6d8; border-radius: 99px; overflow: hidden;">
                    <div style="width: {{ min($katItem['persen'], 100) }}%; height: 100%; background: #4b2926; border-radius: 99px;"></div>
                </div>
            </div>
        @empty
            <p style="color: #8a7b73; font-size: 13px; padding: 24px 0; text-align: center;">
                Belum ada pengeluaran tercatat pada bulan ini.
            </p>
        @endforelse
    </div>
</div>
@endsection

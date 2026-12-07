@extends('desktop.layouts.app')

@section('title', 'Laporan Bulanan - DompetKito')
@section('page-heading', 'Laporan Keuangan Bulanan')

@section('content')
<style>
    .filter-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; }
    .filter-header h3 { margin: 0 0 4px; font-size: 18px; color: #4b2926; }
    .filter-header p { margin: 0; font-size: 13px; color: #8a7b73; }
    .periode-form { display: flex; gap: 10px; align-items: center; }
    .select-periode { padding: 10px 14px; border: 1px solid #d9cbbd; border-radius: 10px; background: #fff; color: #4b2926; font-family: inherit; font-size: 14px; font-weight: bold; }
    .btn-tampilkan { padding: 10px 18px; border: none; border-radius: 10px; background: #4b2926; color: #fffaf2; font-family: inherit; font-size: 14px; font-weight: bold; cursor: pointer; }
    .btn-tampilkan:hover { background: #67413a; }
    .summary-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    @media (max-width: 900px) { .summary-row { grid-template-columns: 1fr; } }
    .sum-box { background: #fffdf9; border: 1px solid #e8dfd3; border-radius: 16px; padding: 20px; }
    .sum-box span { font-size: 12px; color: #8a7b73; display: block; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
    .sum-box strong { font-size: 24px; }
    .laporan-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .laporan-grid { grid-template-columns: 1fr; } }
    .kat-row { padding: 14px 0; border-bottom: 1px solid #f0e8dd; }
    .kat-row:last-child { border-bottom: none; }
    .kat-top { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; }
    .progress-bg { width: 100%; height: 10px; background: #f3e6d8; border-radius: 99px; overflow: hidden; }
    .progress-fill { height: 100%; background: #4b2926; border-radius: 99px; }
</style>

<div class="content-card" style="margin-bottom: 24px;">
    <div class="filter-header">
        <div>
            <h3>Periode: {{ $daftarBulan[$bulan] ?? '' }} {{ $tahun }}</h3>
            <p>Pilih bulan dan tahun untuk melihat rekap pemasukan, pengeluaran, dan rasio kategori.</p>
        </div>

        <form action="{{ route('laporan.index') }}" method="GET" class="periode-form">
            <select name="bulan" class="select-periode">
                @foreach($daftarBulan as $angkaBulan => $namaBulan)
                    <option value="{{ $angkaBulan }}" {{ $bulan == $angkaBulan ? 'selected' : '' }}>
                        {{ $namaBulan }}
                    </option>
                @endforeach
            </select>

            <select name="tahun" class="select-periode">
                @foreach($daftarTahun as $thn)
                    <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>
                        {{ $thn }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn-tampilkan">Tampilkan</button>
        </form>
    </div>

    <div class="summary-row">
        <div class="sum-box">
            <span>Total Pemasukan</span>
            <strong style="color: #059669;">+ Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</strong>
        </div>
        <div class="sum-box">
            <span>Total Pengeluaran</span>
            <strong style="color: #dc2626;">- Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</strong>
        </div>
        <div class="sum-box" style="background: #f5f1e9;">
            <span>Selisih (Surplus / Defisit)</span>
            <strong style="color: {{ ($selisih ?? 0) >= 0 ? '#059669' : '#dc2626' }};">
                {{ ($selisih ?? 0) >= 0 ? '+' : '' }} Rp {{ number_format($selisih ?? 0, 0, ',', '.') }}
            </strong>
        </div>
    </div>
</div>

@php
    $maxNilai = max(
        collect($chartPemasukanBulanan ?? [])->max() ?? 0,
        collect($chartPengeluaranBulanan ?? [])->max() ?? 0,
        1
    );
@endphp

<div class="laporan-grid">
    <div class="content-card">
        <h3 style="margin: 0 0 6px; font-size: 17px; color: #4b2926;">Tren Pemasukan vs Pengeluaran ({{ $tahun }})</h3>
        <p style="margin: 0 0 18px; font-size: 13px; color: #8a7b73;">
            Perbandingan arus kas bulanan sepanjang tahun {{ $tahun }}.
        </p>

        <div style="display: flex; align-items: flex-end; justify-content: space-between; height: 220px; padding: 16px 8px 8px; border-bottom: 2px solid #e8dfd3; gap: 6px; overflow-x: auto;">
            @foreach($chartBulanLabels ?? [] as $idx => $labelBln)
                @php
                    $valMasuk = $chartPemasukanBulanan[$idx] ?? 0;
                    $valKeluar = $chartPengeluaranBulanan[$idx] ?? 0;
                    $persenMasuk = $valMasuk > 0 ? max(round(($valMasuk / $maxNilai) * 100), 4) : 0;
                    $persenKeluar = $valKeluar > 0 ? max(round(($valKeluar / $maxNilai) * 100), 4) : 0;
                @endphp
                <div style="flex: 1; min-width: 28px; display: flex; flex-direction: column; align-items: center; gap: 6px;">
                    <div style="display: flex; align-items: flex-end; gap: 3px; height: 170px;">
                        <div title="Pemasukan {{ $labelBln }}: Rp {{ number_format($valMasuk, 0, ',', '.') }}"
                             style="width: 10px; height: {{ $persenMasuk }}%; background: #10b981; border-radius: 4px 4px 0 0;"></div>
                        <div title="Pengeluaran {{ $labelBln }}: Rp {{ number_format($valKeluar, 0, ',', '.') }}"
                             style="width: 10px; height: {{ $persenKeluar }}%; background: #4b2926; border-radius: 4px 4px 0 0;"></div>
                    </div>
                    <span style="font-size: 11px; color: #8a7b73; font-weight: bold;">{{ substr($labelBln, 0, 3) }}</span>
                </div>
            @endforeach
        </div>

        <div style="display: flex; justify-content: center; gap: 20px; margin-top: 16px; font-size: 13px;">
            <span style="display: flex; align-items: center; gap: 8px;"><i style="width: 12px; height: 12px; background: #10b981; border-radius: 3px; display: inline-block;"></i> Pemasukan</span>
            <span style="display: flex; align-items: center; gap: 8px;"><i style="width: 12px; height: 12px; background: #4b2926; border-radius: 3px; display: inline-block;"></i> Pengeluaran</span>
        </div>
    </div>

    <div class="content-card">
        <h3 style="margin: 0 0 6px; font-size: 17px; color: #4b2926;">Rincian Pengeluaran per Kategori</h3>
        <p style="margin: 0 0 16px; font-size: 13px; color: #8a7b73;">
            Distribusi pengeluaran pada {{ $daftarBulan[$bulan] ?? '' }} {{ $tahun }}.
        </p>

        @forelse($rekapKategori ?? [] as $item)
            <div class="kat-row">
                <div class="kat-top">
                    <span><strong>{{ $item['nama'] }}</strong></span>
                    <span><strong>Rp {{ number_format($item['total'], 0, ',', '.') }}</strong> ({{ $item['persentase'] }}%)</span>
                </div>
                <div class="progress-bg">
                    <div class="progress-fill" style="width: {{ min($item['persentase'], 100) }}%;"></div>
                </div>
            </div>
        @empty
            <p style="color: #8a7b73; font-size: 14px; padding: 16px 0;">
                Belum ada data pengeluaran pada periode {{ $daftarBulan[$bulan] ?? '' }} {{ $tahun }}.
            </p>
        @endforelse
    </div>
</div>
@endsection

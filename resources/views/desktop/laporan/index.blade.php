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
    .summary-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 24px; }
    @media (max-width: 900px) { .summary-row { grid-template-columns: 1fr; } }
    .sum-box { background: #fffdf9; border: 1px solid #e8dfd3; border-radius: 16px; padding: 20px; }
    .sum-box span { font-size: 12px; color: #8a7b73; display: block; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
    .sum-box strong { font-size: 24px; }
    .laporan-grid { display: grid; grid-template-columns: 1fr 1.3fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .laporan-grid { grid-template-columns: 1fr; } }
    .kat-row { padding: 14px 0; border-bottom: 1px solid #f0e8dd; }
    .kat-row:last-child { border-bottom: none; }
    .kat-top { display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px; }
    .progress-bg { width: 100%; height: 10px; background: #f3e6d8; border-radius: 99px; overflow: hidden; }
    .progress-fill { height: 100%; background: #4b2926; border-radius: 99px; }
</style>

@php
    $bulanDipilih = request('bulan', '12');
    $tahunDipilih = request('tahun', '2026');
    $namaBulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
    ];
@endphp

<!-- Header & Filter Bulan / Tahun -->
<div class="content-card" style="margin-bottom: 24px;">
    <div class="filter-header">
        <div>
            <h3>Periode: {{ $namaBulan[$bulanDipilih] ?? 'Desember' }} {{ $tahunDipilih }}</h3>
            <p>Pilih bulan dan tahun untuk melihat rekap pemasukan, pengeluaran, dan rasio kategori.</p>
        </div>

        <form action="" method="GET" class="periode-form">
            <select name="bulan" class="select-periode">
                @foreach($namaBulan as $kode => $nama)
                    <option value="{{ $kode }}" {{ $bulanDipilih == $kode ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>

            <select name="tahun" class="select-periode">
                @for($y = 2024; $y <= 2027; $y++)
                    <option value="{{ $y }}" {{ $tahunDipilih == (string)$y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="btn-tampilkan">Tampilkan</button>
        </form>
    </div>

    <div class="summary-row" style="margin-bottom: 0;">
        <div class="sum-box">
            <span>Total Pemasukan</span>
            <strong style="color: #059669;">+ Rp 2.500.000</strong>
        </div>
        <div class="sum-box">
            <span>Total Pengeluaran</span>
            <strong style="color: #dc2626;">- Rp 1.050.000</strong>
        </div>
        <div class="sum-box" style="background: #f5f1e9;">
            <span>Selisih / Surplus Bersih</span>
            <strong style="color: #4b2926;">+ Rp 1.450.000</strong>
        </div>
    </div>
</div>

<div class="laporan-grid">
    <!-- Grafik Perbandingan Bulanan (Pie CSS Murni) -->
    <div class="content-card">
        <h3 style="margin: 0 0 6px; font-size: 17px; color: #4b2926;">Grafik Arus Kas</h3>
        <p style="margin: 0 0 18px; font-size: 13px; color: #8a7b73;">
            Rasio pengeluaran tercatat <strong>42%</strong> dari total pemasukan.
        </p>

        <div style="display: flex; flex-direction: column; align-items: center; padding: 10px 0;">
            <div style="width: 190px; height: 190px; border-radius: 50%; background: conic-gradient(#10b981 0% 58%, #4b2926 58% 100%); margin-bottom: 20px; border: 4px solid #fffdf9; box-shadow: 0 6px 18px rgba(75,41,38,0.08);"></div>

            <div style="display: flex; gap: 20px; font-size: 13px;">
                <span style="display: flex; align-items: center; gap: 8px;">
                    <i style="width: 12px; height: 12px; background: #10b981; border-radius: 3px; display: inline-block;"></i>
                    Sisa / Tabungan (58%)
                </span>
                <span style="display: flex; align-items: center; gap: 8px;">
                    <i style="width: 12px; height: 12px; background: #4b2926; border-radius: 3px; display: inline-block;"></i>
                    Pengeluaran (42%)
                </span>
            </div>
        </div>
    </div>

    <!-- Rincian Pengeluaran per Kategori -->
    <div class="content-card">
        <h3 style="margin: 0 0 6px; font-size: 17px; color: #4b2926;">Rincian Pengeluaran per Kategori</h3>
        <p style="margin: 0 0 16px; font-size: 13px; color: #8a7b73;">
            Urutan pos pengeluaran terbesar pada {{ $namaBulan[$bulanDipilih] ?? 'Desember' }} {{ $tahunDipilih }}.
        </p>

        <div class="kat-row">
            <div class="kat-top">
                <span>🍜 <strong>Makanan & Minuman</strong></span>
                <span><strong>Rp 550.000</strong> (52%)</span>
            </div>
            <div class="progress-bg">
                <div class="progress-fill" style="width: 52%; background: #4b2926;"></div>
            </div>
        </div>

        <div class="kat-row">
            <div class="kat-top">
                <span>⛽ <strong>Transportasi</strong></span>
                <span><strong>Rp 300.000</strong> (29%)</span>
            </div>
            <div class="progress-bg">
                <div class="progress-fill" style="width: 29%; background: #a86f44;"></div>
            </div>
        </div>

        <div class="kat-row">
            <div class="kat-top">
                <span>📚 <strong>Kebutuhan Kuliah & Lainnya</strong></span>
                <span><strong>Rp 200.000</strong> (19%)</span>
            </div>
            <div class="progress-bg">
                <div class="progress-fill" style="width: 19%; background: #d4a36a;"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('desktop.layouts.app')

@section('title', 'Dasbor - DompetKito')
@section('page-heading', 'Ringkasan & Grafik Keuangan')

@section('content')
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
    .dash-charts { display: grid; grid-template-columns: 1.6fr 1fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .dash-charts { grid-template-columns: 1fr; } }
    .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
    .chart-title { font-size: 17px; font-weight: bold; margin: 0; color: #4b2926; }
    .chart-sub { font-size: 12px; color: #8a7b73; margin: 4px 0 0; }
    .canvas-box { position: relative; height: 290px; width: 100%; }
</style>

<!-- 3 Kartu Ringkasan Utama -->
<div class="stats-grid">
    <div class="stat-card highlight">
        <span class="stat-label">Total Saldo Semua Kantong</span>
        <p class="stat-value">Rp 2.750.000</p>
        <span class="stat-badge">3 Kantong Aktif</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Pemasukan Bulan Ini</span>
        <p class="stat-value" style="color: #059669;">+ Rp 2.500.000</p>
        <span class="stat-badge">Desember 2026</span>
    </div>
    <div class="stat-card">
        <span class="stat-label">Pengeluaran Bulan Ini</span>
        <p class="stat-value" style="color: #dc2626;">- Rp 1.050.000</p>
        <span class="stat-badge">42% dari pemasukan</span>
    </div>
</div>

<!-- Area 2 Grafik Visual (SVG & CSS Murni - Tanpa CDN) -->
<div class="dash-charts">
    <!-- Grafik 1: Tren Pemasukan vs Pengeluaran -->
    <div class="content-card">
        <div class="chart-header">
            <div>
                <h3 class="chart-title">Tren Pemasukan vs Pengeluaran</h3>
                <p class="chart-sub">Perbandingan arus kas 6 bulan terakhir</p>
            </div>
            <a href="/transaksi" style="font-size: 13px; padding: 8px 14px; background: #4b2926; color: #fffaf2; border-radius: 10px; text-decoration: none; font-weight: bold;">+ Catat Transaksi</a>
        </div>

        <div style="display: flex; align-items: flex-end; justify-content: space-between; height: 220px; padding: 20px 16px 10px; border-bottom: 2px solid #e8dfd3; gap: 12px;">
            <!-- Jul -->
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: flex-end; gap: 6px; height: 170px;">
                    <div title="Pemasukan: Rp 2.100.000" style="width: 18px; height: 84%; background: #10b981; border-radius: 6px 6px 0 0;"></div>
                    <div title="Pengeluaran: Rp 1.200.000" style="width: 18px; height: 48%; background: #4b2926; border-radius: 6px 6px 0 0;"></div>
                </div>
                <span style="font-size: 12px; color: #8a7b73; font-weight: bold;">Jul</span>
            </div>
            <!-- Agu -->
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: flex-end; gap: 6px; height: 170px;">
                    <div title="Pemasukan: Rp 2.300.000" style="width: 18px; height: 92%; background: #10b981; border-radius: 6px 6px 0 0;"></div>
                    <div title="Pengeluaran: Rp 1.450.000" style="width: 18px; height: 58%; background: #4b2926; border-radius: 6px 6px 0 0;"></div>
                </div>
                <span style="font-size: 12px; color: #8a7b73; font-weight: bold;">Agu</span>
            </div>
            <!-- Sep -->
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: flex-end; gap: 6px; height: 170px;">
                    <div title="Pemasukan: Rp 2.000.000" style="width: 18px; height: 80%; background: #10b981; border-radius: 6px 6px 0 0;"></div>
                    <div title="Pengeluaran: Rp 1.100.000" style="width: 18px; height: 44%; background: #4b2926; border-radius: 6px 6px 0 0;"></div>
                </div>
                <span style="font-size: 12px; color: #8a7b73; font-weight: bold;">Sep</span>
            </div>
            <!-- Okt -->
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: flex-end; gap: 6px; height: 170px;">
                    <div title="Pemasukan: Rp 2.400.000" style="width: 18px; height: 96%; background: #10b981; border-radius: 6px 6px 0 0;"></div>
                    <div title="Pengeluaran: Rp 1.300.000" style="width: 18px; height: 52%; background: #4b2926; border-radius: 6px 6px 0 0;"></div>
                </div>
                <span style="font-size: 12px; color: #8a7b73; font-weight: bold;">Okt</span>
            </div>
            <!-- Nov -->
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: flex-end; gap: 6px; height: 170px;">
                    <div title="Pemasukan: Rp 2.200.000" style="width: 18px; height: 88%; background: #10b981; border-radius: 6px 6px 0 0;"></div>
                    <div title="Pengeluaran: Rp 1.150.000" style="width: 18px; height: 46%; background: #4b2926; border-radius: 6px 6px 0 0;"></div>
                </div>
                <span style="font-size: 12px; color: #8a7b73; font-weight: bold;">Nov</span>
            </div>
            <!-- Des -->
            <div style="flex: 1; display: flex; flex-direction: column; align-items: center; gap: 8px;">
                <div style="display: flex; align-items: flex-end; gap: 6px; height: 170px;">
                    <div title="Pemasukan: Rp 2.500.000" style="width: 18px; height: 100%; background: #10b981; border-radius: 6px 6px 0 0;"></div>
                    <div title="Pengeluaran: Rp 1.050.000" style="width: 18px; height: 42%; background: #4b2926; border-radius: 6px 6px 0 0;"></div>
                </div>
                <span style="font-size: 12px; color: #8a7b73; font-weight: bold;">Des</span>
            </div>
        </div>

        <div style="display: flex; justify-content: center; gap: 24px; margin-top: 16px; font-size: 13px;">
            <span style="display: flex; align-items: center; gap: 8px;"><i style="width: 12px; height: 12px; background: #10b981; border-radius: 3px; display: inline-block;"></i> Pemasukan</span>
            <span style="display: flex; align-items: center; gap: 8px;"><i style="width: 12px; height: 12px; background: #4b2926; border-radius: 3px; display: inline-block;"></i> Pengeluaran</span>
        </div>
    </div>

    <!-- Grafik 2: Proporsi Pengeluaran (Donut CSS Conic-Gradient) -->
    <div class="content-card">
        <div class="chart-header">
            <div>
                <h3 class="chart-title">Proporsi Pengeluaran</h3>
                <p class="chart-sub">Berdasarkan kategori bulan ini</p>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 10px 0;">
            <div style="width: 180px; height: 180px; border-radius: 50%; background: conic-gradient(#4b2926 0% 52%, #c58f56 52% 81%, #e4c99e 81% 100%); display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                <div style="width: 112px; height: 112px; border-radius: 50%; background: #fffdf9; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                    <span style="font-size: 11px; color: #8a7b73;">Total Keluar</span>
                    <strong style="font-size: 14px; color: #4b2926;">Rp 1,05 Jt</strong>
                </div>
            </div>

            <div style="width: 100%; display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                <div style="display: flex; justify-content: space-between;">
                    <span><i style="width: 10px; height: 10px; background: #4b2926; border-radius: 50%; display: inline-block; margin-right: 6px;"></i>Makanan & Minuman</span>
                    <strong>52%</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span><i style="width: 10px; height: 10px; background: #c58f56; border-radius: 50%; display: inline-block; margin-right: 6px;"></i>Transportasi</span>
                    <strong>29%</strong>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span><i style="width: 10px; height: 10px; background: #e4c99e; border-radius: 50%; display: inline-block; margin-right: 6px;"></i>Kebutuhan Kuliah</span>
                    <strong>19%</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

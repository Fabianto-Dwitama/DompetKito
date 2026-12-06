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

<!-- Area 2 Grafik Visual -->
<div class="dash-charts">
    <div class="content-card">
        <div class="chart-header">
            <div>
                <h3 class="chart-title">Tren Pemasukan vs Pengeluaran</h3>
                <p class="chart-sub">Perbandingan arus kas 6 bulan terakhir</p>
            </div>
            <a href="/transaksi" style="font-size: 13px; padding: 8px 14px;">+ Catat Transaksi</a>
        </div>
        <div class="canvas-box">
            <canvas id="arusKasChart"></canvas>
        </div>
    </div>

    <div class="content-card">
        <div class="chart-header">
            <div>
                <h3 class="chart-title">Proporsi Pengeluaran</h3>
                <p class="chart-sub">Berdasarkan kategori bulan ini</p>
            </div>
        </div>
        <div class="canvas-box">
            <canvas id="kategoriDonutChart"></canvas>
        </div>
    </div>
</div>

<script src="https://jsdelivr.net"></script>
<script>
    new Chart(document.getElementById('arusKasChart'), {
        type: 'bar',
        data: {
            labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: 'Pemasukan',
                    data:,
                    backgroundColor: '#10b981',
                    borderRadius: 6
                },
                {
                    label: 'Pengeluaran',
                    data:,
                    backgroundColor: '#4b2926',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('kategoriDonutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Makanan & Minuman', 'Transportasi', 'Kebutuhan Kuliah'],
            datasets: [{
                data:,
                backgroundColor: ['#4b2926', '#c58f56', '#e4c99e'],
                borderWidth: 2,
                borderColor: '#fffdf9'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection

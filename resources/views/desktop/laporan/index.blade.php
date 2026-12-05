<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan Bulanan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <h2>Laporan Keuangan Bulanan</h2>
    <a href="{{ route('dashboard') }}">Dasbor</a> |
    <a href="{{ route('kantong.index') }}">Kelola Kantong</a> |
    <a href="{{ route('kategori.index') }}">Kelola Kategori</a> |
    <a href="{{ route('transaksi.index') }}">Transaksi</a>
    <hr>

    <h3>Filter Periode</h3>
    <form method="GET" action="{{ route('laporan.index') }}">
        <select name="bulan">
            @foreach($daftarBulan as $angkaBulan => $namaBulan)
                <option value="{{ $angkaBulan }}" {{ $bulan == $angkaBulan ? 'selected' : '' }}>
                    {{ $namaBulan }}
                </option>
            @endforeach
        </select>

        <select name="tahun">
            @foreach($daftarTahun as $thn)
                <option value="{{ $thn }}" {{ $tahun == $thn ? 'selected' : '' }}>
                    {{ $thn }}
                </option>
            @endforeach
        </select>

        <button type="submit">Tampilkan</button>
    </form>

    <hr>

    <h3>Rekap {{ $daftarBulan[$bulan] }} {{ $tahun }}</h3>
    <ul>
        <li><strong>Total Pemasukan:</strong> Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</li>
        <li><strong>Total Pengeluaran:</strong> Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</li>
        <li>
            <strong>Selisih (Surplus / Defisit):</strong>
            <span style="color: {{ $selisih >= 0 ? 'green' : 'red' }};">
                Rp {{ number_format($selisih, 0, ',', '.') }}
            </span>
        </li>
    </ul>

    <hr>

    <h3>Rincian Pengeluaran per Kategori</h3>
    @if($rekapKategori->isEmpty())
        <p>Belum ada data pengeluaran pada periode ini.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Total Pengeluaran</th>
                    <th>Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rekapKategori as $item)
                    <tr>
                        <td>{{ $item['nama'] }}</td>
                        <td>Rp {{ number_format($item['total'], 0, ',', '.') }}</td>
                        <td>{{ $item['persentase'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="max-width: 400px; margin-top: 20px;">
            <canvas id="chartKategori"></canvas>
        </div>
    @endif

    <hr>

    <h3>Grafik Tren Pemasukan vs Pengeluaran Tahun {{ $tahun }}</h3>
    <div style="max-width: 700px;">
        <canvas id="chartTahunan"></canvas>
    </div>

    <script>
        // 1. Grafik Donut Pengeluaran per Kategori
        const kategoriLabels = @json($chartKategoriLabels);
        const kategoriData = @json($chartKategoriData);

        if (kategoriLabels.length > 0) {
            new Chart(document.getElementById('chartKategori'), {
                type: 'doughnut',
                data: {
                    labels: kategoriLabels,
                    datasets: [{
                        data: kategoriData,
                        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40']
                    }]
                }
            });
        }

        // 2. Grafik Batang Tren 12 Bulan
        new Chart(document.getElementById('chartTahunan'), {
            type: 'bar',
            data: {
                labels: @json($chartBulanLabels),
                datasets: [
                    {
                        label: 'Pemasukan (Rp)',
                        data: @json($chartPemasukanBulanan),
                        backgroundColor: '#4BC0C0'
                    },
                    {
                        label: 'Pengeluaran (Rp)',
                        data: @json($chartPengeluaranBulanan),
                        backgroundColor: '#FF6384'
                    }
                ]
            }
        });
    </script>
</body>
</html>
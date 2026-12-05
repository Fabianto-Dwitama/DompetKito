<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanController extends Controller
{
    /**
     * Menampilkan rekap laporan bulanan/tahunan dan menyiapkan data grafik
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil filter bulan & tahun dari URL (default: bulan & tahun saat ini)
        $bulan = (int) $request->input('bulan', date('n'));
        $tahun = (int) $request->input('tahun', date('Y'));

        // Pastikan angka bulan valid (1 - 12)
        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('n');
        }

        // 1. Query transaksi pada bulan & tahun yang dipilih
        $transaksiBulanIni = $user->transaksis()
            ->with('kategori')
            ->whereMonth('tanggal_transaksi', $bulan)
            ->whereYear('tanggal_transaksi', $tahun)
            ->get();

        // 2. Rumus Rekap Utama (Pemasukan, Pengeluaran, dan Selisih)
        $totalPemasukan = $transaksiBulanIni->where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = $transaksiBulanIni->where('jenis', 'pengeluaran')->sum('nominal');
        $selisih = $totalPemasukan - $totalPengeluaran;

        // 3. Rekap & Data Grafik Pengeluaran per Kategori (Pie / Donut Chart)
        $rekapKategori = $transaksiBulanIni
            ->where('jenis', 'pengeluaran')
            ->groupBy('kategori_id')
            ->map(function ($items) use ($totalPengeluaran) {
                $nominal = $items->sum('nominal');
                $persentase = $totalPengeluaran > 0
                    ? round(($nominal / $totalPengeluaran) * 100, 1)
                    : 0;

                return [
                    'nama' => $items->first()->kategori->nama ?? 'Tanpa Kategori',
                    'total' => $nominal,
                    'persentase' => $persentase,
                ];
            })
            ->sortByDesc('total')
            ->values();

        // Pisahkan menjadi array Label & Data agar siap langsung dipakai library grafik (Chart.js / ApexCharts)
        $chartKategoriLabels = $rekapKategori->pluck('nama')->toArray();
        $chartKategoriData = $rekapKategori->pluck('total')->map(fn ($val) => (float) $val)->toArray();

        // 4. Data Grafik Tren 12 Bulan pada Tahun Terpilih (Bar / Line Chart)
        $transaksiTahunIni = $user->transaksis()
            ->whereYear('tanggal_transaksi', $tahun)
            ->get();

        $chartBulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartPemasukanBulanan = [];
        $chartPengeluaranBulanan = [];

        for ($m = 1; $m <= 12; $m++) {
            $transaksiPerBulan = $transaksiTahunIni->filter(function ($item) use ($m) {
                return (int) $item->tanggal_transaksi->format('n') === $m;
            });

            $chartPemasukanBulanan[] = (float) $transaksiPerBulan->where('jenis', 'pemasukan')->sum('nominal');
            $chartPengeluaranBulanan[] = (float) $transaksiPerBulan->where('jenis', 'pengeluaran')->sum('nominal');
        }

        // 5. Daftar tahun yang tersedia di database user untuk dropdown filter
        $daftarTahun = $user->transaksis()
            ->pluck('tanggal_transaksi')
            ->map(fn ($tgl) => (int) $tgl->format('Y'))
            ->push((int) date('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        // Daftar nama bulan dalam Bahasa Indonesia
        $daftarBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return $this->renderView('laporan.index', compact(
            'bulan',
            'tahun',
            'daftarBulan',
            'daftarTahun',
            'totalPemasukan',
            'totalPengeluaran',
            'selisih',
            'rekapKategori',
            'chartKategoriLabels',
            'chartKategoriData',
            'chartBulanLabels',
            'chartPemasukanBulanan',
            'chartPengeluaranBulanan'
        ));
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $kantongs = $user->kantongs()->latest()->get();
        $totalSaldo = $kantongs->sum('saldo');

        $totalPemasukan = $user->transaksis()
            ->where('jenis', 'pemasukan')
            ->whereMonth('tanggal_transaksi', $bulanIni)
            ->whereYear('tanggal_transaksi', $tahunIni)
            ->sum('nominal');

        $totalPengeluaran = $user->transaksis()
            ->where('jenis', 'pengeluaran')
            ->whereMonth('tanggal_transaksi', $bulanIni)
            ->whereYear('tanggal_transaksi', $tahunIni)
            ->sum('nominal');

        $transaksiTerbaru = $user->transaksis()
            ->with(['kantong', 'kategori'])
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return $this->renderView('dashboard', compact(
            'kantongs',
            'totalSaldo',
            'totalPemasukan',
            'totalPengeluaran',
            'transaksiTerbaru'
        ));
    }
}
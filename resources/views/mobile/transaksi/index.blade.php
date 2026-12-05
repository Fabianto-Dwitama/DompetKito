@extends('mobile.layouts.app')
@section('title', 'Transaksi - DompetKito')
@section('content')
    <div class="bg-[#5C3419] text-white px-5 pt-6 pb-8 rounded-b-[28px]">
        <h1 class="text-lg font-extrabold">Riwayat Transaksi</h1>
        <p class="text-xs text-[#DFB88F] mt-0.5">Catatan pemasukan & pengeluaran Anda</p>
    </div>
    <div class="px-4 pt-5 space-y-4">
        <div class="flex gap-2">
            <span class="px-3.5 py-1.5 rounded-full bg-[#5C3419] text-white text-xs font-bold">Semua</span>
            <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#EADFD3] text-[#6E4D38] text-xs font-semibold">Pengeluaran</span>
            <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#EADFD3] text-[#6E4D38] text-xs font-semibold">Pemasukan</span>
        </div>
        <div class="bg-white rounded-3xl p-4 shadow-sm border border-[#EADFD3] divide-y divide-[#F6F0E8]">
            <div class="py-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#F3E6D8] flex items-center justify-center text-lg">🍜</div>
                    <div>
                        <p class="text-sm font-bold text-[#3B2314]">Makan Siang</p>
                        <p class="text-[11px] text-[#8C6D58]">03 Des 2026 • Kantong Harian</p>
                    </div>
                </div>
                <p class="text-sm font-bold text-rose-600">-Rp 25.000</p>
            </div>
            <div class="py-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#F3E6D8] flex items-center justify-center text-lg">⛽</div>
                    <div>
                        <p class="text-sm font-bold text-[#3B2314]">Isi Bensin</p>
                        <p class="text-[11px] text-[#8C6D58]">03 Des 2026 • Kantong Harian</p>
                    </div>
                </div>
                <p class="text-sm font-bold text-rose-600">-Rp 40.000</p>
            </div>
            <div class="pt-3 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center text-lg">💰</div>
                    <div>
                        <p class="text-sm font-bold text-[#3B2314]">Uang Bulanan</p>
                        <p class="text-[11px] text-[#8C6D58]">01 Des 2026 • Rekening Utama</p>
                    </div>
                </div>
                <p class="text-sm font-bold text-emerald-600">+Rp 1.500.000</p>
            </div>
        </div>
    </div>
@endsection
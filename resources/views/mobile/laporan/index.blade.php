@extends('mobile.layouts.app')
@section('title', 'Laporan - DompetKito')
@section('content')
    <div class="bg-[#5C3419] text-white px-5 pt-6 pb-8 rounded-b-[28px]">
        <h1 class="text-lg font-extrabold">Laporan Keuangan</h1>
        <p class="text-xs text-[#DFB88F] mt-0.5">Ringkasan arus kas Desember 2026</p>
    </div>
    <div class="px-4 pt-5 space-y-4">
        <div class="bg-white rounded-3xl p-5 shadow-sm border border-[#EADFD3] space-y-4">
            <div class="flex justify-between items-center">
                <span class="text-xs font-bold text-[#6E4D38]">Rasio Pengeluaran</span>
                <span class="text-xs font-extrabold text-[#5C3419] bg-[#F3E6D8] px-2.5 py-1 rounded-lg">42% dari Pemasukan</span>
            </div>
            <div class="space-y-3">
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span>🍜 Makanan & Minuman</span>
                        <span>Rp 550.000 (52%)</span>
                    </div>
                    <div class="w-full bg-[#F3E6D8] h-2.5 rounded-full overflow-hidden">
                        <div class="bg-[#5C3419] h-full rounded-full" style="width: 52%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span>⛽ Transportasi</span>
                        <span>Rp 300.000 (29%)</span>
                    </div>
                    <div class="w-full bg-[#F3E6D8] h-2.5 rounded-full overflow-hidden">
                        <div class="bg-[#A67856] h-full rounded-full" style="width: 29%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span>📚 Kuliah & Lainnya</span>
                        <span>Rp 200.000 (19%)</span>
                    </div>
                    <div class="w-full bg-[#F3E6D8] h-2.5 rounded-full overflow-hidden">
                        <div class="bg-[#DFB88F] h-full rounded-full" style="width: 19%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('mobile.layouts.app')
@section('title', 'Kantong - DompetKito')
@section('content')
    <div class="bg-[#5C3419] text-white px-5 pt-6 pb-8 rounded-b-[28px] flex items-center justify-between">
        <div>
            <h1 class="text-lg font-extrabold">Kantong Saya</h1>
            <p class="text-xs text-[#DFB88F] mt-0.5">Kelola pembagian saldo Anda</p>
        </div>
        <button type="button" class="bg-[#DFB88F] text-[#3B2314] text-xs font-bold px-3.5 py-2 rounded-xl shadow">+ Kantong</button>
    </div>
    <div class="px-4 pt-5 space-y-3">
        <div class="bg-white rounded-3xl p-4 shadow-sm border border-[#EADFD3] flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#5C3419] text-white flex items-center justify-center text-xl">👛</div>
                <div>
                    <p class="text-sm font-bold text-[#3B2314]">Kantong Harian</p>
                    <p class="text-xs text-[#8C6D58]">Makan, transport & jajan</p>
                </div>
            </div>
            <p class="text-sm font-extrabold text-[#3B2314]">Rp 450.000</p>
        </div>
        <div class="bg-white rounded-3xl p-4 shadow-sm border border-[#EADFD3] flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#DFB88F] text-[#3B2314] flex items-center justify-center text-xl">🏦</div>
                <div>
                    <p class="text-sm font-bold text-[#3B2314]">Dana Darurat</p>
                    <p class="text-xs text-[#8C6D58]">Target Rp 1.150.000 (65%)</p>
                </div>
            </div>
            <p class="text-sm font-extrabold text-[#3B2314]">Rp 750.000</p>
        </div>
        <div class="bg-white rounded-3xl p-4 shadow-sm border border-[#EADFD3] flex items-center justify-between">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-[#F3E6D8] text-[#5C3419] flex items-center justify-center text-xl">🎓</div>
                <div>
                    <p class="text-sm font-bold text-[#3B2314]">Kuliah & Lab</p>
                    <p class="text-xs text-[#8C6D58]">Kebutuhan semester</p>
                </div>
            </div>
            <p class="text-sm font-extrabold text-[#3B2314]">Rp 250.000</p>
        </div>
    </div>
@endsection
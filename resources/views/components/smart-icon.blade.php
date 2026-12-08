@props(['name' => '', 'type' => 'kantong', 'class' => 'w-5 h-5'])

@php
    $text = strtolower(trim($name));
@endphp

@if($type === 'kantong')
    {{-- 1. GOPAY --}}
    @if(str_contains($text, 'gopay') || str_contains($text, 'go-pay'))
        <span class="w-full h-full rounded-xl bg-[#00AED6] text-white flex items-center justify-center shadow-xs" title="GoPay">
            <svg class="{{ $class }}" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 3a9 9 0 1 0 9 9h-3a6 6 0 1 1-6-6V3zm4.5 2.5a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/>
            </svg>
        </span>

    {{-- 2. DANA --}}
    @elseif(str_contains($text, 'dana'))
        <span class="w-full h-full rounded-xl bg-[#118EEA] text-white flex items-center justify-center shadow-xs" title="DANA">
            <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 9c3.5-2 6.5 2 10 0s4.5-1 6 0v7c-1.5-1-2.5-2-6 0s-6.5-2-10 0V9z"/>
            </svg>
        </span>

    {{-- 3. OVO --}}
    @elseif(str_contains($text, 'ovo'))
        <span class="w-full h-full rounded-xl bg-[#4C3494] text-white flex items-center justify-center shadow-xs" title="OVO">
            <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                <circle cx="12" cy="12" r="6.5"/>
            </svg>
        </span>

    {{-- 4. SHOPEEPAY --}}
    @elseif(str_contains($text, 'shopee') || str_contains($text, 'spay'))
        <span class="w-full h-full rounded-xl bg-[#EE4D2D] text-white flex items-center justify-center shadow-xs" title="ShopeePay">
            <svg class="{{ $class }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 8h12l-.8 11H6.8L6 8zm3-1a3 3 0 016 0"/>
            </svg>
        </span>

    {{-- 5. BCA --}}
    @elseif(str_contains($text, 'bca'))
        <span class="w-full h-full rounded-xl bg-[#005BAA] text-white flex items-center justify-center font-extrabold text-[10px] tracking-tighter shadow-xs">BCA</span>

    {{-- 6. BRI --}}
    @elseif(str_contains($text, 'bri'))
        <span class="w-full h-full rounded-xl bg-[#00529C] text-white flex items-center justify-center font-extrabold text-[10px] tracking-tighter shadow-xs">BRI</span>

    {{-- 7. BNI --}}
    @elseif(str_contains($text, 'bni'))
        <span class="w-full h-full rounded-xl bg-[#F15A23] text-white flex items-center justify-center font-extrabold text-[10px] tracking-tighter shadow-xs">BNI</span>

    {{-- 8. MANDIRI --}}
    @elseif(str_contains($text, 'mandiri'))
        <span class="w-full h-full rounded-xl bg-[#003D79] text-[#FFB81C] flex items-center justify-center font-extrabold text-[9px] tracking-tight shadow-xs">MDR</span>

    {{-- 9. SEABANK --}}
    @elseif(str_contains($text, 'seabank'))
        <span class="w-full h-full rounded-xl bg-[#FF6600] text-white flex items-center justify-center font-extrabold text-[10px] tracking-tighter shadow-xs">SEA</span>

    {{-- 10. BANK JAGO --}}
    @elseif(str_contains($text, 'jago'))
        <span class="w-full h-full rounded-xl bg-[#FDB813] text-[#2B1B54] flex items-center justify-center font-extrabold text-[9px] tracking-tight shadow-xs">JAGO</span>

    {{-- 11. BANK JAMBI --}}
    @elseif(str_contains($text, 'jambi'))
        <span class="w-full h-full rounded-xl bg-[#006837] text-[#FACC15] flex items-center justify-center font-extrabold text-[9px] tracking-tight shadow-xs">JMB</span>

    {{-- 12. REKENING / BANK UMUM --}}
    @elseif(str_contains($text, 'bank') || str_contains($text, 'rekening') || str_contains($text, 'atm'))
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
        </svg>

    {{-- 13. TABUNGAN / DARURAT --}}
    @elseif(str_contains($text, 'tabung') || str_contains($text, 'darurat') || str_contains($text, 'simpan') || str_contains($text, 'invest'))
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>

    {{-- DEFAULT: DOMPET TUNAI --}}
    @else
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
    @endif

@else
    {{-- KATEGORI & CATATAN TRANSAKSI --}}
    @if(str_contains($text, 'makan') || str_contains($text, 'minum') || str_contains($text, 'kopi') || str_contains($text, 'jajan') || str_contains($text, 'sarapan') || str_contains($text, 'nasi') || str_contains($text, 'konsumsi') || str_contains($text, 'warung') || str_contains($text, 'ayam') || str_contains($text, 'bakso') || str_contains($text, 'mie') || str_contains($text, 'snack') || str_contains($text, 'es '))
        {{-- Makanan & Minuman (Sendok & Garpu) --}}
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 2v20"/>
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/>
        </svg>
    @elseif(str_contains($text, 'bensin') || str_contains($text, 'transport') || str_contains($text, 'motor') || str_contains($text, 'mobil') || str_contains($text, 'ojek') || str_contains($text, 'grab') || str_contains($text, 'gojek') || str_contains($text, 'parkir') || str_contains($text, 'pertalite') || str_contains($text, 'pertamax'))
        {{-- Transportasi --}}
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 5h8m-4 5v2m-6-2h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2zm1 0v2m10-2v2"/>
        </svg>
    @elseif(str_contains($text, 'kuliah') || str_contains($text, 'buku') || str_contains($text, 'print') || str_contains($text, 'skripsi') || str_contains($text, 'belajar') || str_contains($text, 'kursus') || str_contains($text, 'kampus') || str_contains($text, 'tugas'))
        {{-- Kuliah & Pendidikan --}}
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
    @elseif(str_contains($text, 'belanja') || str_contains($text, 'baju') || str_contains($text, 'kebutuhan') || str_contains($text, 'mart') || str_contains($text, 'grocer') || str_contains($text, 'laundry') || str_contains($text, 'sabun'))
        {{-- Belanja & Kebutuhan --}}
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
    @elseif(str_contains($text, 'tagihan') || str_contains($text, 'listrik') || str_contains($text, 'air') || str_contains($text, 'kuota') || str_contains($text, 'wifi') || str_contains($text, 'pulsa') || str_contains($text, 'kos') || str_contains($text, 'internet') || str_contains($text, 'token'))
        {{-- Tagihan & Utilitas --}}
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
    @elseif(str_contains($text, 'gaji') || str_contains($text, 'bulanan') || str_contains($text, 'bonus') || str_contains($text, 'saku') || str_contains($text, 'kiriman') || str_contains($text, 'freelance') || str_contains($text, 'masuk') || str_contains($text, 'transfer'))
        {{-- Pemasukan --}}
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    @else
        {{-- Default --}}
        <svg class="{{ $class }}" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
        </svg>
    @endif
@endif
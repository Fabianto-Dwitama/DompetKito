<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Memilih tampilan folder 'mobile.' atau 'desktop.' secara otomatis atau via ?mode=
     */
    protected function renderView(string $viewName, array $data = [])
    {
        // 1. Jika di URL ada ?mode=mobile atau ?mode=desktop, simpan pilihannya ke session
        if (request()->has('mode')) {
            session(['ui_mode' => request('mode') === 'mobile' ? 'mobile' : 'desktop']);
        }

        // 2. Gunakan mode pilihan manual jika tersimpan di session, jika tidak deteksi perangkat
        if (session()->has('ui_mode')) {
            $prefix = session('ui_mode');
        } else {
            $userAgent = request()->header('User-Agent', '');
            $isMobile = preg_match('/(android|iphone|ipad|ipod|blackberry|windows phone|mobile)/i', $userAgent);
            $prefix = $isMobile ? 'mobile' : 'desktop';
        }

        return view("{$prefix}.{$viewName}", $data);
    }
}
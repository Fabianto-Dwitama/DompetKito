@extends('mobile.layouts.app')

@section('title', 'Akun Saya - DompetKito')

@section('content')
<div>
    {{-- Header Cokelat Espresso (Gaya Referensi) --}}
    <div class="bg-[#5C3419] text-white px-5 pt-6 pb-20 rounded-b-[32px]">
        <div class="flex items-center justify-between mb-5">
            <span class="text-sm font-semibold tracking-wide text-[#F3E6D8]">DompetKito</span>
            <a href="{{ route('profile.edit') }}?mode=desktop"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#FBF9F6] hover:bg-[#F3E6D8] active:scale-95 text-[#5C3419] text-xs font-bold shadow-sm transition"
               title="Beralih ke tampilan Desktop">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span>Versi Desktop</span>
            </a>
        </div>

        {{-- Identitas Pengguna di Header --}}
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-[#764626] border border-[#96613D] flex items-center justify-center text-2xl font-bold text-[#FBF9F6] shadow-inner shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <h1 class="text-lg font-bold text-white truncate">{{ $user->name }}</h1>
                <p class="text-xs text-[#E4D1BE] truncate mt-0.5">{{ $user->email }}</p>
                <span class="inline-block mt-2 px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-[#DFB88F] text-[#3B2314] capitalize">
                    Akun {{ $user->role }}
                </span>
            </div>
        </div>
    </div>

    {{-- Konten Kartu Bertumpuk di Atas Header --}}
    <div class="px-5 -mt-12 space-y-4">

        {{-- Kartu 1: Ubah Informasi Pribadi --}}
        <div class="bg-white rounded-3xl p-5 shadow-[0_6px_24px_rgba(92,52,25,0.07)] border border-[#EFE6DC]">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-8 h-8 rounded-xl bg-[#F5E9DC] text-[#5C3419] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[#3B2314]">Informasi Pribadi</h2>
                    <p class="text-[11px] text-[#8C7564]">Perbarui nama dan alamat email akunmu</p>
                </div>
            </div>

            @if (session('success_profile'))
                <div class="mb-4 p-3 rounded-2xl bg-[#EEF6EE] border border-[#C6E0C6] text-xs text-[#2D6A32] font-medium">
                    {{ session('success_profile') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                    @error('name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full py-3.5 px-4 bg-[#5C3419] hover:bg-[#492812] active:scale-[0.99] text-white text-sm font-semibold rounded-2xl shadow-sm transition">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>

        {{-- Kartu 2: Ubah Kata Sandi --}}
        <div class="bg-white rounded-3xl p-5 shadow-[0_6px_24px_rgba(92,52,25,0.07)] border border-[#EFE6DC]">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-8 h-8 rounded-xl bg-[#F5E9DC] text-[#5C3419] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-[#3B2314]">Keamanan & Kata Sandi</h2>
                    <p class="text-[11px] text-[#8C7564]">Gunakan minimal 6 karakter</p>
                </div>
            </div>

            @if (session('success_password'))
                <div class="mb-4 p-3 rounded-2xl bg-[#EEF6EE] border border-[#C6E0C6] text-xs text-[#2D6A32] font-medium">
                    {{ session('success_password') }}
                </div>
            @endif

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Kata Sandi Lama</label>
                    <input type="password" id="current_password" name="current_password" placeholder="Masukkan kata sandi saat ini" required
                        class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                    @error('current_password')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required
                        class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                    @error('password')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru" required
                        class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                </div>

                <button type="submit"
                    class="w-full py-3.5 px-4 bg-[#DFB88F] hover:bg-[#D4A778] active:scale-[0.99] text-[#3B2314] text-sm font-bold rounded-2xl shadow-sm transition">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>

        {{-- Kartu 3: Tombol Keluar (Logout) --}}
        <div class="pt-1 pb-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full py-3.5 px-4 bg-[#FDF2F2] hover:bg-[#FCE4E4] border border-[#F5CACA] active:scale-[0.99] text-[#B93838] text-sm font-semibold rounded-2xl transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1" />
                    </svg>
                    Keluar dari Akun (Logout)
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
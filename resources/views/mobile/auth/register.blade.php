<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Daftar Akun - DompetKito</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-[#EDE7DF] text-[#3B2314] antialiased selection:bg-[#5C3419] selection:text-white"
    style="background-image: linear-gradient(rgba(237, 231, 223, 0.35), rgba(237, 231, 223, 0.35)), url('{{ asset('images/wallet-login.png') }}'); background-size: cover; background-position: center; background-attachment: fixed;"
>

    <div class="min-h-screen max-w-md mx-auto bg-[#FBF9F6] shadow-xl flex flex-col pb-8">

        {{-- Header Cokelat Espresso --}}
        <div class="bg-[#5C3419] text-white px-6 pt-6 pb-20 rounded-b-[32px]">
            <div class="flex items-center justify-between mb-6">
                <a href="{{ route('login') }}?mode=mobile"
                   class="inline-flex items-center gap-1.5 text-xs font-medium text-[#F3E6D8] hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali
                </a>
                <span class="px-3 py-1.5 rounded-full bg-[#764626] text-[#F3E6D8] text-xs font-medium select-none">
                    Versi Mobile
                </span>
            </div>

            <h1 class="text-2xl font-bold text-white">Buat Akun Baru</h1>
            <p class="text-xs text-[#E4D1BE] mt-1">Mulai atur kantong dan catatan keuanganmu dengan mudah.</p>
        </div>

        {{-- Kartu Form Pendaftaran --}}
        <div class="px-5 -mt-12 flex-1">
            <div class="bg-white rounded-3xl p-6 shadow-[0_6px_24px_rgba(92,52,25,0.08)] border border-[#EFE6DC]">

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required autofocus
                            class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                        @error('name')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                            class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                        @error('email')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Kata Sandi</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required
                            class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                        @error('password')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-[#5C3419] mb-1.5">Ulangi Kata Sandi</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ketik ulang kata sandi" required
                            class="w-full px-4 py-3 text-sm bg-[#FBF9F6] text-[#3B2314] rounded-2xl border border-[#E5D9CC] focus:bg-white focus:border-[#5C3419] focus:ring-2 focus:ring-[#DFB88F]/50 outline-none transition">
                    </div>

                    <button type="submit"
                        class="w-full py-3.5 px-4 mt-2 bg-[#5C3419] hover:bg-[#492812] active:scale-[0.99] text-white text-sm font-bold rounded-2xl shadow-md transition">
                        Daftar Akun
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-[#EFE6DC] text-center">
                    <p class="text-xs text-[#8C7564]">
                        Sudah punya akun?
                        <a href="{{ route('login') }}?mode=mobile" class="font-bold text-[#5C3419] hover:underline ml-1">
                            Login di sini
                        </a>
                    </p>
                    <p style="margin-top: 12px; text-align: center;">
                        <a href="{{ route('register', ['mode' => 'Desktop']) }}"
                        style="color: #70433c; font-size: 13px; text-decoration: underline;">
                            Beralih ke Versi Desktop
                        </a>
                    </p>
                </div>
            </div>
        </div>

    </div>

</body>
</html>

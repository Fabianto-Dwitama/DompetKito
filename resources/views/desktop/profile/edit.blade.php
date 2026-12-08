@extends('desktop.layouts.app')

@section('title', 'Profil Saya - DompetKito')
@section('page-heading', 'Profil & Keamanan Akun')

@section('content')
<style>
    .profile-wrap { max-width: 960px; }
    .profile-banner {
        background: linear-gradient(135deg, #5C3419 0%, #3B2314 100%);
        color: #FFFFFF;
        border-radius: 20px;
        padding: 20px 24px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        box-shadow: 0 8px 24px rgba(59, 35, 20, 0.12);
    }
    .profile-user { display: flex; align-items: center; gap: 14px; }
    .profile-avatar-lg {
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: #DFB88F;
        color: #3B2314;
        font-size: 20px;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .profile-name { margin: 0 0 2px; font-size: 18px; font-weight: 800; }
    .profile-email { margin: 0; font-size: 13px; color: #DFB88F; }
    .role-badge {
        padding: 5px 12px;
        border-radius: 99px;
        background: rgba(255, 255, 255, 0.14);
        color: #F3E6D8;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
        align-items: start;
    }
    @media (max-width: 900px) { .profile-grid { grid-template-columns: 1fr; } }

    .p-card-head { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #F3ECE2; }
    .p-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #F3E6D8;
        color: #5C3419;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .p-title { margin: 0; font-size: 16px; font-weight: 800; color: #3B2314; }
    .p-sub { margin: 2px 0 0; font-size: 12px; color: #8C6D58; }

    .form-group { margin-bottom: 14px; }
    .form-label { display: block; font-size: 12px; font-weight: 700; margin-bottom: 6px; color: #3B2314; }
    .form-control {
        width: 100%;
        padding: 10px 13px;
        border: 1px solid #EADFD3;
        border-radius: 12px;
        background: #FBF9F6;
        color: #3B2314;
        font-family: inherit;
        font-size: 13px;
    }
    .form-control:focus { outline: none; border-color: #5C3419; background: #FFFFFF; }
    .btn-save {
        padding: 10px 18px;
        border: none;
        border-radius: 12px;
        background: #5C3419;
        color: #FFFFFF;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 4px;
    }
    .btn-save:hover { background: #472813; }
    .alert-ok { padding: 11px 15px; border-radius: 12px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; margin-bottom: 16px; font-size: 13px; font-weight: 600; }
    .alert-err { padding: 11px 15px; border-radius: 12px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; margin-bottom: 16px; font-size: 13px; font-weight: 600; }
</style>

<div class="profile-wrap">
    @if(session('success') || session('status'))
        <div class="alert-ok">{{ session('success') ?? session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="alert-err">{{ $errors->first() }}</div>
    @endif

    <!-- Header Ringkas Akun -->
    <div class="profile-banner">
        <div class="profile-user">
            <div class="profile-avatar-lg">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
            <div>
                <h2 class="profile-name">{{ auth()->user()->name ?? 'Pengguna' }}</h2>
                <p class="profile-email">{{ auth()->user()->email ?? '-' }}</p>
            </div>
        </div>
        <span class="role-badge">{{ auth()->user()->role ?? 'User' }}</span>
    </div>

    <!-- 2 Kolom Sejajar (Proporsional & Tidak Terlalu Besar) -->
    <div class="profile-grid">
        <!-- Kiri: Ubah Data Diri -->
        <div class="content-card">
            <div class="p-card-head">
                <div class="p-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div>
                    <h3 class="p-title">Ubah Data Diri</h3>
                    <p class="p-sub">Perbarui nama lengkap dan alamat email akun.</p>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', auth()->user()->name ?? '') }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                </div>

                <button type="submit" class="btn-save">Simpan Profil</button>
            </form>
        </div>

        <!-- Kanan: Ganti Kata Sandi -->
        <div class="content-card">
            <div class="p-card-head">
                <div class="p-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <div>
                    <h3 class="p-title">Ganti Kata Sandi</h3>
                    <p class="p-sub">Gunakan kombinasi kata sandi yang kuat.</p>
                </div>
            </div>

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="current_password">Kata Sandi Lama</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Masukkan kata sandi saat ini" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi Baru</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru" required>
                </div>

                <button type="submit" class="btn-save">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection

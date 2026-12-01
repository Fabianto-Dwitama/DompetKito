
@extends('desktop.layouts.app')

@section('title', 'Kelola Profil - DompetKito')
@section('page-heading', 'Kelola Profil')

@section('content')
<style>
    .profile-page {
        max-width: 900px;
        color: #4b2926;
    }

    .profile-page h1 {
        margin: 0 0 8px;
        font-size: 28px;
    }

    .profile-description {
        color: #8a7b73;
        margin: 0 0 28px;
        line-height: 1.6;
    }

    .profile-back {
        display: inline-block;
        margin-bottom: 24px;
        color: #70433c;
        font-size: 14px;
        font-weight: 600;
    }

    .profile-back:hover {
        color: #4b2926;
        text-decoration: underline;
    }

    .profile-card {
        background: #fffdf9;
        border: 1px solid #e8dfd3;
        border-radius: 20px;
        padding: 28px;
        margin-bottom: 24px;
        box-shadow: 0 6px 20px rgba(75, 41, 38, 0.04);
    }

    .profile-card h2 {
        margin: 0 0 24px;
        font-size: 20px;
        color: #4b2926;
    }

    .profile-field {
        margin-bottom: 20px;
    }

    .profile-field label {
        display: block;
        margin-bottom: 9px;
        color: #5a3532;
        font-size: 14px;
        font-weight: 600;
    }

    .profile-field input {
        box-sizing: border-box;
        width: 100%;
        max-width: 520px;
        padding: 12px 14px;
        border: 1px solid #e2d6ca;
        border-radius: 10px;
        background: #fffdf9;
        color: #4b2926;
        font-size: 15px;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .profile-field input:focus {
        outline: none;
        border-color: #a77a6c;
        box-shadow: 0 0 0 3px rgba(167, 122, 108, 0.15);
    }

    .profile-button {
        padding: 12px 18px;
        border: none;
        border-radius: 10px;
        background: #5a3532;
        color: #fffaf2;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .profile-button:hover {
        background: #70433c;
    }

    .profile-success {
        padding: 13px 15px;
        margin-bottom: 20px;
        border: 1px solid #c9dfc9;
        border-radius: 10px;
        background: #eff7ed;
        color: #35633b;
        font-size: 14px;
    }

    .profile-error {
        color: #a33b35;
        font-size: 13px;
        margin-top: 7px;
    }

    @media (max-width: 768px) {
        .profile-card {
            padding: 20px;
            border-radius: 16px;
        }

        .profile-page h1 {
            font-size: 24px;
        }
    }
</style>

<div class="profile-page">
    <a class="profile-back" href="{{ route('dashboard') }}">
        ← Kembali ke Dasbor
    </a>

    <h1>Kelola Profil</h1>
    <p class="profile-description">
        Perbarui informasi akun dan kata sandi kamu.
    </p>

    {{-- Ubah Data Diri --}}
    <div class="profile-card">
        <h2>Ubah Data Diri</h2>

        @if(session('success_profile'))
            <div class="profile-success">
                {{ session('success_profile') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="profile-field">
                <label for="profile-name">Nama</label>
                <input
                    id="profile-name"
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
                @error('name')
                    <div class="profile-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="profile-field">
                <label for="profile-email">Email</label>
                <input
                    id="profile-email"
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
                @error('email')
                    <div class="profile-error">{{ $message }}</div>
                @enderror
            </div>

            <button class="profile-button" type="submit">
                Simpan Profil
            </button>
        </form>
    </div>

    {{-- Ganti Kata Sandi --}}
    <div class="profile-card">
        <h2>Ganti Kata Sandi</h2>

        @if(session('success_password'))
            <div class="profile-success">
                {{ session('success_password') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.password') }}">
            @csrf
            @method('PUT')

            <div class="profile-field">
                <label for="current-password">Kata Sandi Lama</label>
                <input
                    id="current-password"
                    type="password"
                    name="current_password"
                    required
                >
                @error('current_password')
                    <div class="profile-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="profile-field">
                <label for="new-password">Kata Sandi Baru</label>
                <input
                    id="new-password"
                    type="password"
                    name="password"
                    required
                >
                @error('password')
                    <div class="profile-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="profile-field">
                <label for="password-confirmation">
                    Konfirmasi Kata Sandi Baru
                </label>
                <input
                    id="password-confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                >
            </div>

            <button class="profile-button" type="submit">
                Ubah Kata Sandi
            </button>
        </form>
    </div>
</div>
@endsection

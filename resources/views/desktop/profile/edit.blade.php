
@extends('desktop.layouts.app')

@section('content')
<style>
    .profile-page {
        max-width: 900px;
        color: #f3f4f6;
    }

    .profile-page h1 {
        margin: 0 0 8px;
        font-size: 28px;
    }

    .profile-description {
        color: #a1a1aa;
        margin-bottom: 24px;
    }

    .profile-back {
        display: inline-block;
        margin-bottom: 24px;
        color: #93c5fd;
        text-decoration: none;
    }

    .profile-card {
        background: #202020;
        border: 1px solid #343434;
        border-radius: 10px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .profile-card h2 {
        margin: 0 0 20px;
        font-size: 20px;
    }

    .profile-field {
        margin-bottom: 18px;
    }

    .profile-field label {
        display: block;
        margin-bottom: 8px;
        color: #d4d4d8;
    }

    .profile-field input {
        box-sizing: border-box;
        width: 100%;
        max-width: 520px;
        padding: 11px 12px;
        border: 1px solid #454545;
        border-radius: 6px;
        background: #151515;
        color: #f3f4f6;
        font-size: 15px;
    }

    .profile-field input:focus {
        outline: 2px solid #60a5fa;
        border-color: transparent;
    }

    .profile-button {
        padding: 11px 18px;
        border: none;
        border-radius: 6px;
        background: #2563eb;
        color: white;
        font-size: 14px;
        cursor: pointer;
    }

    .profile-button:hover {
        background: #1d4ed8;
    }

    .profile-success {
        padding: 12px 14px;
        margin-bottom: 18px;
        border-radius: 6px;
        background: #163a2a;
        color: #86efac;
    }

    .profile-error {
        color: #fca5a5;
        font-size: 13px;
        margin-top: 6px;
    }
</style>

<div class="profile-page">
    <a class="profile-back" href="{{ url('/') }}">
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

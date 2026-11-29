@extends('desktop.layouts.app')

@section('content')
    <h1>Ringkasan</h1>
    <p>Selamat datang di DompetKito.</p>

    <div class="content-card">
        <h3>Area Kerja</h3>
        <p>Kerangka halaman laptop sedang dikembangkan.</p>

        <a href="{{ route('profile.edit') }}">
            Kelola Profil
        </a>
    </div>
@endsection

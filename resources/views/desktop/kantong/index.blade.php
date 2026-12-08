@extends('desktop.layouts.app')

@section('title', 'Kelola Kantong - DompetKito')
@section('page-heading', 'Kelola Kantong Dana')

@section('content')
<style>
    .kantong-layout { display: grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .kantong-layout { grid-template-columns: 1fr; } }
    .section-title { font-size: 18px; font-weight: 800; margin: 0 0 6px; color: #3B2314; }
    .section-subtitle { font-size: 13px; color: #8C6D58; margin: 0 0 20px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; color: #3B2314; }
    .form-control { width: 100%; padding: 11px 14px; border: 1px solid #EADFD3; border-radius: 12px; background: #FBF9F6; color: #3B2314; font-family: inherit; font-size: 14px; }
    .form-control:focus { outline: none; border-color: #5C3419; background: #FFFFFF; }
    .btn-primary { width: 100%; padding: 12px; border: none; border-radius: 12px; background: #5C3419; color: #FFFFFF; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px; }
    .btn-primary:hover { background: #472813; }
    .btn-secondary { width: 100%; padding: 10px; border: 1px solid #EADFD3; border-radius: 12px; background: #FFFFFF; color: #6E4D38; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; margin-top: 8px; display: none; }
    .alert-ok { padding: 12px 16px; border-radius: 14px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; margin-bottom: 18px; font-size: 13px; font-weight: 600; }
    .alert-err { padding: 12px 16px; border-radius: 14px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; margin-bottom: 18px; font-size: 13px; font-weight: 600; }

    .total-banner { background: linear-gradient(135deg, #5C3419 0%, #3B2314 100%); color: #FFFFFF; border-radius: 22px; padding: 24px 28px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 10px 28px rgba(59, 35, 20, 0.14); }
    .total-banner span { font-size: 12px; color: #DFB88F; font-weight: 600; display: block; margin-bottom: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
    .total-banner h2 { margin: 0; font-size: 30px; font-weight: 800; letter-spacing: -0.5px; }

    .kantong-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; }
    .kantong-item { background: #FFFFFF; border: 1px solid #EADFD3; border-radius: 18px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.15s, box-shadow 0.15s; }
    .kantong-item:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(92, 52, 25, 0.08); }
    .kantong-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
    .kantong-icon { width: 44px; height: 44px; border-radius: 14px; background: #F3E6D8; color: #5C3419; display: flex; align-items: center; justify-content: center; }
    .kantong-icon svg { width: 22px; height: 22px; }
    .kantong-tipe { font-size: 11px; padding: 4px 10px; border-radius: 99px; background: #FBF9F6; border: 1px solid #EADFD3; color: #7A543E; font-weight: 700; }
    .kantong-name { font-size: 16px; font-weight: 700; color: #3B2314; margin: 0 0 6px; }
    .kantong-saldo { font-size: 21px; font-weight: 800; color: #3B2314; margin-bottom: 16px; letter-spacing: -0.3px; }
    .kantong-actions { display: flex; gap: 8px; border-top: 1px solid #F3ECE2; padding-top: 12px; }
    .btn-sm { flex: 1; padding: 8px; border-radius: 10px; font-size: 12px; font-weight: 700; border: 1px solid #EADFD3; background: #FBF9F6; color: #3B2314; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 5px; }
    .btn-sm:hover { background: #F3E6D8; }
    .btn-sm.danger { border-color: #FECACA; background: #FEF2F2; color: #DC2626; width: 100%; }
    .btn-sm.danger:hover { background: #FEE2E2; }
</style>

@if(session('success'))
    <div class="alert-ok">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert-err">{{ $errors->first() }}</div>
@endif

<div class="kantong-layout">
    <div class="content-card">
        <h3 class="section-title" id="form-kantong-title">Tambah Kantong Baru</h3>
        <p class="section-subtitle" id="form-kantong-subtitle">Pisahkan dana Anda ke beberapa pos keuangan.</p>

        <form action="{{ route('kantong.store') }}" method="POST" id="form-kantong">
            @csrf
            <span id="method-placeholder"></span>

            <div class="form-group">
                <label class="form-label" for="nama_kantong">Nama Kantong</label>
                <input type="text" id="nama_kantong" name="nama" class="form-control" placeholder="Contoh: Tunai, BCA, Tabungan" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="saldo_awal">Saldo (Rp)</label>
                <input type="number" id="saldo_awal" name="saldo" class="form-control" placeholder="0" min="0">
            </div>

            <button type="submit" class="btn-primary" id="btn-simpan-kantong">Simpan Kantong</button>
            <button type="button" class="btn-secondary" id="btn-batal-edit" onclick="resetFormKantong()">Batal Edit</button>
        </form>
    </div>

        <div>
        <div class="total-banner">
            <div>
                <span>Total Seluruh Saldo Kantong</span>
                <h2>Rp {{ number_format($totalSaldo ?? 0, 0, ',', '.') }}</h2>
            </div>
            <div style="text-align: right;">
                <span>Kantong Aktif</span>
                <strong style="font-size: 20px; color: #DFB88F;">{{ $kantongs->count() }} Kantong</strong>
            </div>
        </div>

        <div class="content-card">
            <h3 class="section-title">Daftar Kantong Anda</h3>
            <p class="section-subtitle">Kelola pos penyimpanan dana dan pantau saldo masing-masing.</p>

            <div class="kantong-cards">
                @forelse($kantongs as $k)
                    @php
                        $namaLower = strtolower($k->nama);
                        $isBank = str_contains($namaLower, 'bank') || str_contains($namaLower, 'bca') || str_contains($namaLower, 'bri') || str_contains($namaLower, 'bni') || str_contains($namaLower, 'mandiri') || str_contains($namaLower, 'rekening');
                        $isTabungan = str_contains($namaLower, 'tabung') || str_contains($namaLower, 'darurat') || str_contains($namaLower, 'simpan');
                    @endphp
                    <div class="kantong-item">
                        <div>
                            <div class="kantong-header">
                                <div class="kantong-icon">
                                    @if($isBank)
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z" />
                                        </svg>
                                    @elseif($isTabungan)
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    @else
                                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                    @endif
                                </div>
                                <span class="kantong-tipe">{{ $isBank ? 'Rekening' : ($isTabungan ? 'Tabungan' : 'Dompet') }}</span>
                            </div>
                            <h4 class="kantong-name">{{ $k->nama }}</h4>
                        </div>
                        <div>
                            <div class="kantong-saldo">Rp {{ number_format($k->saldo, 0, ',', '.') }}</div>
                            <div class="kantong-actions">
                                <button type="button" class="btn-sm" onclick="editKantong('{{ route('kantong.update', $k->id) }}', '{{ addslashes($k->nama) }}', {{ (int) $k->saldo }})">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                    </svg>
                                    <span>Edit</span>
                                </button>
                                <form action="{{ route('kantong.destroy', $k->id) }}" method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('Hapus kantong {{ addslashes($k->nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color: #8C6D58; font-size: 14px;">Belum ada kantong dana. Tambahkan kantong pertama Anda di sebelah kiri.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
    function editKantong(updateUrl, nama, saldo) {
        document.getElementById('form-kantong-title').innerText = 'Edit Kantong: ' + nama;
        document.getElementById('form-kantong-subtitle').innerText = 'Perbarui nama atau saldo kantong dana ini.';
        document.getElementById('form-kantong').action = updateUrl;
        document.getElementById('method-placeholder').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('nama_kantong').value = nama;
        document.getElementById('saldo_awal').value = saldo;
        document.getElementById('btn-simpan-kantong').innerText = 'Simpan Perubahan';
        document.getElementById('btn-batal-edit').style.display = 'block';
    }

    function resetFormKantong() {
        document.getElementById('form-kantong-title').innerText = 'Tambah Kantong Baru';
        document.getElementById('form-kantong-subtitle').innerText = 'Pisahkan dana Anda ke beberapa pos keuangan.';
        document.getElementById('form-kantong').action = "{{ route('kantong.store') }}";
        document.getElementById('method-placeholder').innerHTML = '';
        document.getElementById('form-kantong').reset();
        document.getElementById('btn-simpan-kantong').innerText = 'Simpan Kantong';
        document.getElementById('btn-batal-edit').style.display = 'none';
    }
</script>
@endsection

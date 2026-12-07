@extends('desktop.layouts.app')

@section('title', 'Kelola Kantong - DompetKito')
@section('page-heading', 'Kelola Kantong Dana')

@section('content')
<style>
    .kantong-layout { display: grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .kantong-layout { grid-template-columns: 1fr; } }
    .section-title { font-size: 18px; font-weight: bold; margin: 0 0 6px; color: #4b2926; }
    .section-subtitle { font-size: 13px; color: #8a7b73; margin: 0 0 20px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; color: #4b2926; }
    .form-control { width: 100%; padding: 11px 14px; border: 1px solid #d9cbbd; border-radius: 10px; background: #fff; color: #4b2926; font-family: inherit; font-size: 14px; }
    .form-control:focus { outline: none; border-color: #4b2926; }
    .btn-primary { width: 100%; padding: 12px; border: none; border-radius: 10px; background: #4b2926; color: #fffaf2; font-family: inherit; font-size: 14px; font-weight: bold; cursor: pointer; }
    .btn-primary:hover { background: #67413a; }
    .btn-secondary { width: 100%; padding: 10px; border: 1px solid #d9cbbd; border-radius: 10px; background: #fff; color: #6e4d38; font-family: inherit; font-size: 13px; font-weight: bold; cursor: pointer; margin-top: 8px; display: none; }
    .alert-ok { padding: 12px 16px; border-radius: 12px; background: #def7ec; color: #047857; margin-bottom: 18px; font-size: 14px; font-weight: bold; }
    .alert-err { padding: 12px 16px; border-radius: 12px; background: #fde8e8; color: #b91c1c; margin-bottom: 18px; font-size: 14px; font-weight: bold; }
    .total-banner { background: linear-gradient(135deg, #4b2926 0%, #6e4238 100%); color: #fffaf2; border-radius: 18px; padding: 22px 26px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; }
    .total-banner span { font-size: 13px; color: #e4c99e; display: block; margin-bottom: 4px; }
    .total-banner h2 { margin: 0; font-size: 28px; }
    .kantong-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; }
    .kantong-item { background: #fff; border: 1px solid #e8dfd3; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; }
    .kantong-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
    .kantong-icon { width: 42px; height: 42px; border-radius: 12px; background: #f3e6d8; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .kantong-tipe { font-size: 11px; padding: 4px 10px; border-radius: 20px; background: #f5f1e9; color: #6e4d38; font-weight: bold; }
    .kantong-name { font-size: 16px; font-weight: bold; color: #4b2926; margin: 0 0 6px; }
    .kantong-saldo { font-size: 20px; font-weight: bold; color: #4b2926; margin-bottom: 16px; }
    .kantong-actions { display: flex; gap: 8px; border-top: 1px solid #f0e8dd; padding-top: 12px; }
    .btn-sm { flex: 1; padding: 8px; border-radius: 8px; font-size: 12px; font-weight: bold; border: 1px solid #d9cbbd; background: #fffdf9; color: #4b2926; cursor: pointer; text-align: center; }
    .btn-sm.danger { border-color: #fecaca; color: #dc2626; width: 100%; }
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

            <button type="submit" class="btn-primary" id="btn-simpan-kantong">+ Simpan Kantong</button>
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
                <span>Jumlah Kantong Aktif</span>
                <strong style="font-size: 20px;">{{ $kantongs->count() }} Kantong</strong>
            </div>
        </div>

        <div class="content-card">
            <h3 class="section-title">Daftar Kantong Anda</h3>
            <p class="section-subtitle">Klik Edit untuk memperbarui nama atau saldo kantong.</p>

            <div class="kantong-cards">
                @forelse($kantongs as $k)
                    <div class="kantong-item">
                        <div>
                            <div class="kantong-header">
                                <div class="kantong-icon">👛</div>
                                <span class="kantong-tipe">Kantong Dana</span>
                            </div>
                            <h4 class="kantong-name">{{ $k->nama }}</h4>
                        </div>
                        <div>
                            <div class="kantong-saldo">Rp {{ number_format($k->saldo, 0, ',', '.') }}</div>
                            <div class="kantong-actions">
                                <button type="button" class="btn-sm" onclick="editKantong('{{ route('kantong.update', $k->id) }}', '{{ addslashes($k->nama) }}', {{ (int) $k->saldo }})">Edit</button>
                                <form action="{{ route('kantong.destroy', $k->id) }}" method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('Hapus kantong {{ addslashes($k->nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm danger">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color: #8a7b73; font-size: 14px;">Belum ada kantong dana. Tambahkan kantong pertama Anda di sebelah kiri.</p>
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
        document.getElementById('btn-simpan-kantong').innerText = '+ Simpan Kantong';
        document.getElementById('btn-batal-edit').style.display = 'none';
    }
</script>
@endsection

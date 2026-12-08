@extends('desktop.layouts.app')

@section('title', 'Transaksi - DompetKito')
@section('page-heading', 'Catat Transaksi & Riwayat')

@section('content')
<style>
    .transaksi-grid { display: grid; grid-template-columns: 370px 1fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .transaksi-grid { grid-template-columns: 1fr; } }
    .section-title { font-size: 18px; font-weight: 800; margin: 0 0 6px; color: #3B2314; }
    .section-subtitle { font-size: 13px; color: #8C6D58; margin: 0 0 20px; }
    .form-group { margin-bottom: 14px; }
    .form-label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; color: #3B2314; }
    .form-control { width: 100%; padding: 10px 13px; border: 1px solid #EADFD3; border-radius: 12px; background: #FBF9F6; color: #3B2314; font-family: inherit; font-size: 13px; }
    .form-control:focus { outline: none; border-color: #5C3419; background: #FFFFFF; }
    .btn-submit { width: 100%; padding: 12px; border: none; border-radius: 12px; background: #5C3419; color: #FFFFFF; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; margin-top: 6px; }
    .btn-submit:hover { background: #472813; }
    .btn-cancel { width: 100%; padding: 10px; border: 1px solid #EADFD3; border-radius: 12px; background: #FFFFFF; color: #6E4D38; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; margin-top: 8px; display: none; }
    .alert-ok { padding: 12px 16px; border-radius: 14px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; margin-bottom: 18px; font-size: 13px; font-weight: 600; }
    .alert-err { padding: 12px 16px; border-radius: 14px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; margin-bottom: 18px; font-size: 13px; font-weight: 600; }

    .filter-bar { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 16px; padding: 14px; background: #FBF9F6; border-radius: 16px; border: 1px solid #EADFD3; }
    @media (max-width: 1200px) { .filter-bar { grid-template-columns: 1fr 1fr; } }
    .filter-actions { display: flex; gap: 8px; }
    .btn-filter { flex: 1; padding: 10px 14px; border: none; border-radius: 12px; background: #5C3419; color: #FFFFFF; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; }
    .btn-filter:hover { background: #472813; }
    .btn-reset { padding: 10px 14px; border-radius: 12px; border: 1px solid #EADFD3; background: #FFFFFF; color: #3B2314; font-size: 13px; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; }

    .summary-strip { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 16px; padding: 12px 16px; background: #F3E6D8; border-radius: 14px; border: 1px solid #E2CEB8; font-size: 13px; color: #3B2314; }
    .table-wrapper { overflow-x: auto; }
    .riwayat-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .riwayat-table th { text-align: left; padding: 11px 12px; border-bottom: 2px solid #EADFD3; color: #8C6D58; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.4px; }
    .riwayat-table td { padding: 12px; border-bottom: 1px solid #F3ECE2; vertical-align: middle; }
    .riwayat-table tr:hover td { background: #FBF9F6; }
    .badge-kantong { display: inline-block; padding: 4px 10px; border-radius: 99px; font-size: 11px; background: #F3E6D8; color: #5C3419; font-weight: 700; }
    .badge-kategori { display: inline-block; padding: 4px 10px; border-radius: 8px; font-size: 11px; background: #FBF9F6; border: 1px solid #EADFD3; color: #6E4D38; font-weight: 600; }
    .nominal-keluar { color: #E11D48; font-weight: 800; white-space: nowrap; }
    .nominal-masuk { color: #059669; font-weight: 800; white-space: nowrap; }
    .aksi-group { display: flex; gap: 6px; }
    .btn-aksi { padding: 5px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; border: 1px solid #EADFD3; background: #FBF9F6; color: #3B2314; cursor: pointer; }
    .btn-aksi:hover { background: #F3E6D8; }
    .btn-aksi.hapus { border-color: #FECACA; background: #FEF2F2; color: #DC2626; }
</style>

@if(session('success'))
    <div class="alert-ok">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert-err">{{ $errors->first() }}</div>
@endif

<div class="transaksi-grid">
    <div class="content-card">
        <h3 class="section-title" id="trx-form-title">Catat Transaksi Baru</h3>
        <p class="section-subtitle" id="trx-form-sub">Saldo kantong otomatis menyesuaikan saat disimpan.</p>

        <form action="{{ route('transaksi.store') }}" method="POST" id="form-transaksi">
            @csrf
            <span id="trx-method"></span>

            <div class="form-group">
                <label class="form-label" for="tanggal_transaksi">Tanggal Transaksi</label>
                <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kantong_id">Kantong Dana</label>
                <select id="kantong_id" name="kantong_id" class="form-control" required>
                    <option value="">-- Pilih Kantong --</option>
                    @foreach($kantongs as $k)
                        <option value="{{ $k->id }}" {{ old('kantong_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama }} (Rp {{ number_format($k->saldo, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="kategori_id">Kategori (Pemasukan / Pengeluaran)</label>
                <select id="kategori_id" name="kategori_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                            [{{ ucfirst($kat->jenis) }}] {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="nominal">Nominal (Rp)</label>
                <input type="number" id="nominal" name="nominal" class="form-control" value="{{ old('nominal') }}" placeholder="Contoh: 25000" min="1" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="catatan">Catatan (Opsional)</label>
                <input type="text" id="catatan" name="catatan" class="form-control" value="{{ old('catatan') }}" placeholder="Contoh: Makan siang, Uang saku">
            </div>

            <button type="submit" class="btn-submit" id="btn-simpan-trx">Simpan Transaksi</button>
            <button type="button" class="btn-cancel" id="btn-batal-trx" onclick="resetFormTrx()">Batal Edit</button>
        </form>
    </div>

        <div class="content-card">
        <h3 class="section-title">Riwayat Transaksi</h3>
        <p class="section-subtitle">Saring riwayat berdasarkan rentang tanggal, kantong, kategori, atau jenis.</p>

        <form action="{{ route('transaksi.index') }}" method="GET" class="filter-bar">
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai') }}" title="Tanggal Mulai">
            <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai') }}" title="Tanggal Selesai">

            <select name="kantong_id" class="form-control">
                <option value="">Semua Kantong</option>
                @foreach($kantongs as $k)
                    <option value="{{ $k->id }}" {{ request('kantong_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                @endforeach
            </select>

            <select name="kategori_id" class="form-control">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                @endforeach
            </select>

            <select name="jenis" class="form-control">
                <option value="">Semua Jenis</option>
                <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>

            <div class="filter-actions">
                <button type="submit" class="btn-filter">Filter</button>
                <a href="{{ route('transaksi.index') }}" class="btn-reset">Reset</a>
            </div>
        </form>

        <div class="summary-strip">
            <span>Total Pemasukan: <strong style="color: #059669;">+ Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</strong></span>
            <span>Total Pengeluaran: <strong style="color: #E11D48;">- Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</strong></span>
        </div>

        <div class="table-wrapper">
            <table class="riwayat-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Catatan</th>
                        <th>Kategori</th>
                        <th>Kantong</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                        <tr>
                            <td>{{ $t->tanggal_transaksi->format('d M Y') }}</td>
                            <td><strong>{{ $t->catatan ?: '-' }}</strong></td>
                            <td><span class="badge-kategori">{{ $t->kategori->nama ?? '-' }}</span></td>
                            <td><span class="badge-kantong">{{ $t->kantong->nama ?? '-' }}</span></td>
                            <td class="{{ $t->jenis === 'pemasukan' ? 'nominal-masuk' : 'nominal-keluar' }}">
                                {{ $t->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="aksi-group">
                                    <button type="button" class="btn-aksi"
                                        onclick="editTrx('{{ route('transaksi.update', $t->id) }}', '{{ $t->tanggal_transaksi->format('Y-m-d') }}', '{{ $t->kantong_id }}', '{{ $t->kategori_id }}', {{ (int) $t->nominal }}, '{{ addslashes($t->catatan ?? '') }}')">
                                        Edit
                                    </button>
                                    <form action="{{ route('transaksi.destroy', $t->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus transaksi ini? Saldo kantong akan disesuaikan kembali.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-aksi hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #8C6D58; padding: 24px;">
                                Belum ada riwayat transaksi. Catat transaksi pertama Anda di formulir sebelah kiri.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function editTrx(updateUrl, tanggal, kantongId, kategoriId, nominal, catatan) {
        document.getElementById('trx-form-title').innerText = 'Edit Transaksi';
        document.getElementById('trx-form-sub').innerText = 'Perbarui data transaksi terpilih.';
        document.getElementById('form-transaksi').action = updateUrl;
        document.getElementById('trx-method').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('tanggal_transaksi').value = tanggal;
        document.getElementById('kantong_id').value = kantongId;
        document.getElementById('kategori_id').value = kategoriId;
        document.getElementById('nominal').value = nominal;
        document.getElementById('catatan').value = catatan;
        document.getElementById('btn-simpan-trx').innerText = 'Simpan Perubahan';
        document.getElementById('btn-batal-trx').style.display = 'block';
    }

    function resetFormTrx() {
        document.getElementById('trx-form-title').innerText = 'Catat Transaksi Baru';
        document.getElementById('trx-form-sub').innerText = 'Saldo kantong otomatis menyesuaikan saat disimpan.';
        document.getElementById('form-transaksi').action = "{{ route('transaksi.store') }}";
        document.getElementById('trx-method').innerHTML = '';
        document.getElementById('form-transaksi').reset();
        document.getElementById('btn-simpan-trx').innerText = 'Simpan Transaksi';
        document.getElementById('btn-batal-trx').style.display = 'none';
    }
</script>
@endsection

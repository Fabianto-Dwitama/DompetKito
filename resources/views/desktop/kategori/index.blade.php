@extends('desktop.layouts.app')

@section('title', 'Kelola Kategori - DompetKito')
@section('page-heading', 'Kelola Kategori Transaksi')

@section('content')
<style>
    .kategori-layout { display: grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .kategori-layout { grid-template-columns: 1fr; } }
    .section-title { font-size: 18px; font-weight: bold; margin: 0 0 6px; color: #4b2926; }
    .section-subtitle { font-size: 13px; color: #8a7b73; margin: 0 0 20px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; color: #4b2926; }
    .form-control { width: 100%; padding: 11px 14px; border: 1px solid #d9cbbd; border-radius: 10px; background: #fff; color: #4b2926; font-family: inherit; font-size: 14px; }
    .btn-primary { width: 100%; padding: 12px; border: none; border-radius: 10px; background: #4b2926; color: #fffaf2; font-family: inherit; font-size: 14px; font-weight: bold; cursor: pointer; }
    .btn-primary:hover { background: #67413a; }
    .btn-secondary { width: 100%; padding: 10px; border: 1px solid #d9cbbd; border-radius: 10px; background: #fff; color: #6e4d38; font-family: inherit; font-size: 13px; font-weight: bold; cursor: pointer; margin-top: 8px; display: none; }
    .alert-ok { padding: 12px 16px; border-radius: 12px; background: #def7ec; color: #047857; margin-bottom: 18px; font-size: 14px; font-weight: bold; }
    .alert-err { padding: 12px 16px; border-radius: 12px; background: #fde8e8; color: #b91c1c; margin-bottom: 18px; font-size: 14px; font-weight: bold; }
    .tab-header { display: flex; gap: 10px; border-bottom: 2px solid #e8dfd3; padding-bottom: 14px; margin-bottom: 20px; }
    .tab-btn { padding: 10px 20px; border-radius: 10px; border: 1px solid #d9cbbd; background: #f5f1e9; color: #6e4d38; font-family: inherit; font-size: 14px; font-weight: bold; cursor: pointer; }
    .tab-btn.active { background: #4b2926; color: #fffaf2; border-color: #4b2926; }
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }
    .kategori-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 14px; }
    .kategori-card { background: #fff; border: 1px solid #e8dfd3; border-radius: 14px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .kategori-info { display: flex; align-items: center; gap: 12px; }
    .kategori-emoji { width: 40px; height: 40px; border-radius: 10px; background: #f3e6d8; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .kategori-nama { font-size: 14px; font-weight: bold; color: #4b2926; margin: 0 0 2px; }
    .kategori-sub { font-size: 11px; color: #8a7b73; }
    .kategori-btns { display: flex; flex-direction: column; gap: 4px; }
    .btn-mini { padding: 4px 10px; border-radius: 6px; font-size: 11px; border: 1px solid #d9cbbd; background: #fffdf9; color: #4b2926; cursor: pointer; width: 100%; }
    .btn-mini.hapus { border-color: #fecaca; color: #dc2626; }
</style>

@if(session('success'))
    <div class="alert-ok">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="alert-err">{{ $errors->first() }}</div>
@endif

<div class="kategori-layout">
    <div class="content-card">
        <h3 class="section-title" id="form-kat-title">Tambah Kategori Baru</h3>
        <p class="section-subtitle" id="form-kat-subtitle">Buat label kategori untuk mengelompokkan transaksi.</p>

        <form action="{{ route('kategori.store') }}" method="POST" id="form-kategori">
            @csrf
            <span id="kat-method-placeholder"></span>

            <div class="form-group">
                <label class="form-label" for="kat_jenis">Jenis Kategori</label>
                <select id="kat_jenis" name="jenis" class="form-control" required>
                    <option value="pengeluaran">Pengeluaran</option>
                    <option value="pemasukan">Pemasukan</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="kat_nama">Nama Kategori</label>
                <input type="text" id="kat_nama" name="nama" class="form-control" placeholder="Contoh: Makanan, Gaji, Transportasi" required>
            </div>

            <button type="submit" class="btn-primary" id="btn-simpan-kat">+ Simpan Kategori</button>
            <button type="button" class="btn-secondary" id="btn-batal-kat" onclick="resetFormKategori()">Batal Edit</button>
        </form>
    </div>

        <div class="content-card">
        <div class="tab-header">
            <button type="button" class="tab-btn active" id="btn-tab-pengeluaran" onclick="switchTab('pengeluaran')">
                Kategori Pengeluaran ({{ $kategoriPengeluaran->count() }})
            </button>
            <button type="button" class="tab-btn" id="btn-tab-pemasukan" onclick="switchTab('pemasukan')">
                Kategori Pemasukan ({{ $kategoriPemasukan->count() }})
            </button>
        </div>

        <div class="tab-pane active" id="pane-pengeluaran">
            <div class="kategori-grid">
                @forelse($kategoriPengeluaran as $kat)
                    <div class="kategori-card">
                        <div class="kategori-info">
                            <div class="kategori-emoji">💸</div>
                            <div>
                                <p class="kategori-nama">{{ $kat->nama }}</p>
                                <span class="kategori-sub">Pengeluaran</span>
                            </div>
                        </div>
                        <div class="kategori-btns">
                            <button type="button" class="btn-mini" onclick="editKategori('{{ route('kategori.update', $kat->id) }}', 'pengeluaran', '{{ addslashes($kat->nama) }}')">Edit</button>
                            <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-mini hapus">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p style="color: #8a7b73; font-size: 14px;">Belum ada kategori pengeluaran.</p>
                @endforelse
            </div>
        </div>

        <div class="tab-pane" id="pane-pemasukan">
            <div class="kategori-grid">
                @forelse($kategoriPemasukan as $kat)
                    <div class="kategori-card">
                        <div class="kategori-info">
                            <div class="kategori-emoji">💰</div>
                            <div>
                                <p class="kategori-nama">{{ $kat->nama }}</p>
                                <span class="kategori-sub">Pemasukan</span>
                            </div>
                        </div>
                        <div class="kategori-btns">
                            <button type="button" class="btn-mini" onclick="editKategori('{{ route('kategori.update', $kat->id) }}', 'pemasukan', '{{ addslashes($kat->nama) }}')">Edit</button>
                            <form action="{{ route('kategori.destroy', $kat->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-mini hapus">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p style="color: #8a7b73; font-size: 14px;">Belum ada kategori pemasukan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(jenis) {
        document.getElementById('btn-tab-pengeluaran').classList.remove('active');
        document.getElementById('btn-tab-pemasukan').classList.remove('active');
        document.getElementById('pane-pengeluaran').classList.remove('active');
        document.getElementById('pane-pemasukan').classList.remove('active');

        document.getElementById('btn-tab-' + jenis).classList.add('active');
        document.getElementById('pane-' + jenis).classList.add('active');
        document.getElementById('kat_jenis').value = jenis;
    }

    function editKategori(updateUrl, jenis, nama) {
        switchTab(jenis);
        document.getElementById('form-kat-title').innerText = 'Edit Kategori: ' + nama;
        document.getElementById('form-kat-subtitle').innerText = 'Ubah nama atau jenis kategori terpilih.';
        document.getElementById('form-kategori').action = updateUrl;
        document.getElementById('kat-method-placeholder').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('kat_jenis').value = jenis;
        document.getElementById('kat_nama').value = nama;
        document.getElementById('btn-simpan-kat').innerText = 'Simpan Perubahan';
        document.getElementById('btn-batal-kat').style.display = 'block';
    }

    function resetFormKategori() {
        document.getElementById('form-kat-title').innerText = 'Tambah Kategori Baru';
        document.getElementById('form-kat-subtitle').innerText = 'Buat label kategori untuk mengelompokkan transaksi.';
        document.getElementById('form-kategori').action = "{{ route('kategori.store') }}";
        document.getElementById('kat-method-placeholder').innerHTML = '';
        document.getElementById('form-kategori').reset();
        document.getElementById('btn-simpan-kat').innerText = '+ Simpan Kategori';
        document.getElementById('btn-batal-kat').style.display = 'none';
    }
</script>
@endsection

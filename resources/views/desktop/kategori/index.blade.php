@extends('desktop.layouts.app')

@section('title', 'Kelola Kategori - DompetKito')
@section('page-heading', 'Kelola Kategori Transaksi')

@section('content')
<style>
    .kategori-layout { display: grid; grid-template-columns: 360px 1fr; gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .kategori-layout { grid-template-columns: 1fr; } }
    .section-title { font-size: 18px; font-weight: 800; margin: 0 0 6px; color: #3B2314; }
    .section-subtitle { font-size: 13px; color: #8C6D58; margin: 0 0 20px; }
    .form-group { margin-bottom: 16px; }
    .form-label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; color: #3B2314; }
    .form-control { width: 100%; padding: 11px 14px; border: 1px solid #EADFD3; border-radius: 12px; background: #FBF9F6; color: #3B2314; font-family: inherit; font-size: 14px; }
    .form-control:focus { outline: none; border-color: #5C3419; background: #FFFFFF; }
    .btn-primary { width: 100%; padding: 12px; border: none; border-radius: 12px; background: #5C3419; color: #FFFFFF; font-family: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
    .btn-primary:hover { background: #472813; }
    .btn-secondary { width: 100%; padding: 10px; border: 1px solid #EADFD3; border-radius: 12px; background: #FFFFFF; color: #6E4D38; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; margin-top: 8px; display: none; }
    .alert-ok { padding: 12px 16px; border-radius: 14px; background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; margin-bottom: 18px; font-size: 13px; font-weight: 600; }
    .alert-err { padding: 12px 16px; border-radius: 14px; background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; margin-bottom: 18px; font-size: 13px; font-weight: 600; }

    .tab-header { display: inline-flex; gap: 6px; background: #F3E6D8; padding: 6px; border-radius: 14px; margin-bottom: 22px; }
    .tab-btn { padding: 9px 18px; border-radius: 10px; border: none; background: transparent; color: #7A543E; font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.15s; }
    .tab-btn.active { background: #5C3419; color: #FFFFFF; box-shadow: 0 2px 8px rgba(59, 35, 20, 0.15); }
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }

    .kategori-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(245px, 1fr)); gap: 14px; }
    .kategori-card { background: #FFFFFF; border: 1px solid #EADFD3; border-radius: 16px; padding: 16px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .kategori-info { display: flex; align-items: center; gap: 12px; }
    .kat-icon { width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .kat-icon.keluar { background: #FEF2F2; color: #DC2626; }
    .kat-icon.masuk { background: #ECFDF5; color: #059669; }
    .kat-icon svg { width: 20px; height: 20px; }
    .kategori-nama { font-size: 14px; font-weight: 700; color: #3B2314; margin: 0 0 2px; }
    .kategori-sub { font-size: 11px; color: #8C6D58; font-weight: 600; }
    .kategori-btns { display: flex; flex-direction: column; gap: 4px; }
    .btn-mini { padding: 5px 10px; border-radius: 8px; font-size: 11px; font-weight: 700; border: 1px solid #EADFD3; background: #FBF9F6; color: #3B2314; cursor: pointer; width: 100%; }
    .btn-mini:hover { background: #F3E6D8; }
    .btn-mini.hapus { border-color: #FECACA; background: #FEF2F2; color: #DC2626; }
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

            <button type="submit" class="btn-primary" id="btn-simpan-kat">Simpan Kategori</button>
            <button type="button" class="btn-secondary" id="btn-batal-kat" onclick="resetFormKategori()">Batal Edit</button>
        </form>
    </div>

        <div class="content-card">
        <div class="tab-header">
            <button type="button" class="tab-btn active" id="btn-tab-pengeluaran" onclick="switchTab('pengeluaran')">
                Pengeluaran ({{ $kategoriPengeluaran->count() }})
            </button>
            <button type="button" class="tab-btn" id="btn-tab-pemasukan" onclick="switchTab('pemasukan')">
                Pemasukan ({{ $kategoriPemasukan->count() }})
            </button>
        </div>

        <div class="tab-pane active" id="pane-pengeluaran">
            <div class="kategori-grid">
                @forelse($kategoriPengeluaran as $kat)
                    <div class="kategori-card">
                        <div class="kategori-info">
                            <div class="kat-icon keluar">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                </svg>
                            </div>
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
                    <p style="color: #8C6D58; font-size: 14px;">Belum ada kategori pengeluaran.</p>
                @endforelse
            </div>
        </div>

        <div class="tab-pane" id="pane-pemasukan">
            <div class="kategori-grid">
                @forelse($kategoriPemasukan as $kat)
                    <div class="kategori-card">
                        <div class="kategori-info">
                            <div class="kat-icon masuk">
                                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                </svg>
                            </div>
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
                    <p style="color: #8C6D58; font-size: 14px;">Belum ada kategori pemasukan.</p>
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
        document.getElementById('btn-simpan-kat').innerText = 'Simpan Kategori';
        document.getElementById('btn-batal-kat').style.display = 'none';
    }
</script>
@endsection

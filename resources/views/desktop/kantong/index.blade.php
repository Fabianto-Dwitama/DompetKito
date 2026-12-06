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
    .total-banner { background: linear-gradient(135deg, #4b2926 0%, #6e4238 100%); color: #fffaf2; border-radius: 18px; padding: 22px 26px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; }
    .total-banner span { font-size: 13px; color: #e4c99e; display: block; margin-bottom: 4px; }
    .total-banner h2 { margin: 0; font-size: 28px; }
    .kantong-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 16px; }
    .kantong-item { background: #fff; border: 1px solid #e8dfd3; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; justify-content: space-between; }
    .kantong-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
    .kantong-icon { width: 42px; height: 42px; border-radius: 12px; background: #f3e6d8; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .kantong-tipe { font-size: 11px; padding: 4px 10px; border-radius: 20px; background: #f5f1e9; color: #6e4d38; font-weight: bold; }
    .kantong-name { font-size: 16px; font-weight: bold; color: #4b2926; margin: 0 0 4px; }
    .kantong-desc { font-size: 12px; color: #8a7b73; margin: 0 0 16px; }
    .kantong-saldo { font-size: 20px; font-weight: bold; color: #4b2926; margin-bottom: 16px; }
    .kantong-actions { display: flex; gap: 8px; border-top: 1px solid #f0e8dd; padding-top: 12px; }
    .btn-sm { flex: 1; padding: 8px; border-radius: 8px; font-size: 12px; font-weight: bold; border: 1px solid #d9cbbd; background: #fffdf9; color: #4b2926; cursor: pointer; }
    .btn-sm.danger { border-color: #fecaca; color: #dc2626; }
</style>

<div class="kantong-layout">
    <div class="content-card">
        <h3 class="section-title" id="form-kantong-title">Tambah Kantong Baru</h3>
        <p class="section-subtitle" id="form-kantong-subtitle">Pisahkan dana Anda ke beberapa pos keuangan.</p>

        <form action="#" method="POST" id="form-kantong">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nama_kantong">Nama Kantong</label>
                <input type="text" id="nama_kantong" name="nama" class="form-control" placeholder="Contoh: Kantong Harian, Tabungan" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="jenis_kantong">Jenis / Label Kantong</label>
                <select id="jenis_kantong" name="jenis" class="form-control" required>
                    <option value="Tunai / Harian">Tunai / Harian</option>
                    <option value="Rekening Bank">Rekening Bank</option>
                    <option value="E-Wallet">E-Wallet</option>
                    <option value="Tabungan">Tabungan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="saldo_awal">Saldo Awal (Rp)</label>
                <input type="number" id="saldo_awal" name="saldo" class="form-control" placeholder="0" min="0" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="deskripsi_kantong">Catatan Singkat (Opsional)</label>
                <input type="text" id="deskripsi_kantong" name="deskripsi" class="form-control" placeholder="Contoh: Untuk makan & transport kuliah">
            </div>
            <button type="submit" class="btn-primary" id="btn-simpan-kantong">+ Simpan Kantong</button>
            <button type="button" class="btn-secondary" id="btn-batal-edit" onclick="resetFormKantong()">Batal Edit</button>
        </form>
    </div>

        <div>
        <div class="total-banner">
            <div>
                <span>Total Seluruh Saldo Kantong</span>
                <h2>Rp 2.750.000</h2>
            </div>
            <div style="text-align: right;">
                <span>Jumlah Kantong Aktif</span>
                <strong style="font-size: 20px;">3 Kantong</strong>
            </div>
        </div>

        <div class="content-card">
            <h3 class="section-title">Daftar Kantong Anda</h3>
            <p class="section-subtitle">Klik tombol Edit untuk mengubah nama atau saldo kantong.</p>

            <div class="kantong-cards">
                <div class="kantong-item">
                    <div>
                        <div class="kantong-header">
                            <div class="kantong-icon">👛</div>
                            <span class="kantong-tipe">Tunai / Harian</span>
                        </div>
                        <h4 class="kantong-name">Kantong Harian</h4>
                        <p class="kantong-desc">Kebutuhan makan & transport harian</p>
                    </div>
                    <div>
                        <div class="kantong-saldo">Rp 450.000</div>
                        <div class="kantong-actions">
                            <button type="button" class="btn-sm" onclick="editKantong('Kantong Harian', 'Tunai / Harian', 450000, 'Kebutuhan makan & transport harian')">Edit</button>
                            <button type="button" class="btn-sm danger">Hapus</button>
                        </div>
                    </div>
                </div>

                <div class="kantong-item">
                    <div>
                        <div class="kantong-header">
                            <div class="kantong-icon">🏦</div>
                            <span class="kantong-tipe">Rekening Bank</span>
                        </div>
                        <h4 class="kantong-name">Rekening Utama</h4>
                        <p class="kantong-desc">Kiriman uang bulanan & pembayaran</p>
                    </div>
                    <div>
                        <div class="kantong-saldo">Rp 1.500.000</div>
                        <div class="kantong-actions">
                            <button type="button" class="btn-sm" onclick="editKantong('Rekening Utama', 'Rekening Bank', 1500000, 'Kiriman uang bulanan & pembayaran')">Edit</button>
                            <button type="button" class="btn-sm danger">Hapus</button>
                        </div>
                    </div>
                </div>

                <div class="kantong-item">
                    <div>
                        <div class="kantong-header">
                            <div class="kantong-icon">🎯</div>
                            <span class="kantong-tipe">Tabungan</span>
                        </div>
                        <h4 class="kantong-name">Tabungan Darurat</h4>
                        <p class="kantong-desc">Dana cadangan semester depan</p>
                    </div>
                    <div>
                        <div class="kantong-saldo">Rp 800.000</div>
                        <div class="kantong-actions">
                            <button type="button" class="btn-sm" onclick="editKantong('Tabungan Darurat', 'Tabungan', 800000, 'Dana cadangan semester depan')">Edit</button>
                            <button type="button" class="btn-sm danger">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function editKantong(nama, jenis, saldo, deskripsi) {
        document.getElementById('form-kantong-title').innerText = 'Edit Kantong: ' + nama;
        document.getElementById('form-kantong-subtitle').innerText = 'Perbarui detail informasi kantong dana ini.';
        document.getElementById('nama_kantong').value = nama;
        document.getElementById('jenis_kantong').value = jenis;
        document.getElementById('saldo_awal').value = saldo;
        document.getElementById('deskripsi_kantong').value = deskripsi;
        document.getElementById('btn-simpan-kantong').innerText = 'Simpan Perubahan';
        document.getElementById('btn-batal-edit').style.display = 'block';
    }
    function resetFormKantong() {
        document.getElementById('form-kantong-title').innerText = 'Tambah Kantong Baru';
        document.getElementById('form-kantong-subtitle').innerText = 'Pisahkan dana Anda ke beberapa pos keuangan.';
        document.getElementById('form-kantong').reset();
        document.getElementById('btn-simpan-kantong').innerText = '+ Simpan Kantong';
        document.getElementById('btn-batal-edit').style.display = 'none';
    }
</script>
@endsection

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
    .tab-header { display: flex; gap: 10px; border-bottom: 2px solid #e8dfd3; padding-bottom: 14px; margin-bottom: 20px; }
    .tab-btn { padding: 10px 20px; border-radius: 10px; border: 1px solid #d9cbbd; background: #f5f1e9; color: #6e4d38; font-family: inherit; font-size: 14px; font-weight: bold; cursor: pointer; }
    .tab-btn.active { background: #4b2926; color: #fffaf2; border-color: #4b2926; }
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }
    .kategori-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 14px; }
    .kategori-card { background: #fff; border: 1px solid #e8dfd3; border-radius: 14px; padding: 16px; display: flex; align-items: center; justify-content: space-between; }
    .kategori-info { display: flex; align-items: center; gap: 12px; }
    .kategori-emoji { width: 40px; height: 40px; border-radius: 10px; background: #f3e6d8; display: flex; align-items: center; justify-content: center; font-size: 18px; }
    .kategori-nama { font-size: 14px; font-weight: bold; color: #4b2926; margin: 0 0 2px; }
    .kategori-sub { font-size: 11px; color: #8a7b73; }
    .kategori-btns { display: flex; flex-direction: column; gap: 4px; }
    .btn-mini { padding: 4px 10px; border-radius: 6px; font-size: 11px; border: 1px solid #d9cbbd; background: #fffdf9; color: #4b2926; cursor: pointer; }
    .btn-mini.hapus { border-color: #fecaca; color: #dc2626; }
</style>

<div class="kategori-layout">
    <div class="content-card">
        <h3 class="section-title" id="form-kat-title">Tambah Kategori Baru</h3>
        <p class="section-subtitle" id="form-kat-subtitle">Buat label kategori untuk mengelompokkan transaksi.</p>

        <form action="#" method="POST" id="form-kategori">
            @csrf
            <div class="form-group">
                <label class="form-label" for="kat_tipe">Jenis Kategori</label>
                <select id="kat_tipe" name="tipe" class="form-control" required>
                    <option value="pengeluaran">Pengeluaran</option>
                    <option value="pemasukan">Pemasukan</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="kat_nama">Nama Kategori</label>
                <input type="text" id="kat_nama" name="nama" class="form-control" placeholder="Contoh: Makanan, Bonus, Kos" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="kat_ikon">Ikon / Emoji</label>
                <select id="kat_ikon" name="ikon" class="form-control">
                    <option value="🍜">🍜 Makanan & Minuman</option>
                    <option value="⛽">⛽ Transportasi</option>
                    <option value="📚">📚 Pendidikan & Buku</option>
                    <option value="🏠">🏠 Tagihan & Kos</option>
                    <option value="💰">💰 Uang Saku / Gaji</option>
                    <option value="🎁">🎁 Hadiah / Bonus</option>
                </select>
            </div>
            <button type="submit" class="btn-primary" id="btn-simpan-kat">+ Simpan Kategori</button>
            <button type="button" class="btn-secondary" id="btn-batal-kat" onclick="resetFormKategori()">Batal Edit</button>
        </form>
    </div>

        <div class="content-card">
        <div class="tab-header">
            <button type="button" class="tab-btn active" id="btn-tab-pengeluaran" onclick="switchTab('pengeluaran')">
                Kategori Pengeluaran
            </button>
            <button type="button" class="tab-btn" id="btn-tab-pemasukan" onclick="switchTab('pemasukan')">
                Kategori Pemasukan
            </button>
        </div>

        <div class="tab-pane active" id="pane-pengeluaran">
            <div class="kategori-grid">
                <div class="kategori-card">
                    <div class="kategori-info">
                        <div class="kategori-emoji">🍜</div>
                        <div>
                            <p class="kategori-nama">Makanan & Minuman</p>
                            <span class="kategori-sub">Pengeluaran</span>
                        </div>
                    </div>
                    <div class="kategori-btns">
                        <button type="button" class="btn-mini" onclick="editKategori('pengeluaran', 'Makanan & Minuman', '🍜')">Edit</button>
                        <button type="button" class="btn-mini hapus">Hapus</button>
                    </div>
                </div>

                <div class="kategori-card">
                    <div class="kategori-info">
                        <div class="kategori-emoji">⛽</div>
                        <div>
                            <p class="kategori-nama">Transportasi</p>
                            <span class="kategori-sub">Pengeluaran</span>
                        </div>
                    </div>
                    <div class="kategori-btns">
                        <button type="button" class="btn-mini" onclick="editKategori('pengeluaran', 'Transportasi', '⛽')">Edit</button>
                        <button type="button" class="btn-mini hapus">Hapus</button>
                    </div>
                </div>

                <div class="kategori-card">
                    <div class="kategori-info">
                        <div class="kategori-emoji">📚</div>
                        <div>
                            <p class="kategori-nama">Kebutuhan Kuliah</p>
                            <span class="kategori-sub">Pengeluaran</span>
                        </div>
                    </div>
                    <div class="kategori-btns">
                        <button type="button" class="btn-mini" onclick="editKategori('pengeluaran', 'Kebutuhan Kuliah', '📚')">Edit</button>
                        <button type="button" class="btn-mini hapus">Hapus</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="tab-pane" id="pane-pemasukan">
            <div class="kategori-grid">
                <div class="kategori-card">
                    <div class="kategori-info">
                        <div class="kategori-emoji">💰</div>
                        <div>
                            <p class="kategori-nama">Uang Bulanan</p>
                            <span class="kategori-sub">Pemasukan</span>
                        </div>
                    </div>
                    <div class="kategori-btns">
                        <button type="button" class="btn-mini" onclick="editKategori('pemasukan', 'Uang Bulanan', '💰')">Edit</button>
                        <button type="button" class="btn-mini hapus">Hapus</button>
                    </div>
                </div>

                <div class="kategori-card">
                    <div class="kategori-info">
                        <div class="kategori-emoji">🎁</div>
                        <div>
                            <p class="kategori-nama">Bonus / Freelance</p>
                            <span class="kategori-sub">Pemasukan</span>
                        </div>
                    </div>
                    <div class="kategori-btns">
                        <button type="button" class="btn-mini" onclick="editKategori('pemasukan', 'Bonus / Freelance', '🎁')">Edit</button>
                        <button type="button" class="btn-mini hapus">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchTab(tipe) {
        document.getElementById('btn-tab-pengeluaran').classList.remove('active');
        document.getElementById('btn-tab-pemasukan').classList.remove('active');
        document.getElementById('pane-pengeluaran').classList.remove('active');
        document.getElementById('pane-pemasukan').classList.remove('active');

        document.getElementById('btn-tab-' + tipe).classList.add('active');
        document.getElementById('pane-' + tipe).classList.add('active');
        document.getElementById('kat_tipe').value = tipe;
    }
    function editKategori(tipe, nama, ikon) {
        switchTab(tipe);
        document.getElementById('form-kat-title').innerText = 'Edit Kategori: ' + nama;
        document.getElementById('form-kat-subtitle').innerText = 'Ubah nama atau ikon kategori terpilih.';
        document.getElementById('kat_tipe').value = tipe;
        document.getElementById('kat_nama').value = nama;
        document.getElementById('kat_ikon').value = ikon;
        document.getElementById('btn-simpan-kat').innerText = 'Simpan Perubahan';
        document.getElementById('btn-batal-kat').style.display = 'block';
    }
    function resetFormKategori() {
        document.getElementById('form-kat-title').innerText = 'Tambah Kategori Baru';
        document.getElementById('form-kat-subtitle').innerText = 'Buat label kategori untuk mengelompokkan transaksi.';
        document.getElementById('form-kategori').reset();
        document.getElementById('btn-simpan-kat').innerText = '+ Simpan Kategori';
        document.getElementById('btn-batal-kat').style.display = 'none';
    }
</script>
@endsection

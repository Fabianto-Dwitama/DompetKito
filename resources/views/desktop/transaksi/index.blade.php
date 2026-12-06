@extends('desktop.layouts.app')

@section('title', 'Transaksi - DompetKito')
@section('page-heading', 'Catat Transaksi & Riwayat')

@section('content')
<style>
    .transaksi-grid {
        display: grid;
        grid-template-columns: 380px 1fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .transaksi-grid {
            grid-template-columns: 1fr;
        }
    }

    .section-title {
        font-size: 18px;
        font-weight: bold;
        margin: 0 0 6px;
        color: #4b2926;
    }

    .section-subtitle {
        font-size: 13px;
        color: #8a7b73;
        margin: 0 0 20px;
    }

    /* Form Catat Transaksi */
    .form-group {
        margin-bottom: 16px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 6px;
        color: #4b2926;
    }

    .form-control {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid #d9cbbd;
        border-radius: 10px;
        background: #ffffff;
        color: #4b2926;
        font-family: inherit;
        font-size: 14px;
        transition: border-color 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #4b2926;
    }

    .tipe-toggle {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .tipe-option input {
        display: none;
    }

    .tipe-option label {
        display: block;
        text-align: center;
        padding: 10px;
        border: 1px solid #d9cbbd;
        border-radius: 10px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        background: #ffffff;
        color: #8a7b73;
        transition: all 0.2s;
    }

    .tipe-option input[value="pengeluaran"]:checked + label {
        background: #fde8e8;
        border-color: #e05252;
        color: #b91c1c;
    }

    .tipe-option input[value="pemasukan"]:checked + label {
        background: #def7ec;
        border-color: #10b981;
        color: #047857;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 10px;
        background: #4b2926;
        color: #fffaf2;
        font-family: inherit;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 6px;
        transition: background 0.2s;
    }

    .btn-submit:hover {
        background: #67413a;
    }

    /* Kotak Filter */
    .filter-bar {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
        gap: 12px;
        margin-bottom: 20px;
        padding: 16px;
        background: #f5f1e9;
        border-radius: 14px;
        border: 1px solid #e8dfd3;
    }

    @media (max-width: 1200px) {
        .filter-bar {
            grid-template-columns: 1fr 1fr;
        }
    }

    .btn-filter {
        padding: 11px 18px;
        border: none;
        border-radius: 10px;
        background: #5a3532;
        color: #fffaf2;
        font-family: inherit;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-filter:hover {
        background: #70433c;
    }

    /* Tabel Riwayat */
    .table-wrapper {
        overflow-x: auto;
    }

    .riwayat-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .riwayat-table th {
        text-align: left;
        padding: 12px 14px;
        border-bottom: 2px solid #e8dfd3;
        color: #8a7b73;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .riwayat-table td {
        padding: 14px;
        border-bottom: 1px solid #f0e8dd;
        vertical-align: middle;
    }

    .riwayat-table tr:hover td {
        background: #faf6f0;
    }

    .badge-kantong {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        background: #f3e6d8;
        color: #5c3419;
        font-weight: bold;
    }

    .badge-kategori {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        background: #f5f1e9;
        color: #6e4d38;
    }

    .nominal-keluar {
        color: #dc2626;
        font-weight: bold;
        white-space: nowrap;
    }

    .nominal-masuk {
        color: #059669;
        font-weight: bold;
        white-space: nowrap;
    }

    .aksi-group {
        display: flex;
        gap: 8px;
    }

    .btn-aksi {
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 12px;
        border: 1px solid #d9cbbd;
        background: #ffffff;
        color: #4b2926;
        cursor: pointer;
    }

    .btn-aksi.hapus {
        border-color: #fecaca;
        color: #dc2626;
    }
</style>

<div class="transaksi-grid">
    <!-- KOLOM KIRI: Form Catat Transaksi -->
    <div class="content-card">
        <h3 class="section-title">Catat Transaksi Baru</h3>
        <p class="section-subtitle">Tambahkan pemasukan atau pengeluaran ke kantong dana Anda.</p>

        <form action="#" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Jenis Transaksi</label>
                <div class="tipe-toggle">
                    <div class="tipe-option">
                        <input type="radio" name="tipe" id="tipe_pengeluaran" value="pengeluaran" checked>
                        <label for="tipe_pengeluaran">Pengeluaran</label>
                    </div>
                    <div class="tipe-option">
                        <input type="radio" name="tipe" id="tipe_pemasukan" value="pemasukan">
                        <label for="tipe_pemasukan">Pemasukan</label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="judul">Judul / Keterangan</label>
                <input type="text" id="judul" name="judul" class="form-control" placeholder="Contoh: Makan Siang, Uang Bulanan" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="nominal">Nominal (Rp)</label>
                <input type="number" id="nominal" name="nominal" class="form-control" placeholder="Contoh: 25000" min="1" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="kantong_id">Kantong Dana</label>
                <select id="kantong_id" name="kantong_id" class="form-control" required>
                    <option value="">-- Pilih Kantong --</option>
                    <option value="1">Kantong Harian</option>
                    <option value="2">Rekening Utama</option>
                    <option value="3">Tabungan Darurat</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="kategori_id">Kategori</label>
                <select id="kategori_id" name="kategori_id" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="1">Makanan & Minuman</option>
                    <option value="2">Transportasi</option>
                    <option value="3">Uang Saku / Gaji</option>
                    <option value="4">Kebutuhan Kuliah</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="tanggal">Tanggal Transaksi</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <button type="submit" class="btn-submit">+ Simpan Transaksi</button>
        </form>
    </div>

    <!-- KOLOM KANAN: Kotak Filter & Tabel Riwayat -->
    <div class="content-card">
        <h3 class="section-title">Riwayat Transaksi</h3>
        <p class="section-subtitle">Pantau seluruh catatan arus kas Anda berdasarkan filter di bawah.</p>

        <!-- Kotak Filter -->
        <form action="" method="GET" class="filter-bar">
            <input type="text" name="search" class="form-control" placeholder="Cari keterangan transaksi..." value="{{ request('search') }}">

            <select name="tipe" class="form-control">
                <option value="">Semua Tipe</option>
                <option value="pemasukan" {{ request('tipe') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                <option value="pengeluaran" {{ request('tipe') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
            </select>

            <select name="kantong" class="form-control">
                <option value="">Semua Kantong</option>
                <option value="1">Kantong Harian</option>
                <option value="2">Rekening Utama</option>
            </select>

            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">

            <button type="submit" class="btn-filter">Filter</button>
        </form>

        <!-- Tabel Riwayat Transaksi -->
        <div class="table-wrapper">
            <table class="riwayat-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Kategori</th>
                        <th>Kantong</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>03 Des 2026</td>
                        <td><strong>Makan Siang</strong></td>
                        <td><span class="badge-kategori">Makanan & Minuman</span></td>
                        <td><span class="badge-kantong">Kantong Harian</span></td>
                        <td class="nominal-keluar">- Rp 25.000</td>
                        <td>
                            <div class="aksi-group">
                                <button type="button" class="btn-aksi">Edit</button>
                                <button type="button" class="btn-aksi hapus">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>03 Des 2026</td>
                        <td><strong>Isi Bensin</strong></td>
                        <td><span class="badge-kategori">Transportasi</span></td>
                        <td><span class="badge-kantong">Kantong Harian</span></td>
                        <td class="nominal-keluar">- Rp 40.000</td>
                        <td>
                            <div class="aksi-group">
                                <button type="button" class="btn-aksi">Edit</button>
                                <button type="button" class="btn-aksi hapus">Hapus</button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>01 Des 2026</td>
                        <td><strong>Uang Bulanan</strong></td>
                        <td><span class="badge-kategori">Uang Saku / Gaji</span></td>
                        <td><span class="badge-kantong">Rekening Utama</span></td>
                        <td class="nominal-masuk">+ Rp 1.500.000</td>
                        <td>
                            <div class="aksi-group">
                                <button type="button" class="btn-aksi">Edit</button>
                                <button type="button" class="btn-aksi hapus">Hapus</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

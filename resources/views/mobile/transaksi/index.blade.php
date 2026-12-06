<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat & Riwayat Transaksi</title>
</head>
<body>
    <h2>Catat & Riwayat Transaksi</h2>
    <a href="{{ route('dashboard') }}">Dasbor</a> |
    <a href="{{ route('kantong.index') }}">Kelola Kantong</a> |
    <a href="{{ route('kategori.index') }}">Kelola Kategori</a>
    <hr>

    @if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if($errors->any()) <p style="color:red">{{ $errors->first() }}</p> @endif

    <h3>Tambah Transaksi Baru</h3>
    <form method="POST" action="{{ route('transaksi.store') }}">
        @csrf
        <div>
            <label>Tanggal:</label>
            <input type="date" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
        </div><br>
        <div>
            <label>Kantong Dana:</label>
            <select name="kantong_id" required>
                <option value="">-- Pilih Kantong --</option>
                @foreach($kantongs as $k)
                    <option value="{{ $k->id }}" {{ old('kantong_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama }} (Saldo: Rp {{ number_format($k->saldo, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </div><br>
        <div>
            <label>Kategori:</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                        [{{ ucfirst($kat->jenis) }}] {{ $kat->nama }}
                    </option>
                @endforeach
            </select>
        </div><br>
        <div>
            <label>Nominal (Rp):</label>
            <input type="number" name="nominal" value="{{ old('nominal') }}" min="1" required>
        </div><br>
        <div>
            <label>Catatan (opsional):</label>
            <input type="text" name="catatan" value="{{ old('catatan') }}" placeholder="Contoh: Makan siang">
        </div><br>
        <button type="submit">Simpan Transaksi</button>
    </form>

    <hr>

    <h3>Filter Riwayat Transaksi</h3>
    <form method="GET" action="{{ route('transaksi.index') }}">
        <label>Dari:</label>
        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">

        <label>Sampai:</label>
        <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}">

        <select name="kantong_id">
            <option value="">Semua Kantong</option>
            @foreach($kantongs as $k)
                <option value="{{ $k->id }}" {{ request('kantong_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
            @endforeach
        </select>

        <select name="kategori_id">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
            @endforeach
        </select>

        <select name="jenis">
            <option value="">Semua Jenis</option>
            <option value="pemasukan" {{ request('jenis') == 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
            <option value="pengeluaran" {{ request('jenis') == 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
        </select>

        <button type="submit">Filter</button>
        <a href="{{ route('transaksi.index') }}">Reset</a>
    </form>

    <p>
        <strong>Total Pemasukan (Filter):</strong> Rp {{ number_format($totalPemasukan, 0, ',', '.') }} |
        <strong>Total Pengeluaran (Filter):</strong> Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
    </p>

    <hr>

    <h3>Daftar Riwayat Transaksi</h3>
    @forelse($transaksis as $t)
        <div style="margin-bottom: 15px; padding: 10px; border: 1px solid #ccc;">
            <p>
                <strong>{{ $t->tanggal_transaksi->format('d M Y') }}</strong> |
                <span>{{ strtoupper($t->jenis) }}</span> |
                <strong>Rp {{ number_format($t->nominal, 0, ',', '.') }}</strong><br>
                Kantong: {{ $t->kantong->nama ?? '-' }} |
                Kategori: {{ $t->kategori->nama ?? '-' }} |
                Catatan: {{ $t->catatan ?: '-' }}
            </p>

            <form method="POST" action="{{ route('transaksi.update', $t->id) }}" style="display:inline;">
                @csrf
                @method('PUT')
                <input type="date" name="tanggal_transaksi" value="{{ $t->tanggal_transaksi->format('Y-m-d') }}" required>
                <select name="kantong_id" required>
                    @foreach($kantongs as $k)
                        <option value="{{ $k->id }}" {{ $t->kantong_id == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
                <select name="kategori_id" required>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ $t->kategori_id == $kat->id ? 'selected' : '' }}>
                            [{{ ucfirst($kat->jenis) }}] {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
                <input type="number" name="nominal" value="{{ (int) $t->nominal }}" min="1" required>
                <input type="text" name="catatan" value="{{ $t->catatan }}" placeholder="Catatan">
                <button type="submit">Simpan Edit</button>
            </form>

            <form method="POST" action="{{ route('transaksi.destroy', $t->id) }}" style="display:inline;" onsubmit="return confirm('Hapus transaksi ini? Saldo kantong akan disesuaikan kembali.')">
                @csrf
                @method('DELETE')
                <button type="submit" style="color:red;">Hapus</button>
            </form>
        </div>
    @empty
        <p>Belum ada riwayat transaksi.</p>
    @endforelse
</body>
</html>
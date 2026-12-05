<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Kelola Kategori</title></head>
<body>
    <h2>Kelola Kategori Transaksi</h2>
    <a href="{{ route('dashboard') }}">Dasbor</a> | <a href="{{ route('kantong.index') }}">Kelola Kantong</a>
    <hr>

    @if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if($errors->any()) <p style="color:red">{{ $errors->first() }}</p> @endif

    <h3>Tambah Kategori Baru</h3>
    <form method="POST" action="{{ route('kategori.store') }}">
        @csrf
        <input type="text" name="nama" placeholder="Nama kategori (misal: Gaji, Makan)" required>
        <select name="jenis" required>
            <option value="pengeluaran">Pengeluaran</option>
            <option value="pemasukan">Pemasukan</option>
        </select>
        <button type="submit">Tambah</button>
    </form>
    <hr>

    <h3>Kategori Pemasukan</h3>
    @forelse($kategoriPemasukan as $kat)
        <div style="margin-bottom: 8px;">
            <form method="POST" action="{{ route('kategori.update', $kat->id) }}" style="display:inline;">
                @csrf @method('PUT')
                <input type="text" name="nama" value="{{ $kat->nama }}" required>
                <select name="jenis">
                    <option value="pemasukan" selected>Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
                <button type="submit">Ubah</button>
            </form>
            <form method="POST" action="{{ route('kategori.destroy', $kat->id) }}" style="display:inline;" onsubmit="return confirm('Hapus kategori?')">
                @csrf @method('DELETE')
                <button type="submit" style="color:red;">Hapus</button>
            </form>
        </div>
    @empty
        <p>Belum ada kategori pemasukan.</p>
    @endforelse

    <h3>Kategori Pengeluaran</h3>
    @forelse($kategoriPengeluaran as $kat)
        <div style="margin-bottom: 8px;">
            <form method="POST" action="{{ route('kategori.update', $kat->id) }}" style="display:inline;">
                @csrf @method('PUT')
                <input type="text" name="nama" value="{{ $kat->nama }}" required>
                <select name="jenis">
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran" selected>Pengeluaran</option>
                </select>
                <button type="submit">Ubah</button>
            </form>
            <form method="POST" action="{{ route('kategori.destroy', $kat->id) }}" style="display:inline;" onsubmit="return confirm('Hapus kategori?')">
                @csrf @method('DELETE')
                <button type="submit" style="color:red;">Hapus</button>
            </form>
        </div>
    @empty
        <p>Belum ada kategori pengeluaran.</p>
    @endforelse
</body>
</html>
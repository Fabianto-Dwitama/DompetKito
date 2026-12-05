<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Kelola Kantong</title></head>
<body>
    <h2>Kelola Kantong Dana</h2>
    <p><strong>Total Semua Saldo:</strong> Rp {{ number_format($totalSaldo, 0, ',', '.') }}</p>
    <a href="{{ route('dashboard') }}">Dasbor</a> | <a href="{{ route('kategori.index') }}">Kelola Kategori</a>
    <hr>

    @if(session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    @if($errors->any()) <p style="color:red">{{ $errors->first() }}</p> @endif

    <h3>Tambah Kantong Baru</h3>
    <form method="POST" action="{{ route('kantong.store') }}">
        @csrf
        <input type="text" name="nama" placeholder="Nama kantong (misal: Tunai, BCA)" required>
        <input type="number" name="saldo" placeholder="Saldo awal (opsional)" min="0">
        <button type="submit">Tambah</button>
    </form>
    <hr>

    <h3>Daftar Kantong Saya</h3>
    @forelse($kantongs as $k)
        <div style="margin-bottom: 15px; padding: 10px; border: 1px solid #ccc;">
            <form method="POST" action="{{ route('kantong.update', $k->id) }}" style="display:inline;">
                @csrf
                @method('PUT')
                <input type="text" name="nama" value="{{ $k->nama }}" required>
                <input type="number" name="saldo" value="{{ (int) $k->saldo }}" min="0" required>
                <button type="submit">Simpan Perubahan</button>
            </form>

            <form method="POST" action="{{ route('kantong.destroy', $k->id) }}" style="display:inline;" onsubmit="return confirm('Hapus kantong ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" style="color:red;">Hapus</button>
            </form>
        </div>
    @empty
        <p>Belum ada kantong dana.</p>
    @endforelse
</body>
</html>
<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    /**
     * Menampilkan daftar kategori yang sudah dipisah antara Pemasukan & Pengeluaran
     */
    public function index()
    {
        $user = Auth::user();

        $kategoriPemasukan = $user->kategoris()
            ->where('jenis', 'pemasukan')
            ->latest()
            ->get();

        $kategoriPengeluaran = $user->kategoris()
            ->where('jenis', 'pengeluaran')
            ->latest()
            ->get();

        return $this->renderView('kategori.index', compact('kategoriPemasukan', 'kategoriPengeluaran'));
    }

    /**
     * Menyimpan kategori baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|in:pemasukan,pengeluaran',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
            'jenis.required' => 'Jenis kategori wajib dipilih.',
            'jenis.in' => 'Jenis kategori harus pemasukan atau pengeluaran.',
        ]);

        Auth::user()->kategoris()->create([
            'nama' => $validated['nama'],
            'jenis' => $validated['jenis'],
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui nama atau jenis kategori yang sudah ada
     */
    public function update(Request $request, Kategori $kategori)
    {
        // Pastikan kategori ini milik user yang sedang login
        abort_if($kategori->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke kategori ini.');

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|in:pemasukan,pengeluaran',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
            'jenis.required' => 'Jenis kategori wajib dipilih.',
            'jenis.in' => 'Jenis kategori harus pemasukan atau pengeluaran.',
        ]);

        $kategori->update([
            'nama' => $validated['nama'],
            'jenis' => $validated['jenis'],
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori (Soft Delete)
     */
    public function destroy(Kategori $kategori)
    {
        // Pastikan kategori ini milik user yang sedang login
        abort_if($kategori->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke kategori ini.');

        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Kantong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KantongController extends Controller
{
    /**
     * Menampilkan daftar seluruh kantong milik user yang sedang login
     */
    public function index()
    {
        $kantongs = Auth::user()->kantongs()->latest()->get();
        $totalSaldo = $kantongs->sum('saldo');

        return $this->renderView('kantong.index', compact('kantongs', 'totalSaldo'));
    }

    /**
     * Menyimpan kantong dana baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'saldo' => 'nullable|numeric|min:0',
        ], [
            'nama.required' => 'Nama kantong wajib diisi.',
            'nama.max' => 'Nama kantong maksimal 100 karakter.',
            'saldo.numeric' => 'Saldo awal harus berupa angka.',
            'saldo.min' => 'Saldo awal tidak boleh kurang dari 0.',
        ]);

        Auth::user()->kantongs()->create([
            'nama' => $validated['nama'],
            'saldo' => $validated['saldo'] ?? 0,
        ]);

        return back()->with('success', 'Kantong baru berhasil ditambahkan.');
    }

    /**
     * Memperbarui nama atau saldo kantong yang sudah ada
     */
    public function update(Request $request, Kantong $kantong)
    {
        // Pastikan kantong ini benar-benar milik user yang sedang login
        abort_if($kantong->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke kantong ini.');

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'saldo' => 'required|numeric|min:0',
        ], [
            'nama.required' => 'Nama kantong wajib diisi.',
            'saldo.required' => 'Saldo wajib diisi.',
            'saldo.numeric' => 'Saldo harus berupa angka.',
            'saldo.min' => 'Saldo tidak boleh kurang dari 0.',
        ]);

        $kantong->update([
            'nama' => $validated['nama'],
            'saldo' => $validated['saldo'],
        ]);

        return back()->with('success', 'Data kantong berhasil diperbarui.');
    }

    /**
     * Menghapus kantong (Soft Delete)
     */
    public function destroy(Kantong $kantong)
    {
        // Pastikan kantong ini benar-benar milik user yang sedang login
        abort_if($kantong->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke kantong ini.');

        $kantong->delete();

        return back()->with('success', 'Kantong berhasil dihapus.');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Kantong;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar riwayat transaksi beserta filter
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Data kantong & kategori untuk pilihan dropdown form dan dropdown filter
        $kantongs = $user->kantongs()->latest()->get();
        $kategoris = $user->kategoris()->latest()->get();

        // Query dasar riwayat transaksi milik user yang sedang login
        $query = $user->transaksis()->with(['kantong', 'kategori']);

        // Filter berdasarkan tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_mulai);
        }

        // Filter berdasarkan tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_selesai);
        }

        // Filter berdasarkan kantong
        if ($request->filled('kantong_id')) {
            $query->where('kantong_id', $request->kantong_id);
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter berdasarkan jenis (pemasukan / pengeluaran)
        if ($request->filled('jenis') && in_array($request->jenis, ['pemasukan', 'pengeluaran'])) {
            $query->where('jenis', $request->jenis);
        }

        $transaksis = $query->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->get();

        // Ringkasan total dari hasil filter saat ini
        $totalPemasukan = $transaksis->where('jenis', 'pemasukan')->sum('nominal');
        $totalPengeluaran = $transaksis->where('jenis', 'pengeluaran')->sum('nominal');

        return $this->renderView('transaksi.index', compact(
            'transaksis',
            'kantongs',
            'kategoris',
            'totalPemasukan',
            'totalPengeluaran'
        ));
    }

    /**
     * Menyimpan transaksi baru dan mengubah saldo kantong otomatis
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kantong_id' => 'required|exists:kantongs,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'nominal' => 'required|numeric|min:1',
            'tanggal_transaksi' => 'required|date',
            'catatan' => 'nullable|string|max:255',
        ], [
            'kantong_id.required' => 'Kantong dana wajib dipilih.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'nominal.required' => 'Nominal transaksi wajib diisi.',
            'nominal.numeric' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal minimal Rp 1.',
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal_transaksi.date' => 'Format tanggal tidak valid.',
        ]);

        // Pastikan kantong dan kategori benar-benar milik user yang sedang login
        $kantong = Kantong::where('id', $validated['kantong_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategori = Kategori::where('id', $validated['kategori_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Jenis transaksi otomatis mengikuti jenis kategori
        $jenis = $kategori->jenis;

        // Cegah pengeluaran jika saldo kantong tidak cukup
        if ($jenis === 'pengeluaran' && $kantong->saldo < $validated['nominal']) {
            return back()->withErrors([
                'nominal' => 'Saldo kantong ' . $kantong->nama . ' tidak mencukupi (Sisa: Rp ' . number_format($kantong->saldo, 0, ',', '.') . ').',
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $kantong, $kategori, $jenis) {
            Transaksi::create([
                'user_id' => Auth::id(),
                'kantong_id' => $kantong->id,
                'kategori_id' => $kategori->id,
                'jenis' => $jenis,
                'nominal' => $validated['nominal'],
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            if ($jenis === 'pemasukan') {
                $kantong->increment('saldo', $validated['nominal']);
            } else {
                $kantong->decrement('saldo', $validated['nominal']);
            }
        });

        return back()->with('success', 'Transaksi berhasil dicatat dan saldo kantong diperbarui.');
    }

    /**
     * Memperbarui transaksi dan menghitung ulang saldo kantong lama & baru
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke transaksi ini.');

        $validated = $request->validate([
            'kantong_id' => 'required|exists:kantongs,id',
            'kategori_id' => 'required|exists:kategoris,id',
            'nominal' => 'required|numeric|min:1',
            'tanggal_transaksi' => 'required|date',
            'catatan' => 'nullable|string|max:255',
        ], [
            'kantong_id.required' => 'Kantong dana wajib dipilih.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'nominal.required' => 'Nominal transaksi wajib diisi.',
            'nominal.min' => 'Nominal minimal Rp 1.',
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        // Cek kepemilikan kantong & kategori tujuan
        $kantongTujuan = Kantong::where('id', $validated['kantong_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategoriBaru = Kategori::where('id', $validated['kategori_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $jenisBaru = $kategoriBaru->jenis;

        DB::transaction(function () use ($transaksi, $validated, $kantongTujuan, $kategoriBaru, $jenisBaru) {
            // 1. Kembalikan dulu efek transaksi lama ke kantong lama
            $kantongLama = Kantong::withTrashed()->findOrFail($transaksi->kantong_id);
            if ($transaksi->jenis === 'pemasukan') {
                $kantongLama->decrement('saldo', $transaksi->nominal);
            } else {
                $kantongLama->increment('saldo', $transaksi->nominal);
            }

            // 2. Muat ulang saldo terbaru kantong tujuan setelah dikembalikan
            $kantongBaru = Kantong::findOrFail($kantongTujuan->id);

            // 3. Cek kecukupan saldo jika transaksi baru berupa pengeluaran
            if ($jenisBaru === 'pengeluaran' && $kantongBaru->saldo < $validated['nominal']) {
                throw ValidationException::withMessages([
                    'nominal' => 'Saldo kantong ' . $kantongBaru->nama . ' tidak mencukupi untuk perubahan ini.',
                ]);
            }

            // 4. Simpan perubahan transaksi
            $transaksi->update([
                'kantong_id' => $kantongBaru->id,
                'kategori_id' => $kategoriBaru->id,
                'jenis' => $jenisBaru,
                'nominal' => $validated['nominal'],
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // 5. Terapkan efek transaksi baru ke saldo kantong tujuan
            if ($jenisBaru === 'pemasukan') {
                $kantongBaru->increment('saldo', $validated['nominal']);
            } else {
                $kantongBaru->decrement('saldo', $validated['nominal']);
            }
        });

        return back()->with('success', 'Transaksi berhasil diubah dan saldo disesuaikan.');
    }

    /**
     * Menghapus transaksi dan mengembalikan saldo kantong
     */
    public function destroy(Transaksi $transaksi)
    {
        abort_if($transaksi->user_id !== Auth::id(), 403, 'Anda tidak memiliki akses ke transaksi ini.');

        DB::transaction(function () use ($transaksi) {
            $kantong = Kantong::withTrashed()->find($transaksi->kantong_id);

            if ($kantong) {
                if ($transaksi->jenis === 'pemasukan') {
                    // Cegah saldo menjadi minus jika pemasukan yang sudah terpakai dihapus
                    if ($kantong->saldo < $transaksi->nominal) {
                        throw ValidationException::withMessages([
                            'error' => 'Transaksi pemasukan ini tidak dapat dihapus karena saldonya sudah terpakai.',
                        ]);
                    }
                    $kantong->decrement('saldo', $transaksi->nominal);
                } else {
                    $kantong->increment('saldo', $transaksi->nominal);
                }
            }

            $transaksi->delete();
        });

        return back()->with('success', 'Transaksi berhasil dihapus dan saldo kantong dikembalikan.');
    }
}
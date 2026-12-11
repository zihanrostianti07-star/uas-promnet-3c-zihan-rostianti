<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;

/**
 * Keranjang disimpan di SESSION dengan bentuk array:
 *   session('keranjang') = [ id_kamar => jumlah_kamar, ... ]
 */
class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);

        $daftarKamar = Kamar::with('tipeKamar')
            ->whereIn('id', array_keys($keranjang))
            ->get();

        // Buang id kamar yang sudah dihapus admin dari session
        session(['keranjang' => collect($keranjang)->only($daftarKamar->pluck('id')->all())->all()]);

        $items = $daftarKamar->map(fn ($kamar) => [
            'kamar' => $kamar,
            'jumlah' => $keranjang[$kamar->id],
            'subtotal' => $kamar->harga * $keranjang[$kamar->id],
        ]);

        $totalPerMalam = $items->sum('subtotal');

        return view('user.keranjang', compact('items', 'totalPerMalam'));
    }

    // Menambahkan kamar ke keranjang
    public function store(Request $request, Kamar $kamar)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $keranjang = session('keranjang', []);
        $jumlahBaru = ($keranjang[$kamar->id] ?? 0) + $request->jumlah;

        if ($jumlahBaru > $kamar->stok) {
            return back()->with('error', "Stok {$kamar->nama_kamar} hanya tersisa {$kamar->stok} kamar.");
        }

        $keranjang[$kamar->id] = $jumlahBaru;
        session(['keranjang' => $keranjang]);

        return redirect()->route('user.keranjang.index')
            ->with('success', "{$kamar->nama_kamar} ditambahkan ke keranjang.");
    }

    // Mengubah jumlah kamar pada keranjang
    public function update(Request $request, Kamar $kamar)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        if ($request->jumlah > $kamar->stok) {
            return back()->with('error', "Stok {$kamar->nama_kamar} hanya tersisa {$kamar->stok} kamar.");
        }

        $keranjang = session('keranjang', []);
        $keranjang[$kamar->id] = (int) $request->jumlah;
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Jumlah kamar diperbarui.');
    }

    // Menghapus satu kamar dari keranjang
    public function destroy(Kamar $kamar)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$kamar->id]);
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Kamar dihapus dari keranjang.');
    }
}

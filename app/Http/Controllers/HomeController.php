<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Halaman beranda: kamar unggulan + info hotel
    public function beranda()
    {
        $kamarUnggulan = Kamar::with('tipeKamar')
            ->where('stok', '>', 0)
            ->orderByDesc('harga')
            ->take(3)
            ->get();

        // Angka ringkasan untuk bagian counter di beranda
        $totalTipe = TipeKamar::count();
        $totalKamar = Kamar::count();
        $stokTersedia = Kamar::sum('stok');

        return view('user.home', compact('kamarUnggulan', 'totalTipe', 'totalKamar', 'stokTersedia'));
    }

    // Katalog kamar + pencarian (?q=) + filter tipe (?tipe=) + pagination
    public function katalogKamar(Request $request)
    {
        $tipe = TipeKamar::orderBy('nama_tipe')->get();

        $kamar = Kamar::with('tipeKamar')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_kamar', 'like', "%{$cari}%"))
            ->when($request->tipe, fn ($query, $idTipe) => $query->where('tipe_kamar_id', $idTipe))
            ->orderBy('harga')
            ->paginate(6)
            ->withQueryString();

        return view('user.katalog-kamar', compact('kamar', 'tipe'));
    }

    // Detail satu kamar (route model binding)
    public function detailKamar(Kamar $kamar)
    {
        $kamar->load('tipeKamar');

        return view('user.detail-kamar', compact('kamar'));
    }
}

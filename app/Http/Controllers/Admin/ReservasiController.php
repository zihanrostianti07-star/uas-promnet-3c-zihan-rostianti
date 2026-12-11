<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    // Halaman transaksi: daftar semua reservasi + cari kode/nama + filter status
    public function index(Request $request)
    {
        $reservasi = Reservasi::with('user')
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('kode', 'like', "%{$cari}%")
                        ->orWhere('nama_tamu', 'like', "%{$cari}%");
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservasi.index', compact('reservasi'));
    }

    public function show(Reservasi $reservasi)
    {
        $reservasi->load(['detail', 'user']);

        return view('admin.reservasi.show', compact('reservasi'));
    }

    /**
     * Mengubah status reservasi.
     * - dikonfirmasi : stok tetap berkurang
     * - selesai      : tamu sudah check-out -> kamar kosong lagi, stok dikembalikan
     * - dibatalkan   : stok dikembalikan
     * Status "selesai" dan "dibatalkan" bersifat final.
     */
    public function status(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'status' => 'required|in:dikonfirmasi,selesai,dibatalkan',
        ]);

        if (! $reservasi->masihAktif()) {
            return back()->with('error', 'Reservasi ini sudah final dan tidak bisa diubah lagi.');
        }

        DB::transaction(function () use ($request, $reservasi) {
            $reservasi->update(['status' => $request->status]);

            if (in_array($request->status, ['selesai', 'dibatalkan'])) {
                $reservasi->kembalikanStok();
            }
        });

        return back()->with('success', 'Status reservasi diubah menjadi ' . $request->status . '.');
    }
}

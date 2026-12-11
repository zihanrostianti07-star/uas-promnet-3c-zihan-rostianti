<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Reservasi;
use App\Models\TipeKamar;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTipe = TipeKamar::count();
        $totalKamar = Kamar::count();
        $stokTersedia = Kamar::sum('stok');
        $totalReservasi = Reservasi::count();
        $reservasiMenunggu = Reservasi::where('status', 'menunggu')->count();
        $totalTamu = User::where('role', 'user')->count();

        // Pendapatan dihitung dari reservasi yang sudah dikonfirmasi atau selesai
        $pendapatan = Reservasi::whereIn('status', ['dikonfirmasi', 'selesai'])->sum('total');

        $reservasiTerbaru = Reservasi::with('user')->latest()->take(5)->get();
        $stokMenipis = Kamar::where('stok', '<=', 3)->orderBy('stok')->get();

        return view('admin.dashboard', compact(
            'totalTipe', 'totalKamar', 'stokTersedia', 'totalReservasi',
            'reservasiMenunggu', 'totalTamu', 'pendapatan',
            'reservasiTerbaru', 'stokMenipis'
        ));
    }
}

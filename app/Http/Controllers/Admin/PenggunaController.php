<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    // Daftar pengguna + pencarian nama/email
    public function index(Request $request)
    {
        $pengguna = User::withCount('reservasi')
            ->when($request->q, function ($query, $cari) {
                $query->where(function ($sub) use ($cari) {
                    $sub->where('name', 'like', "%{$cari}%")
                        ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', compact('pengguna'));
    }
}

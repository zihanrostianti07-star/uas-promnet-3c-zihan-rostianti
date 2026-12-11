<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class TipeKamarController extends Controller
{
    public function index(Request $request)
    {
        $tipe = TipeKamar::withCount('kamar')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_tipe', 'like', "%{$cari}%"))
            ->orderBy('nama_tipe')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tipe-kamar.index', compact('tipe'));
    }

    public function create()
    {
        $tipe = new TipeKamar();

        return view('admin.tipe-kamar.create', compact('tipe'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        TipeKamar::create($data);

        return redirect()->route('admin.tipe-kamar.index')
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    // Nama parameter harus $tipe_kamar agar cocok dengan {tipe_kamar} pada route
    public function edit(TipeKamar $tipe_kamar)
    {
        $tipe = $tipe_kamar;

        return view('admin.tipe-kamar.edit', compact('tipe'));
    }

    public function update(Request $request, TipeKamar $tipe_kamar)
    {
        $data = $this->validasi($request);

        $tipe_kamar->update($data);

        return redirect()->route('admin.tipe-kamar.index')
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(TipeKamar $tipe_kamar)
    {
        // Perhatian: semua kamar pada tipe ini ikut terhapus (cascadeOnDelete)
        $tipe_kamar->delete();

        return redirect()->route('admin.tipe-kamar.index')
            ->with('success', 'Tipe kamar beserta kamarnya berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_tipe' => 'required|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
        ], [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute melebihi batas yang diizinkan.',
        ], [
            'nama_tipe' => 'Nama tipe',
            'deskripsi' => 'Deskripsi',
        ]);
    }
}

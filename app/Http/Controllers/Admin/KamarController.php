<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    // Read: daftar kamar + pencarian + filter tipe + pagination
    public function index(Request $request)
    {
        $tipe = TipeKamar::orderBy('nama_tipe')->get();

        $kamar = Kamar::with('tipeKamar')
            ->when($request->q, fn ($query, $cari) => $query->where('nama_kamar', 'like', "%{$cari}%"))
            ->when($request->tipe, fn ($query, $idTipe) => $query->where('tipe_kamar_id', $idTipe))
            ->orderBy('nama_kamar')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kamar.index', compact('kamar', 'tipe'));
    }

    // Create 1/2: tampilkan form
    public function create()
    {
        $tipe = TipeKamar::orderBy('nama_tipe')->get();
        $kamar = new Kamar();

        return view('admin.kamar.create', compact('tipe', 'kamar'));
    }

    // Create 2/2: validasi lalu simpan
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            // Disimpan ke storage/app/public/kamar/... lalu mengembalikan "kamar/namafile.jpg"
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        Kamar::create($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    // Read (satu data)
    public function show(Kamar $kamar)
    {
        return view('admin.kamar.show', compact('kamar'));
    }

    // Update 1/2: tampilkan form berisi data lama
    public function edit(Kamar $kamar)
    {
        $tipe = TipeKamar::orderBy('nama_tipe')->get();

        return view('admin.kamar.edit', compact('kamar', 'tipe'));
    }

    // Update 2/2: validasi lalu simpan perubahan
    public function update(Request $request, Kamar $kamar)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('foto')) {
            $this->hapusFileLama($kamar);
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        $kamar->update($data);

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    // Delete
    public function destroy(Kamar $kamar)
    {
        $this->hapusFileLama($kamar);

        $kamar->delete();

        return redirect()->route('admin.kamar.index')
            ->with('success', 'Kamar berhasil dihapus.');
    }

    // Aturan validasi dipakai bersama oleh store() dan update()
    private function validasi(Request $request): array
    {
        return $request->validate([
            'tipe_kamar_id' => 'required|exists:tipe_kamar,id',
            'nama_kamar' => 'required|string|max:120',
            'ukuran' => 'required|integer|min:10|max:500',
            'kapasitas' => 'required|integer|min:1|max:10',
            'tipe_ranjang' => 'required|string|max:60',
            'pemandangan' => 'required|string|max:60',
            'harga' => 'required|integer|min:100000',
            'stok' => 'required|integer|min:0',
            'fasilitas' => 'nullable|string|max:500',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute terlalu kecil.',
            'max' => ':attribute melebihi batas yang diizinkan.',
            'exists' => ':attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat jpg, jpeg, png, atau webp.',
        ], [
            'tipe_kamar_id' => 'Tipe kamar',
            'nama_kamar' => 'Nama kamar',
            'ukuran' => 'Ukuran',
            'kapasitas' => 'Kapasitas',
            'tipe_ranjang' => 'Tipe ranjang',
            'pemandangan' => 'Pemandangan',
            'harga' => 'Harga',
            'stok' => 'Stok',
            'fasilitas' => 'Fasilitas',
            'deskripsi' => 'Deskripsi',
            'foto' => 'Foto',
        ]);
    }

    // Foto "bawaan/..." adalah file yang ditaruh manual, tidak boleh dihapus otomatis
    private function hapusFileLama(Kamar $kamar): void
    {
        if ($kamar->foto && ! str_starts_with($kamar->foto, 'bawaan/')) {
            Storage::disk('public')->delete($kamar->foto);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Reservasi;
use App\Models\ReservasiDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    // Riwayat reservasi milik user yang sedang login
    public function index()
    {
        $reservasi = Reservasi::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('user.reservasi.index', compact('reservasi'));
    }

    public function show(Reservasi $reservasi)
    {
        $this->pastikanMilikSendiri($reservasi);

        $reservasi->load('detail');

        return view('user.reservasi.show', compact('reservasi'));
    }

    // Halaman checkout: form tanggal menginap + ringkasan keranjang
    public function create()
    {
        $items = $this->isiKeranjang();

        if ($items->isEmpty()) {
            return redirect()->route('user.katalog-kamar')
                ->with('error', 'Keranjang masih kosong. Pilih kamar terlebih dahulu.');
        }

        $totalPerMalam = $items->sum('subtotal');

        return view('user.checkout', compact('items', 'totalPerMalam'));
    }

    /**
     * Checkout:
     * 1. validasi form
     * 2. cek stok setiap kamar (dikunci agar tidak bentrok dengan tamu lain)
     * 3. simpan reservasi + rincian
     * 4. KURANGI stok kamar di database
     * 5. kosongkan keranjang (session)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_tamu' => 'required|string|max:100',
            'telepon' => 'required|string|max:20',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'catatan' => 'nullable|string|max:500',
        ], [
            'required' => ':attribute wajib diisi.',
            'after_or_equal' => ':attribute tidak boleh sebelum hari ini.',
            'after' => ':attribute harus setelah tanggal check-in.',
            'max' => ':attribute melebihi batas yang diizinkan.',
        ], [
            'nama_tamu' => 'Nama tamu',
            'telepon' => 'Nomor telepon',
            'check_in' => 'Tanggal check-in',
            'check_out' => 'Tanggal check-out',
            'catatan' => 'Catatan',
        ]);

        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('user.katalog-kamar')
                ->with('error', 'Keranjang masih kosong.');
        }

        $jumlahMalam = (int) Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));

        try {
            $reservasi = DB::transaction(function () use ($keranjang, $data, $jumlahMalam) {
                // lockForUpdate: baris kamar dikunci sampai transaksi selesai
                $daftarKamar = Kamar::whereIn('id', array_keys($keranjang))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                // 1) cek stok semua kamar dulu, sekaligus hitung total
                $total = 0;
                foreach ($keranjang as $idKamar => $jumlah) {
                    $kamar = $daftarKamar->get($idKamar);

                    if (! $kamar || $kamar->stok < $jumlah) {
                        $nama = $kamar ? $kamar->nama_kamar : 'yang dipilih';
                        throw new \RuntimeException("Stok kamar {$nama} tidak mencukupi. Silakan ubah keranjang.");
                    }

                    $total += $kamar->harga * $jumlah * $jumlahMalam;
                }

                // 2) simpan data reservasi
                $reservasi = Reservasi::create([
                    'user_id' => Auth::id(),
                    'kode' => 'IND' . now()->format('ymd') . strtoupper(Str::random(4)),
                    'nama_tamu' => $data['nama_tamu'],
                    'telepon' => $data['telepon'],
                    'check_in' => $data['check_in'],
                    'check_out' => $data['check_out'],
                    'jumlah_malam' => $jumlahMalam,
                    'total' => $total,
                    'status' => 'menunggu',
                    'catatan' => $data['catatan'] ?? null,
                ]);

                // 3) simpan rincian + kurangi stok
                foreach ($keranjang as $idKamar => $jumlah) {
                    $kamar = $daftarKamar->get($idKamar);

                    ReservasiDetail::create([
                        'reservasi_id' => $reservasi->id,
                        'kamar_id' => $kamar->id,
                        'nama_kamar' => $kamar->nama_kamar,
                        'harga' => $kamar->harga,
                        'jumlah_kamar' => $jumlah,
                        'subtotal' => $kamar->harga * $jumlah * $jumlahMalam,
                    ]);

                    $kamar->decrement('stok', $jumlah);
                }

                return $reservasi;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('user.keranjang.index')->with('error', $e->getMessage());
        }

        // Keranjang dikosongkan setelah checkout berhasil
        session()->forget('keranjang');

        return redirect()->route('user.reservasi.show', $reservasi)
            ->with('success', 'Reservasi berhasil dibuat. Kode reservasi Anda: ' . $reservasi->kode);
    }

    // User membatalkan reservasinya sendiri (hanya selama masih "menunggu")
    public function batal(Reservasi $reservasi)
    {
        $this->pastikanMilikSendiri($reservasi);

        if ($reservasi->status !== 'menunggu') {
            return back()->with('error', 'Hanya reservasi berstatus "menunggu" yang bisa dibatalkan.');
        }

        DB::transaction(function () use ($reservasi) {
            $reservasi->update(['status' => 'dibatalkan']);
            $reservasi->kembalikanStok(); // stok kamar dikembalikan
        });

        return back()->with('success', 'Reservasi dibatalkan dan stok kamar dikembalikan.');
    }

    // Mengubah isi session keranjang menjadi daftar item lengkap dengan data kamar
    private function isiKeranjang()
    {
        $keranjang = session('keranjang', []);

        return Kamar::with('tipeKamar')
            ->whereIn('id', array_keys($keranjang))
            ->get()
            ->map(fn ($kamar) => [
                'kamar' => $kamar,
                'jumlah' => $keranjang[$kamar->id],
                'subtotal' => $kamar->harga * $keranjang[$kamar->id],
            ]);
    }

    // Satu user tidak boleh melihat reservasi milik user lain
    private function pastikanMilikSendiri(Reservasi $reservasi): void
    {
        abort_if($reservasi->user_id !== Auth::id(), 403, 'Ini bukan reservasi Anda.');
    }
}

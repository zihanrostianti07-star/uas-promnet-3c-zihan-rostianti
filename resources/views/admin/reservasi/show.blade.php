@extends('layout.admin')

@section('title', 'Detail Reservasi')
@section('subtitle', 'Kode ' . $reservasi->kode)

@section('content')
    @include('admin._alert')

    <div class="text-start">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Data Tamu</h5>
                    <span class="badge-table {{ $reservasi->badge_admin }}">{{ ucfirst($reservasi->status) }}</span>
                </div>

                <table class="table table-borderless">
                    <tr>
                        <th style="width: 150px;">Nama tamu</th>
                        <td>{{ $reservasi->nama_tamu }}</td>
                    </tr>
                    <tr>
                        <th>Akun</th>
                        <td class="text-break">{{ $reservasi->user->email }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $reservasi->telepon }}</td>
                    </tr>
                    <tr>
                        <th>Check-in</th>
                        <td>{{ $reservasi->check_in->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Check-out</th>
                        <td>{{ $reservasi->check_out->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Lama menginap</th>
                        <td>{{ $reservasi->jumlah_malam }} malam</td>
                    </tr>
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $reservasi->catatan ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $reservasi->created_at->format('d M Y H:i') }}</td>
                    </tr>
                </table>

                {{-- Ubah status hanya jika reservasi masih aktif --}}
                <h5 class="mb-3 mt-4">Ubah Status</h5>
                @if ($reservasi->masihAktif())
                    <form action="{{ route('admin.reservasi.status', $reservasi) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="form-select" aria-label="Status baru">
                            <option value="dikonfirmasi" @selected($reservasi->status === 'dikonfirmasi')>Dikonfirmasi</option>
                            <option value="selesai">Selesai (tamu check-out)</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                        <button type="submit" class="btn-custom btn-custom-primary">Simpan</button>
                    </form>
                    <p class="small text-muted mt-2 mb-0">
                        Status "selesai" dan "dibatalkan" mengembalikan stok kamar dan tidak dapat diubah lagi.
                    </p>
                @else
                    <p class="small text-muted mb-0">Reservasi ini sudah final.</p>
                @endif
            </div>

            <div class="col-lg-7">
                <h5 class="mb-3">Rincian Kamar</h5>

                <div class="table-card-custom">
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Kamar</th>
                                    <th>Harga/malam</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($reservasi->detail as $detail)
                                    <tr>
                                        <td class="table-product-name">{{ $detail->nama_kamar }}</td>
                                        <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td>{{ $detail->jumlah_kamar }}</td>
                                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total ({{ $reservasi->jumlah_malam }} malam)</td>
                                    <td class="fw-bold">{{ $reservasi->total_rupiah }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <a href="{{ route('admin.reservasi.index') }}" class="btn-custom btn-custom-secondary mt-3">Kembali</a>
            </div>
        </div>
    </div>
@endsection

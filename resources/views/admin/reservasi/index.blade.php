@extends('layout.admin')

@section('title', 'Data Reservasi')
@section('subtitle', 'Daftar transaksi reservasi dari semua tamu')

@section('content')
    @include('admin._alert')

    {{-- Cari kode / nama tamu + filter status (method GET, tanpa @csrf) --}}
    <form action="{{ route('admin.reservasi.index') }}" method="GET" class="d-flex flex-wrap gap-2 mb-3 form-cari">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode / nama tamu...">
        <select name="status" class="form-select" aria-label="Filter status">
            <option value="">Semua status</option>
            @foreach (['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-custom btn-custom-primary">
            <i class="bi bi-search"></i> Cari
        </button>
        <a href="{{ route('admin.reservasi.index') }}" class="btn-custom btn-custom-secondary">Reset</a>
    </form>

    <div class="table-card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Tamu</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $item)
                        <tr>
                            <td>{{ $reservasi->firstItem() + $loop->index }}</td>
                            <td class="table-product-name">{{ $item->kode }}</td>
                            <td>{{ $item->nama_tamu }}<div class="small text-muted">{{ $item->user->email }}</div></td>
                            <td>{{ $item->check_in->format('d M Y') }}</td>
                            <td>{{ $item->check_out->format('d M Y') }}</td>
                            <td>{{ $item->total_rupiah }}</td>
                            <td><span class="badge-table {{ $item->badge_admin }}">{{ ucfirst($item->status) }}</span></td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('admin.reservasi.show', $item) }}"
                                       class="btn-custom btn-custom-primary btn-custom-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">Reservasi tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $reservasi->links() }}
        </div>
    </div>
@endsection

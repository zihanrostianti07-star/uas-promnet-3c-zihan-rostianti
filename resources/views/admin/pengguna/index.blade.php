@extends('layout.admin')

@section('title', 'Data Pengguna')
@section('subtitle', 'Daftar akun admin dan tamu')

@section('content')
    {{-- Pencarian nama / email (method GET, tanpa @csrf) --}}
    <form action="{{ route('admin.pengguna.index') }}" method="GET" class="d-flex gap-2 mb-3 form-cari">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email...">
        <button type="submit" class="btn-custom btn-custom-primary">
            <i class="bi bi-search"></i> Cari
        </button>
        <a href="{{ route('admin.pengguna.index') }}" class="btn-custom btn-custom-secondary">Reset</a>
    </form>

    <div class="table-card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Reservasi</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengguna as $item)
                        <tr>
                            <td>{{ $pengguna->firstItem() + $loop->index }}</td>
                            <td class="table-product-name">{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>
                                <span class="badge-table {{ $item->role === 'admin' ? 'info' : 'secondary' }}">{{ $item->role }}</span>
                            </td>
                            <td>{{ $item->reservasi_count }}</td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Pengguna tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $pengguna->links() }}
        </div>
    </div>
@endsection

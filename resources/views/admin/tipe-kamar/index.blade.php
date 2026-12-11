@extends('layout.admin')

@section('title', 'Tipe Kamar')
@section('subtitle', 'Kelompok tipe kamar hotel (tabel induk)')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        {{-- Pencarian: form GET, kata kunci tampil di URL (?q=...), tanpa @csrf --}}
        <form action="{{ route('admin.tipe-kamar.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari tipe kamar...">
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>

        <a href="{{ route('admin.tipe-kamar.create') }}" class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-lg"></i> Tambah Tipe
        </a>
    </div>

    <div class="table-card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tipe</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Kamar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tipe as $item)
                        <tr>
                            <td>{{ $tipe->firstItem() + $loop->index }}</td>
                            <td class="table-product-name">{{ $item->nama_tipe }}</td>
                            <td class="text-start">{{ Str::limit($item->deskripsi, 80) }}</td>
                            <td>{{ $item->kamar_count }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.tipe-kamar.edit', $item) }}"
                                       class="btn-custom btn-custom-warning btn-custom-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.tipe-kamar.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Tipe ini punya {{ $item->kamar_count }} kamar. Semua kamarnya ikut terhapus. Lanjutkan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data tipe kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $tipe->links() }}
        </div>
    </div>
@endsection

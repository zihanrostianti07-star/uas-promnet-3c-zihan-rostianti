@extends('layout.admin')

@section('title', 'Data Kamar')
@section('subtitle', 'Kelola kamar, harga, stok, dan foto')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        {{-- Cari nama kamar + filter tipe (method GET, tanpa @csrf) --}}
        <form action="{{ route('admin.kamar.index') }}" method="GET" class="d-flex flex-wrap gap-2 form-cari">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama kamar...">
            <select name="tipe" class="form-select" aria-label="Filter tipe">
                <option value="">Semua tipe</option>
                @foreach ($tipe as $item)
                    <option value="{{ $item->id }}" @selected(request('tipe') == $item->id)>{{ $item->nama_tipe }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="{{ route('admin.kamar.index') }}" class="btn-custom btn-custom-secondary">Reset</a>
        </form>

        <a href="{{ route('admin.kamar.create') }}" class="btn-custom btn-custom-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kamar
        </a>
    </div>

    <div class="table-card-custom">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Kamar</th>
                        <th>Tipe</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kamar as $item)
                        <tr>
                            {{-- firstItem() + index agar nomor lanjut di halaman berikutnya --}}
                            <td>{{ $kamar->firstItem() + $loop->index }}</td>
                            <td><img src="{{ $item->foto_url }}" alt="{{ $item->nama_kamar }}" class="table-thumb"></td>
                            <td class="table-product-name">{{ $item->nama_kamar }}</td>
                            <td>{{ $item->tipeKamar->nama_tipe }}</td>
                            <td>{{ $item->harga_rupiah }}</td>
                            <td>
                                @if ($item->stok == 0)
                                    <span class="badge-table failed">{{ $item->stok }}</span>
                                @elseif ($item->stok <= 3)
                                    <span class="badge-table pending">{{ $item->stok }}</span>
                                @else
                                    <span class="badge-table success">{{ $item->stok }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.kamar.show', $item) }}"
                                       class="btn-custom btn-custom-primary btn-custom-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('admin.kamar.edit', $item) }}"
                                       class="btn-custom btn-custom-warning btn-custom-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.kamar.destroy', $item) }}" method="POST"
                                          onsubmit="return confirm('Hapus kamar {{ $item->nama_kamar }}?')">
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
                            <td colspan="7" class="text-center">Kamar tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-center">
            {{ $kamar->links() }}
        </div>
    </div>
@endsection

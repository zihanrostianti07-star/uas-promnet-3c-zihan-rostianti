@extends('layout.admin')

@section('title', 'Detail Kamar')
@section('subtitle', 'Informasi lengkap satu kamar')

@section('content')
    <div class="text-start">
        <div class="row g-4">
            <div class="col-md-5">
                <img src="{{ $kamar->foto_url }}" alt="{{ $kamar->nama_kamar }}" class="room-hero-img">
            </div>

            <div class="col-md-7">
                <h4 class="mb-3">{{ $kamar->nama_kamar }}</h4>

                <table class="table table-borderless">
                    <tr>
                        <th style="width: 160px;">Tipe</th>
                        <td>{{ $kamar->tipeKamar->nama_tipe }}</td>
                    </tr>
                    <tr>
                        <th>Ukuran</th>
                        <td>{{ $kamar->ukuran }} m&sup2;</td>
                    </tr>
                    <tr>
                        <th>Kapasitas</th>
                        <td>{{ $kamar->kapasitas }} tamu</td>
                    </tr>
                    <tr>
                        <th>Tipe ranjang</th>
                        <td>{{ $kamar->tipe_ranjang }}</td>
                    </tr>
                    <tr>
                        <th>Pemandangan</th>
                        <td>{{ $kamar->pemandangan }}</td>
                    </tr>
                    <tr>
                        <th>Harga</th>
                        <td>{{ $kamar->harga_rupiah }} / malam</td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>
                            @if ($kamar->stok > 0)
                                <span class="badge-table success">Tersedia ({{ $kamar->stok }})</span>
                            @else
                                <span class="badge-table failed">Penuh</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Fasilitas</th>
                        <td>{{ $kamar->fasilitas ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $kamar->deskripsi }}</td>
                    </tr>
                </table>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.kamar.edit', $kamar) }}" class="btn-custom btn-custom-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('admin.kamar.index') }}" class="btn-custom btn-custom-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection

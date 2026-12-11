@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan data Hotel Indigo Bandung')

@section('content')
    <div class="text-start">

        {{-- Kartu statistik: data dihitung di DashboardController --}}
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-custom card-hover-shadow h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title">Jenis Kamar</h6>
                            <h3 class="card-value">{{ $totalKamar }}</h3>
                        </div>
                        <i class="bi bi-door-open card-icon text-primary"></i>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-custom card-hover-shadow h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title">Stok Kamar Tersedia</h6>
                            <h3 class="card-value">{{ $stokTersedia }}</h3>
                        </div>
                        <i class="bi bi-key card-icon text-success"></i>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-custom card-hover-shadow h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title">Total Reservasi</h6>
                            <h3 class="card-value">{{ $totalReservasi }}</h3>
                        </div>
                        <i class="bi bi-calendar-check card-icon text-warning"></i>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card card-custom card-hover-shadow h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title">Menunggu Konfirmasi</h6>
                            <h3 class="card-value">{{ $reservasiMenunggu }}</h3>
                        </div>
                        <i class="bi bi-hourglass-split card-icon text-danger"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-lg-4">
                <div class="card card-custom card-hover-shadow h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title">Tipe Kamar</h6>
                            <h3 class="card-value">{{ $totalTipe }}</h3>
                        </div>
                        <i class="bi bi-tags card-icon text-primary"></i>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="card card-custom card-hover-shadow h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title">Tamu Terdaftar</h6>
                            <h3 class="card-value">{{ $totalTamu }}</h3>
                        </div>
                        <i class="bi bi-people card-icon text-success"></i>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-lg-4">
                <div class="card card-custom card-hover-shadow h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title">Pendapatan</h6>
                            <h3 class="card-value fs-4">Rp {{ number_format($pendapatan, 0, ',', '.') }}</h3>
                            <small class="text-muted">Reservasi dikonfirmasi + selesai</small>
                        </div>
                        <i class="bi bi-cash-stack card-icon text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Reservasi terbaru --}}
            <div class="col-xl-8">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="mb-0">Reservasi Terbaru</h5>
                    <a href="{{ route('admin.reservasi.index') }}" class="small">Lihat semua</a>
                </div>

                <div class="table-card-custom">
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Tamu</th>
                                    <th>Check-in</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reservasiTerbaru as $item)
                                    <tr>
                                        <td class="table-product-name">
                                            <a href="{{ route('admin.reservasi.show', $item) }}">{{ $item->kode }}</a>
                                        </td>
                                        <td>{{ $item->nama_tamu }}</td>
                                        <td>{{ $item->check_in->format('d M Y') }}</td>
                                        <td>{{ $item->total_rupiah }}</td>
                                        <td><span class="badge-table {{ $item->badge_admin }}">{{ ucfirst($item->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada reservasi.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Stok menipis --}}
            <div class="col-xl-4">
                <h5 class="mb-2">Stok Menipis (&le; 3)</h5>

                <div class="table-card-custom">
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Kamar</th>
                                    <th>Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($stokMenipis as $item)
                                    <tr>
                                        <td class="table-product-name">
                                            <a href="{{ route('admin.kamar.edit', $item) }}">{{ $item->nama_kamar }}</a>
                                        </td>
                                        <td>
                                            <span class="badge-table {{ $item->stok == 0 ? 'failed' : 'pending' }}">{{ $item->stok }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center">Semua stok aman.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

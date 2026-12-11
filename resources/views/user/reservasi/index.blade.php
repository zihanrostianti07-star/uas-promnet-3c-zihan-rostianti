@extends('layout.user')

@section('title', 'Reservasi Saya')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                    <h1>Reservasi Saya</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li> / Reservasi Saya</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <section class="section-padding">
        <div class="container">
            @include('user._alert')

            <div class="hotel-panel">
                <div class="table-responsive">
                    <table class="table hotel-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th class="text-end">Total</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reservasi as $item)
                                <tr>
                                    <td class="fw-bold">{{ $item->kode }}</td>
                                    <td>{{ $item->check_in->format('d M Y') }}</td>
                                    <td>{{ $item->check_out->format('d M Y') }}</td>
                                    <td class="text-end">{{ $item->total_rupiah }}</td>
                                    <td><span class="badge {{ $item->badge }}">{{ ucfirst($item->status) }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('user.reservasi.show', $item) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        Belum ada reservasi. <a href="{{ route('user.katalog-kamar') }}">Pesan kamar sekarang</a>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $reservasi->links() }}
            </div>
        </div>
    </section>
@endsection

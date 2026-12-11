@extends('layout.user')

@section('title', 'Detail Reservasi')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                    <h1>Reservasi {{ $reservasi->kode }}</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li><a href="{{ route('user.reservasi.index') }}"> / Reservasi Saya</a></li>
                        <li> / Detail</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <section class="section-padding">
        <div class="container">
            @include('user._alert')

            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="hotel-panel">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Data Tamu</h5>
                            <span class="badge fs-6 {{ $reservasi->badge }}">{{ ucfirst($reservasi->status) }}</span>
                        </div>

                        <table class="table table-borderless table-sm mb-0">
                            <tr><th style="width: 140px;">Nama tamu</th><td>{{ $reservasi->nama_tamu }}</td></tr>
                            <tr><th>Telepon</th><td>{{ $reservasi->telepon }}</td></tr>
                            <tr><th>Check-in</th><td>{{ $reservasi->check_in->format('d M Y') }}, 15.00</td></tr>
                            <tr><th>Check-out</th><td>{{ $reservasi->check_out->format('d M Y') }}, 12.00</td></tr>
                            <tr><th>Lama menginap</th><td>{{ $reservasi->jumlah_malam }} malam</td></tr>
                            <tr><th>Catatan</th><td>{{ $reservasi->catatan ?: '-' }}</td></tr>
                        </table>
                    </div>

                    {{-- User hanya boleh membatalkan saat status masih "menunggu" --}}
                    @if ($reservasi->status === 'menunggu')
                        <form action="{{ route('user.reservasi.batal', $reservasi) }}" method="POST" class="mt-3"
                              onsubmit="return confirm('Yakin membatalkan reservasi ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-danger w-100">Batalkan Reservasi</button>
                        </form>
                    @endif
                </div>

                <div class="col-lg-7">
                    <div class="hotel-panel">
                        <h5>Rincian Kamar</h5>
                        <div class="table-responsive">
                            <table class="table hotel-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Kamar</th>
                                        <th class="text-end">Harga/malam</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reservasi->detail as $detail)
                                        <tr>
                                            <td>{{ $detail->nama_kamar }}</td>
                                            <td class="text-end">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                            <td class="text-center">{{ $detail->jumlah_kamar }}</td>
                                            <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end">Total ({{ $reservasi->jumlah_malam }} malam)</th>
                                        <th class="text-end" style="color:#525fe1;">{{ $reservasi->total_rupiah }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@extends('layout.user')

@section('title', 'Keranjang')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                    <h1>Keranjang Reservasi</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li> / Keranjang</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <section class="section-padding">
        <div class="container">
            @include('user._alert')

            @if ($items->isEmpty())
                <div class="hotel-panel text-center">
                    <p class="mb-3">Keranjang Anda masih kosong.</p>
                    <a href="{{ route('user.katalog-kamar') }}" class="btn_one">Pilih Kamar</a>
                </div>
            @else
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="hotel-panel">
                            <div class="table-responsive">
                                <table class="table hotel-table align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Kamar</th>
                                            <th>Jumlah</th>
                                            <th class="text-end">Subtotal / malam</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($items as $item)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="{{ $item['kamar']->foto_url }}" alt="{{ $item['kamar']->nama_kamar }}"
                                                             style="width: 84px; height: 56px; object-fit: cover; border-radius: 8px;">
                                                        <div>
                                                            <strong>{{ $item['kamar']->nama_kamar }}</strong>
                                                            <div class="small text-muted">{{ $item['kamar']->harga_rupiah }} / malam</div>
                                                            <div class="small text-muted">Stok tersedia: {{ $item['kamar']->stok }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    {{-- Ubah jumlah: PATCH lewat @method --}}
                                                    <form action="{{ route('user.keranjang.update', $item['kamar']) }}" method="POST" class="d-flex gap-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="number" name="jumlah" min="1" max="{{ $item['kamar']->stok }}"
                                                               value="{{ $item['jumlah'] }}" class="form-control form-control-sm"
                                                               style="max-width: 80px;" aria-label="Jumlah kamar">
                                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Ubah</button>
                                                    </form>
                                                </td>
                                                <td class="text-end fw-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                                <td class="text-end">
                                                    <form action="{{ route('user.keranjang.destroy', $item['kamar']) }}" method="POST"
                                                          onsubmit="return confirm('Hapus kamar ini dari keranjang?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="hotel-panel">
                            <h5>Ringkasan</h5>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total per malam</span>
                                <strong>Rp {{ number_format($totalPerMalam, 0, ',', '.') }}</strong>
                            </div>
                            <p class="small text-muted">Total akhir dihitung setelah Anda memilih tanggal check-in dan check-out.</p>
                            <a href="{{ route('user.checkout.create') }}" class="btn_one d-block text-center">Lanjut ke Checkout</a>
                            <a href="{{ route('user.katalog-kamar') }}" class="d-block text-center mt-3 small">Tambah kamar lain</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

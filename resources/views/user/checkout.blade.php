@extends('layout.user')

@section('title', 'Checkout')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                    <h1>Checkout Reservasi</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li><a href="{{ route('user.keranjang.index') }}"> / Keranjang</a></li>
                        <li> / Checkout</li>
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
                <div class="col-lg-7">
                    <form action="{{ route('user.checkout.store') }}" method="POST" class="hotel-panel">
                        @csrf

                        <h5>Data Tamu</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="nama_tamu" class="form-label">Nama tamu</label>
                                <input type="text" id="nama_tamu" name="nama_tamu"
                                       value="{{ old('nama_tamu', Auth::user()->name) }}"
                                       class="form-control @error('nama_tamu') is-invalid @enderror">
                                @error('nama_tamu')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telepon" class="form-label">Nomor telepon</label>
                                <input type="text" id="telepon" name="telepon" value="{{ old('telepon') }}"
                                       placeholder="08xxxxxxxxxx"
                                       class="form-control @error('telepon') is-invalid @enderror">
                                @error('telepon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="check_in" class="form-label">Check-in (mulai 15.00)</label>
                                <input type="date" id="check_in" name="check_in" min="{{ now()->toDateString() }}"
                                       value="{{ old('check_in') }}"
                                       class="form-control @error('check_in') is-invalid @enderror">
                                @error('check_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="check_out" class="form-label">Check-out (sebelum 12.00)</label>
                                <input type="date" id="check_out" name="check_out" min="{{ now()->addDay()->toDateString() }}"
                                       value="{{ old('check_out') }}"
                                       class="form-control @error('check_out') is-invalid @enderror">
                                @error('check_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="catatan" class="form-label">Catatan (opsional)</label>
                                <textarea id="catatan" name="catatan" rows="3"
                                          placeholder="Contoh: kamar lantai atas, tambahan bantal"
                                          class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn_one border-0">Konfirmasi Reservasi</button>
                            <a href="{{ route('user.keranjang.index') }}" class="btn btn-outline-secondary d-flex align-items-center">Kembali</a>
                        </div>
                    </form>
                </div>

                <div class="col-lg-5">
                    <div class="hotel-panel">
                        <h5>Ringkasan Kamar</h5>
                        @foreach ($items as $item)
                            <div class="d-flex justify-content-between small mb-2">
                                <span>{{ $item['kamar']->nama_kamar }} &times; {{ $item['jumlah'] }}</span>
                                <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total per malam</strong>
                            <strong style="color:#525fe1;">Rp {{ number_format($totalPerMalam, 0, ',', '.') }}</strong>
                        </div>
                        <p class="small text-muted mt-3 mb-0">
                            Total akhir = total per malam &times; jumlah malam. Setelah reservasi dibuat, stok kamar langsung berkurang dan pembayaran dilakukan di hotel saat check-in.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

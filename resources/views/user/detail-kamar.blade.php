@extends('layout.user')

@section('title', $kamar->nama_kamar)

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                    <h1>{{ $kamar->nama_kamar }}</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li><a href="{{ route('user.katalog-kamar') }}"> / Katalog Kamar</a></li>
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
                <div class="col-lg-7">
                    <img src="{{ $kamar->foto_url }}" alt="{{ $kamar->nama_kamar }}" class="room-hero-img">

                    <h5 class="mt-4">Deskripsi</h5>
                    <p>{{ $kamar->deskripsi }}</p>

                    <h5 class="mt-4">Fasilitas Kamar</h5>
                    <ul class="list-unstyled row">
                        @foreach ($kamar->daftar_fasilitas as $fasilitas)
                            <li class="col-sm-6 mb-1"><span class="ti-check"></span> {{ $fasilitas }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-lg-5">
                    <div class="hotel-panel">
                        <span class="badge text-bg-primary mb-2">{{ $kamar->tipeKamar->nama_tipe }}</span>
                        <h4>{{ $kamar->nama_kamar }}</h4>

                        <table class="table table-borderless table-sm mb-3">
                            <tr><th style="width: 130px;">Ukuran</th><td>{{ $kamar->ukuran }} m&sup2;</td></tr>
                            <tr><th>Kapasitas</th><td>Maks. {{ $kamar->kapasitas }} tamu</td></tr>
                            <tr><th>Ranjang</th><td>{{ $kamar->tipe_ranjang }}</td></tr>
                            <tr><th>Pemandangan</th><td>{{ $kamar->pemandangan }}</td></tr>
                        </table>

                        <div class="d-flex justify-content-between align-items-end mb-3">
                            <div>
                                <div class="fs-3 fw-bold" style="color:#525fe1;">{{ $kamar->harga_rupiah }}</div>
                                <small class="text-muted">per kamar / malam</small>
                            </div>
                            @if ($kamar->stok > 0)
                                <span class="badge text-bg-success">Tersedia {{ $kamar->stok }} kamar</span>
                            @else
                                <span class="badge text-bg-secondary">Penuh</span>
                            @endif
                        </div>

                        {{-- Tombol pesan berbeda untuk tamu, user, dan admin --}}
                        @guest
                            <a href="{{ route('login') }}" class="btn_one d-block text-center">Masuk untuk memesan</a>
                        @endguest

                        @auth
                            @if (Auth::user()->isAdmin())
                                <div class="alert alert-info alert-hotel mb-0 small">Akun admin tidak dapat memesan kamar. Gunakan akun user.</div>
                            @elseif ($kamar->stok > 0)
                                <form action="{{ route('user.keranjang.store', $kamar) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <select name="jumlah" class="form-select w-auto" aria-label="Jumlah kamar">
                                        @for ($i = 1; $i <= min($kamar->stok, 5); $i++)
                                            <option value="{{ $i }}">{{ $i }} kamar</option>
                                        @endfor
                                    </select>
                                    <button type="submit" class="btn_one flex-fill border-0">Tambah ke Keranjang</button>
                                </form>
                            @else
                                <button class="btn btn-secondary w-100" disabled>Kamar penuh</button>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

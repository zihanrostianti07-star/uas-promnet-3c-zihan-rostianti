@extends('layout.user')

@section('title', 'Beranda')

@section('content')
    <!-- START HOME -->
    <section class="home_bg hb_height" style="background-image: url({{ asset('assetsUser/img/bg/home-bg.jpg') }}); background-size:cover; background-position: center center;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-12 col-xs-12">
                    <div class="hero-text ht_top">
                        <h1><span>Hotel Indigo</span> Bandung Dago Pakar</h1>
                        <p>Hotel butik bergaya Art Deco dengan infinity pool, dua restoran, dan kids club gratis di tengah udara sejuk Dago Pakar. Pesan kamar Anda sekarang.</p>
                    </div>
                    <div class="home_sb">
                        {{-- Form pencarian memakai method GET (tidak perlu @csrf) --}}
                        <form action="{{ route('user.katalog-kamar') }}" method="GET" class="banner_subs">
                            <input type="text" name="q" class="form-control home_si" placeholder="Cari kamar, contoh: Suite, Twin" required="required">
                            <button type="submit" class="subscribe__btn">Cari <i class="fa fa-search"></i></button>
                        </form>
                    </div>
                </div><!--- END COL -->

                <div class="col-lg-6 col-sm-12 col-xs-12">
                    <div class="hero-text-img">
                        @if ($kamarUnggulan->isNotEmpty())
                            <img src="{{ asset('img/hero.jpg') }}" />
                        @endif
                        <div class="home_ps">
                            <span class="ti-home"></span>
                            <h2>{{ $totalKamar }}</h2>
                            <p>Jenis kamar</p>
                        </div>
                    </div>
                </div><!--- END COL -->
            </div><!--- END ROW -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END HOME -->

    <!-- START COUNTER -->
    <section class="count_area counter_feature">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-sm-6 col-xs-12">
                    <div class="single-counter">
                        <span class="ti-folder sc_one"></span>
                        <h2 class="counter-num">{{ $totalTipe }}</h2>
                        <p>Tipe Kamar</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-xs-12">
                    <div class="single-counter">
                        <span class="ti-home sc_two"></span>
                        <h2 class="counter-num">{{ $totalKamar }}</h2>
                        <p>Jenis Kamar</p>
                    </div>
                </div><!-- END COL -->
                <div class="col-lg-3 col-sm-6 col-xs-12">
                    <div class="single-counter">
                        <span class="ti-key sc_three"></span>
                        <h2 class="counter-num">{{ $stokTersedia }}</h2>
                        <p>Kamar Tersedia</p>
                    </div>
                </div><!-- END COL -->
                <div class="col-lg-3 col-sm-6 col-xs-12">
                    <div class="single-counter">
                        <span class="ti-user sc_four"></span>
                        <h2 class="counter-num">2</h2>
                        <p>Restoran</p>
                    </div>
                </div><!-- END COL -->
            </div><!--- END ROW -->
        </div><!--- END CONTAINER -->
    </section>
    <!-- END COUNTER -->

    <!-- START KAMAR UNGGULAN -->
    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h2>Kamar Unggulan</h2>
                        <p>Pilihan favorit tamu kami</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @forelse ($kamarUnggulan as $item)
                    <div class="col-lg-4 col-sm-6 col-xs-12">
                        @include('user._kartu-kamar', ['item' => $item])
                    </div><!-- END COL -->
                @empty
                    <div class="col-12 text-center">
                        <p>Belum ada kamar yang tersedia.</p>
                    </div>
                @endforelse
            </div><!-- END ROW -->

            <div class="text-center mt-3">
                <a href="{{ route('user.katalog-kamar') }}" class="btn_one">Lihat Semua Kamar</a>
            </div>
        </div><!-- END CONTAINER -->
    </section>
    <!-- END KAMAR UNGGULAN -->

    <!-- START FASILITAS -->
    <section class="section-padding" style="background: #f5f6fd;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h2>Fasilitas Hotel</h2>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                @php
                    $fasilitas = [
                        ['fa-tint', 'Infinity Pool', 'Kolam renang outdoor dengan pemandangan, plus kolam anak'],
                        ['fa-cutlery', 'Dua Restoran', 'Joempa (Indonesia & internasional) dan Karbon (dinner & cocktail)'],
                        ['fa-child', 'Kids Club', 'Area bermain dan kegiatan anak gratis untuk tamu'],
                        ['fa-heartbeat', 'Fitness Center', 'Gym 24 jam dan sesi yoga'],
                        ['fa-wifi', 'Wi-Fi Gratis', 'Koneksi internet di kamar dan area publik'],
                        ['fa-car', 'Parkir & EV Charging', 'Parkir gratis, valet, dan titik pengisian mobil listrik'],
                        ['fa-users', 'Meeting & Wedding', 'Ruang pertemuan dan layanan pernikahan'],
                        ['fa-bell', 'Layanan 24 Jam', 'Front desk, concierge, dan room service'],
                    ];
                @endphp

                @foreach ($fasilitas as [$ikon, $judul, $isi])
                    <div class="col-6 col-lg-3">
                        <div class="facility-tile">
                            <i class="fa {{ $ikon }}"></i>
                            <h6>{{ $judul }}</h6>
                            <p>{{ $isi }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- END FASILITAS -->

    <!-- START LOKASI -->
    <section class="section-padding">
        <div class="container">
            <div class="hotel-panel">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4>Lokasi</h4>
                        <p class="mb-1"><span class="ti-map"></span> Jl. Raya Resort Dago Pakar Raya No. 3, Ciburial, Cimenyan, Bandung, Jawa Barat 40198</p>
                        <p class="mb-1"><span class="ti-time"></span> Check-in 15.00 WIB &middot; Check-out 12.00 WIB</p>
                        <p class="mb-0 small">Sekitar 5 menit berkendara dari Institut Teknologi Bandung.</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        @guest
                            <a href="{{ route('register') }}" class="btn_one">Daftar &amp; Pesan Sekarang</a>
                        @endguest
                        @auth
                            <a href="{{ route('user.katalog-kamar') }}" class="btn_one">Pesan Kamar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END LOKASI -->
@endsection

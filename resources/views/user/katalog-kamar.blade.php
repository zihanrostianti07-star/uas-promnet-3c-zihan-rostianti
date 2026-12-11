@extends('layout.user')

@section('title', 'Katalog Kamar')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                    <h1>Katalog Kamar</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li> / Katalog Kamar</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <!-- START KATALOG KAMAR -->
    <section class="section-padding">
        <div class="container">
            @include('user._alert')

            {{-- Form pencarian + filter tipe (method GET, tanpa @csrf) --}}
            <form action="{{ route('user.katalog-kamar') }}" method="GET" class="hotel-panel mb-5">
                <div class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label for="q" class="form-label">Cari nama kamar</label>
                        <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Contoh: King, Twin, Suite">
                    </div>
                    <div class="col-md-4">
                        <label for="tipe" class="form-label">Tipe kamar</label>
                        <select id="tipe" name="tipe" class="form-select">
                            <option value="">Semua tipe</option>
                            @foreach ($tipe as $item)
                                <option value="{{ $item->id }}" @selected(request('tipe') == $item->id)>{{ $item->nama_tipe }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn_one flex-fill border-0">Cari</button>
                        <a href="{{ route('user.katalog-kamar') }}" class="btn btn-outline-secondary d-flex align-items-center">Reset</a>
                    </div>
                </div>
            </form>

            <div class="row">
                @forelse ($kamar as $item)
                    <div class="col-lg-4 col-sm-6 col-xs-12">
                        @include('user._kartu-kamar', ['item' => $item])
                    </div><!-- END COL -->
                @empty
                    <div class="col-12 text-center">
                        <p>Kamar tidak ditemukan.</p>
                    </div>
                @endforelse
            </div><!-- END ROW -->

            <div class="mt-3 d-flex justify-content-center">
                {{ $kamar->links() }}
            </div>
        </div><!-- END CONTAINER -->
    </section>
    <!-- END KATALOG KAMAR -->
@endsection

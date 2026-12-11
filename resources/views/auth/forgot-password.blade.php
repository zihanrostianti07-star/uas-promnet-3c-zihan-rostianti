@extends('layout.user')

@section('title', 'Lupa Password')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                    <h1>Lupa Password</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li> / Lupa Password</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- END SECTION TOP -->

    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 offset-lg-3 col-md-8 offset-md-2">
                    <div class="hotel-panel">
                        <p class="small text-muted">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.</p>

                        @if (session('status'))
                            <div class="alert alert-success alert-hotel">{{ session('status') }}</div>
                        @endif

                        <form action="{{ route('password.email') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                    class="form-control @error('email') is-invalid @enderror">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn_one w-100">Kirim Tautan Reset</button>
                        </form>

                        <div class="text-center mt-3 small">
                            <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

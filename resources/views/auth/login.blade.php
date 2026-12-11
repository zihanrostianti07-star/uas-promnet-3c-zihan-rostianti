@extends('layout.user')

@section('title', 'Masuk')

@section('content')
    <!-- START SECTION TOP -->
    <section class="section-top">
        <div class="container">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                    <h1>Masuk</h1>
                    <ul>
                        <li><a href="{{ route('user.beranda') }}">Home</a></li>
                        <li> / Masuk</li>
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
                        <h5>Masuk ke akun Anda</h5>

                        {{-- Pesan status dari Breeze (misalnya setelah reset password) --}}
                        @if (session('status'))
                            <div class="alert alert-success alert-hotel">{{ session('status') }}</div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                                    class="form-control @error('email') is-invalid @enderror">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" id="password" name="password" required
                                    class="form-control @error('password') is-invalid @enderror">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" id="remember_me" name="remember" class="form-check-input">
                                <label for="remember_me" class="form-check-label">Ingat saya</label>
                            </div>

                            <button type="submit" class="btn_one w-100">Masuk</button>
                        </form>

                        <div class="d-flex justify-content-between mt-3 small">
                            <a href="{{ route('password.request') }}">Lupa password?</a>
                            <a href="{{ route('register') }}">Belum punya akun? Daftar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

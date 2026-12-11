{{-- Halaman profil dipakai admin DAN user, tetapi layoutnya berbeda --}}
@extends(Auth::user()->isAdmin() ? 'layout.admin' : 'layout.user')

@section('title', 'Profil Saya')
@section('subtitle', 'Perbarui data akun Anda')

@section('content')
    @if (Auth::user()->isAdmin())
        {{-- POV admin: konten di dalam kartu Spark Admin (kartu rata tengah, jadi dibungkus text-start) --}}
        <div class="text-start">
            @include('profile._form')
        </div>
    @else
        {{-- POV user: banner judul + konten Eduleb --}}
        <section class="section-top">
            <div class="container">
                <div class="col-lg-10 offset-lg-1 text-center">
                    <div class="section-top-title wow fadeInRight" data-wow-duration="1s" data-wow-delay="0.3s" data-wow-offset="0">
                        <h1>Profil Saya</h1>
                        <ul>
                            <li><a href="{{ route('user.beranda') }}">Home</a></li>
                            <li> / Profil Saya</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        @include('profile._form')
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection

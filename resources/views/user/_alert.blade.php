{{-- Pesan flash untuk halaman user: with('success', ...) dan with('error', ...) --}}
@if (session('success'))
    <div class="alert alert-success alert-hotel" role="alert">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-hotel" role="alert">{{ session('error') }}</div>
@endif

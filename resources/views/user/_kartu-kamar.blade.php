{{-- Kartu satu kamar (memakai .single_course milik Eduleb). Dipakai di beranda dan katalog. Variabel: $item --}}
<div class="single_course">
    <div class="single_c_img">
        <a href="{{ route('user.detail-kamar', $item) }}">
            <img src="{{ $item->foto_url }}" class="img-fluid" alt="{{ $item->nama_kamar }}" loading="lazy" />
        </a>
        <span>{{ $item->tipeKamar->nama_tipe }}</span>
    </div>

    <h4><a href="{{ route('user.detail-kamar', $item) }}">{{ $item->nama_kamar }}</a></h4>

    <div class="kamar-meta">
        <p><span class="ti-ruler-alt"> </span> {{ $item->ukuran }} m&sup2;</p>
        <p><span class="ti-user"> </span> {{ $item->kapasitas }} tamu</p>
        <p><span class="ti-layout-column2"> </span> {{ $item->tipe_ranjang }}</p>
    </div>

    @if ($item->stok > 0)
        <div class="price">{{ $item->harga_rupiah }} / malam</div>
        @if ($item->stok <= 3)
            <p class="text-danger small mb-2">Tersisa {{ $item->stok }} kamar!</p>
        @endif
    @else
        <div class="price text-danger">Status - Penuh</div>
    @endif
</div>

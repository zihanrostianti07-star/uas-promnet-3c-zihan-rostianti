{{-- Form kamar: dipakai bersama oleh create dan edit. Variabel: $kamar, $tipe --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <label for="nama_kamar" class="form-label">Nama Kamar</label>
        <input type="text" id="nama_kamar" name="nama_kamar"
               value="{{ old('nama_kamar', $kamar->nama_kamar) }}"
               class="form-control @error('nama_kamar') is-invalid @enderror">
        @error('nama_kamar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="tipe_kamar_id" class="form-label">Tipe Kamar</label>
        <select id="tipe_kamar_id" name="tipe_kamar_id"
                class="form-select @error('tipe_kamar_id') is-invalid @enderror">
            <option value="">-- Pilih tipe --</option>
            @foreach ($tipe as $item)
                <option value="{{ $item->id }}"
                    @selected(old('tipe_kamar_id', $kamar->tipe_kamar_id) == $item->id)>
                    {{ $item->nama_tipe }}
                </option>
            @endforeach
        </select>
        @error('tipe_kamar_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="ukuran" class="form-label">Ukuran (m&sup2;)</label>
        <input type="number" id="ukuran" name="ukuran" min="10"
               value="{{ old('ukuran', $kamar->ukuran) }}"
               class="form-control @error('ukuran') is-invalid @enderror">
        @error('ukuran')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="kapasitas" class="form-label">Kapasitas (tamu)</label>
        <input type="number" id="kapasitas" name="kapasitas" min="1"
               value="{{ old('kapasitas', $kamar->kapasitas) }}"
               class="form-control @error('kapasitas') is-invalid @enderror">
        @error('kapasitas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="tipe_ranjang" class="form-label">Tipe Ranjang</label>
        <input type="text" id="tipe_ranjang" name="tipe_ranjang" placeholder="1 King Bed"
               value="{{ old('tipe_ranjang', $kamar->tipe_ranjang) }}"
               class="form-control @error('tipe_ranjang') is-invalid @enderror">
        @error('tipe_ranjang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="pemandangan" class="form-label">Pemandangan</label>
        <input type="text" id="pemandangan" name="pemandangan" placeholder="City View"
               value="{{ old('pemandangan', $kamar->pemandangan) }}"
               class="form-control @error('pemandangan') is-invalid @enderror">
        @error('pemandangan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga per Malam (Rp)</label>
        <input type="number" id="harga" name="harga" min="100000"
               value="{{ old('harga', $kamar->harga) }}"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok Kamar Tersedia</label>
        <input type="number" id="stok" name="stok" min="0"
               value="{{ old('stok', $kamar->stok) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="fasilitas" class="form-label">Fasilitas <small class="text-muted">(pisahkan dengan koma)</small></label>
        <input type="text" id="fasilitas" name="fasilitas" placeholder="AC, Wi-Fi gratis, Minibar"
               value="{{ old('fasilitas', $kamar->fasilitas) }}"
               class="form-control @error('fasilitas') is-invalid @enderror">
        @error('fasilitas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kamar->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="foto" class="form-label">Foto Kamar <small class="text-muted">(JPG/PNG/WEBP, maks. 2 MB)</small></label>
        <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        {{-- Pada halaman edit tampilkan foto saat ini --}}
        @if ($kamar->exists)
            <img src="{{ $kamar->foto_url }}" alt="Foto {{ $kamar->nama_kamar }}"
                 class="img-thumbnail mt-2" style="max-height: 120px;">
            <small class="text-muted d-block">Foto saat ini. Kosongkan jika tidak ingin mengganti.</small>
        @endif
    </div>
</div>

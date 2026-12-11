{{-- Form tipe kamar: dipakai bersama oleh create dan edit. Variabel: $tipe --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_tipe" class="form-label">Nama Tipe</label>
        <input type="text" id="nama_tipe" name="nama_tipe"
               value="{{ old('nama_tipe', $tipe->nama_tipe) }}"
               class="form-control @error('nama_tipe') is-invalid @enderror">
        @error('nama_tipe')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $tipe->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

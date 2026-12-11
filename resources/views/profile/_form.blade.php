{{-- Tiga form profil (route dan nama field mengikuti Laravel Breeze) --}}

{{-- ===== 1. Data profil: PATCH /profile ===== --}}
<div class="hotel-panel mb-4">
    <h5>Informasi Profil</h5>

    @if (session('status') === 'profile-updated')
        <div class="alert alert-success alert-hotel">Profil berhasil diperbarui.</div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Nama</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="form-control @error('email') is-invalid @enderror">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <p class="small text-muted">Peran akun: <strong>{{ $user->role }}</strong></p>

        <button type="submit" class="btn_one btn-sm-hotel">Simpan Perubahan</button>
    </form>
</div>

{{-- ===== 2. Ganti password: PUT /password ===== --}}
<div class="hotel-panel mb-4">
    <h5>Ubah Password</h5>

    @if (session('status') === 'password-updated')
        <div class="alert alert-success alert-hotel">Password berhasil diperbarui.</div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="current_password" class="form-label">Password saat ini</label>
                <input type="password" id="current_password" name="current_password"
                    class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                @error('current_password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="new_password" class="form-label">Password baru</label>
                <input type="password" id="new_password" name="password"
                    class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                @error('password', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="new_password_confirmation" class="form-label">Ulangi password baru</label>
                <input type="password" id="new_password_confirmation" name="password_confirmation"
                    class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror">
                @error('password_confirmation', 'updatePassword')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn_one btn-sm-hotel">Ubah Password</button>
    </form>
</div>

{{-- ===== 3. Hapus akun: DELETE /profile (hanya untuk user, bukan admin) ===== --}}
@unless ($user->isAdmin())
    <div class="hotel-panel">
        <h5 class="text-danger">Hapus Akun</h5>
        <p class="small text-muted">Menghapus akun juga menghapus seluruh riwayat reservasi Anda. Tindakan ini tidak dapat dibatalkan.</p>

        <form action="{{ route('profile.destroy') }}" method="POST"
            onsubmit="return confirm('Hapus akun beserta seluruh riwayat reservasi?')">
            @csrf
            @method('DELETE')

            <div class="mb-3" style="max-width: 320px;">
                <label for="password_hapus" class="form-label">Password</label>
                <input type="password" id="password_hapus" name="password"
                    class="form-control @error('password', 'userDeletion') is-invalid @enderror">
                @error('password', 'userDeletion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-danger btn-sm">Hapus Akun</button>
        </form>
    </div>
@endunless

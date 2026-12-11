@extends('layout.admin')

@section('title', 'Ubah Tipe Kamar')
@section('subtitle', 'Perbarui data tipe kamar yang dipilih')

@section('content')
    <div class="text-start">
        <form action="{{ route('admin.tipe-kamar.update', $tipe) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.tipe-kamar._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.tipe-kamar.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

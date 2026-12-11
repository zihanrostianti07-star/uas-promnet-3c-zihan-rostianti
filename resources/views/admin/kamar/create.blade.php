@extends('layout.admin')

@section('title', 'Tambah Kamar')
@section('subtitle', 'Isi formulir berikut untuk menambah kamar baru')

@section('content')
    <div class="text-start">
        {{-- enctype multipart/form-data wajib agar file foto ikut terkirim --}}
        <form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.kamar._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <a href="{{ route('admin.kamar.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

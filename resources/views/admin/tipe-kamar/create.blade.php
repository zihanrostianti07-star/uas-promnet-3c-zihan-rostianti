@extends('layout.admin')

@section('title', 'Tambah Tipe Kamar')
@section('subtitle', 'Isi formulir berikut untuk menambah tipe kamar baru')

@section('content')
    <div class="text-start">
        <form action="{{ route('admin.tipe-kamar.store') }}" method="POST">
            @csrf

            @include('admin.tipe-kamar._form')

            <div class="d-flex gap-2">
                <button type="submit" class="btn-custom btn-custom-primary">
                    <i class="bi bi-check-lg"></i> Simpan
                </button>
                <a href="{{ route('admin.tipe-kamar.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection

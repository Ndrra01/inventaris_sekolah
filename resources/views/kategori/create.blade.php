@extends('layouts.app')

@section('content')

<h2 class="mb-4">Tambah Kategori</h2>

<div class="card shadow">

    <div class="card-header bg-primary text-white">
        Form Tambah Kategori
    </div>

    <div class="card-body">

        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>

                <input type="text" name="nama_kategori" class="form-control"
                placeholder="Masukkan nama kategori">
            </div>

            <button type="submit" class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('kategori.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection
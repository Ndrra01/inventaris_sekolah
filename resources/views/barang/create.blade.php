@extends('layouts.app')

@section('content')

<h2 class="mb-4">Tambah Barang</h2>

<div class="card shadow">
    <div class="card-header bg-primary text-white">
        Form Tambah Barang
    </div>

    <div class="card-body">

        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-select">
                    <option value="">Pilih</option>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control">
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control">
            </div>

            <div class="mb-3">
                <label>Kondisi</label>
                <input type="text" name="kondisi" class="form-control">
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection
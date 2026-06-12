@extends('layouts.app')

@section('content')

<h2 class="mb-4">Edit Barang</h2>

<div class="card shadow">
    <div class="card-header bg-warning text-dark">
        Form Edit Barang
    </div>

    <div class="card-body">

        <form action="{{ route('barang.update', $barang->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori_id" class="form-select">
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}"
                            {{ $barang->kategori_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                       value="{{ $barang->nama_barang }}">
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control"
                       value="{{ $barang->stok }}">
            </div>

            <div class="mb-3">
                <label>Kondisi</label>
                <input type="text" name="kondisi" class="form-control"
                       value="{{ $barang->kondisi }}">
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection
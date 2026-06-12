@extends('layouts.app')

@section('content')

<h2 class="mb-3">Tambah Peminjaman</h2>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
        Form Peminjaman
    </div>

    <div class="card-body">

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Barang</label>
                <select name="barang_id" class="form-select" required>
                    @foreach($barang as $b)
                        <option value="{{ $b->id }}">
                            {{ $b->nama_barang }} (stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control" required>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

@endsection
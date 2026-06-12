@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Barang</h2>

    <a href="{{ route('barang.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Barang
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-primary">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($barang as $item)

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori->nama_kategori }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>{{ $item->kondisi }}</td>

                    <td>
                        <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil-square"></i>
                            Edit
                        </a>

                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">
                                <i class="bi bi-trash"></i>
                                Delete
                            </button>

                        </form>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center">
                        Data barang belum tersedia
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection
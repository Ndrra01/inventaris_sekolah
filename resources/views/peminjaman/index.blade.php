@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Peminjaman</h2>

    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i>
        Tambah Peminjaman
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjaman as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->barang->nama_barang }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->tanggal_pinjam }}</td>
                    <td>
                        <span class="badge bg-{{ $item->status == 'dipinjam' ? 'warning' : 'success' }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        @if($item->status == 'dipinjam')
                        <a href="/peminjaman/{{ $item->id }}/kembali" class="btn btn-success btn-sm">
                            Kembalikan
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Data kosong</td>
                </tr>
                @endforelse
            </tbody>

        </table>

    </div>
</div>

@endsection
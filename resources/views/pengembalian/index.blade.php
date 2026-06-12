@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Data Pengembalian</h2>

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
                    <th>User</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pengembalian as $item)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $item->user->name }}
                    </td>

                    <td>
                        {{ $item->barang->nama_barang }}
                    </td>

                    <td>
                        {{ $item->jumlah }}
                    </td>

                    <td>
                        {{ $item->tanggal_pinjam }}
                    </td>

                    <td>
                        <span class="badge bg-success">
                            Dikembalikan
                        </span>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada data pengembalian
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
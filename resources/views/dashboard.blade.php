@extends('layouts.app')

@section('content')

<div class="mb-4">

    <h1 class="fw-bold">
        Dashboard
    </h1>

    <p class="text-muted">
        Selamat datang kembali,
        <span class="fw-bold text-primary">
            {{ Auth::user()->name }}
        </span>
    </p>

</div>

<div class="row g-4">

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted">
                            Total User
                        </h6>

                        <h2 class="fw-bold">
                            {{ $jumlahUser ?? 0 }}
                        </h2>
                    </div>

                    <i class="bi bi-people-fill fs-1 text-primary"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted">
                            Total Kategori
                        </h6>

                        <h2 class="fw-bold">
                            {{ $jumlahKategori ?? 0 }}
                        </h2>
                    </div>

                    <i class="bi bi-tags-fill fs-1 text-success"></i>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h6 class="text-muted">
                            Total Barang
                        </h6>

                        <h2 class="fw-bold">
                            {{ $jumlahBarang ?? 0 }}
                        </h2>
                    </div>

                    <i class="bi bi-box-seam-fill fs-1 text-warning"></i>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="card border-0 shadow-sm mt-4">

    <div class="card-body">

        <h5 class="fw-bold mb-3">
            Informasi Sistem
        </h5>

        <p class="text-muted mb-0">
            Sistem Inventaris Sekolah digunakan untuk mengelola data kategori,
            barang, peminjaman, dan pengembalian inventaris sekolah secara
            terstruktur dan efisien.
        </p>

    </div>

</div>

@endsection
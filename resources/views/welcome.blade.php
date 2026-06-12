@extends('layouts.app')

@section('content')

<div class="row align-items-center" style="min-height:70vh">

    <div class="col-md-6">

        <h1 class="fw-bold display-4">Selamat Datang di Sistem Inventaris Sekolah</h1>

        <p class="lead text-muted">Kelola data inventaris sekolah dengan mudah, cepat dan terstruktur.</p>

    </div>

    <div class="col-md-6 text-center">

        <img src="{{ asset('image/logo.png') }}" class="img-fluid" style="max-height:350px">

    </div>
    
</div>

@endsection
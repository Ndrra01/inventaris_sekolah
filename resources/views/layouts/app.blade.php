<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar{
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .nav-link{
            font-weight: 500;
        }

        .nav-link:hover{
            color: #0d6efd !important;

        .navbar-nav .nav-link{
        margin-right: 10px;
        }

        .navbar-brand{
            font-size: 1.8rem;
            letter-spacing: 1px;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            INVENTARIS
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                @auth

                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard">Dashboard</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/kategori">Kategori</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/barang">Barang</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/peminjaman">Peminjaman</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/pengembalian">Pengembalian</a>
                    </li>

                    <li class="nav-item ms-3">
                        <span class="nav-link text-primary fw-bold">
                            {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="/logout">
                            @csrf
                            <button class="btn btn-danger btn-sm ms-2">
                                Logout
                            </button>
                        </form>
                    </li>

                @endauth

                @guest

                    <li class="nav-item">
                        <a href="/login" class="btn btn-primary">
                            Login
                        </a>
                    </li>

                @endguest

            </ul>

        </div>

    </div>
</nav>

<div class="container flex-grow-1 mt-4">
    @yield('content')
</div>

<footer class="bg-dark text-white text-center py-3 mt-5">
    © 2026 Sistem Inventaris Sekolah
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Inventaris Sekolah</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        body{
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .login-container{
            min-height: 100vh;
        }

        .logo-box{
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0,0,0,0.08);
        }

        .logo-box img{
            max-width: 220px;
        }

        .login-card{
            border: none;
            border-radius: 20px;
        }

        .form-control{
            border-radius: 10px;
            padding: 12px;
        }

        .btn-login{
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
        }

        .title{
            font-weight: 700;
        }

    </style>

</head>
<body>

<div class="container-fluid">

    <div class="row login-container">

        <!-- KIRI -->
        <div class="col-lg-6 d-flex justify-content-center align-items-center">

            <div class="logo-box text-center">

                <img src="{{ asset('image/logo.png') }}"
                     alt="Logo Sekolah">

                <h1 class="title mt-4">
                    Sistem Inventaris Sekolah
                </h1>

                <p class="text-muted mt-3">
                    Kelola data kategori, barang,
                    peminjaman, dan pengembalian
                    inventaris sekolah dengan mudah
                    dan terstruktur.
                </p>

            </div>

        </div>

        <!-- KANAN -->
        <div class="col-lg-6 d-flex justify-content-center align-items-center">

            <div class="card shadow-lg login-card" style="width: 450px;">

                <div class="card-body p-5">

                    <div class="text-center mb-4">

                        <h2 class="fw-bold">
                            Login
                        </h2>

                        <p class="text-muted">
                            Masuk ke akun administrator
                        </p>

                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert">
                            </button>
                        </div>
                    @endif

                    <form method="POST" action="/login">
                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   placeholder="Masukkan email"
                                   required>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan password"
                                   required>

                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-login w-100">

                            <i class="bi bi-box-arrow-in-right"></i>
                            Login

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
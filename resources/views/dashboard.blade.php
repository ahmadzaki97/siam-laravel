<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard SIAM</title>

    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            min-height: 100vh;
            background-color: white;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            padding: 8px 12px;
            color: #0d6efd;
            text-decoration: none;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background-color: #e9ecef;
        }

        .content {
            padding: 20px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">

            <span class="navbar-brand mb-0">
                SIAM - Administrasi Mahasiswa
            </span>

            <!-- Tombol Logout -->
            <div class="d-flex align-items-center gap-3">

                @auth
                    <span class="text-white">
                        Halo, {{ Auth::user()->name }}
                    </span>
                @endauth

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </nav>

    <!-- KONTEN UTAMA -->
    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-2 sidebar">

                <h6>Menu Utama</h6>

                <a href="{{ route('dashboard') }}">
                    Dashboard
                </a>

                <a href="{{ route('mahasiswa.index') }}">
                    Data Mahasiswa
                </a>

                <a href="/mahasiswa/tambah">
                    Tambah Mahasiswa
                </a>

            </div>

            <!-- CONTENT -->
            <div class="col-md-10 content">

                <h3 class="text-primary">Dashboard SIAM</h3>

                <p>
                    Selamat datang di Sistem Informasi Administrasi Mahasiswa.
                </p>

                <div class="row">

                    <!-- CARD DATA MAHASISWA -->
                    <div class="col-md-4 mb-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <h5>Data Mahasiswa</h5>

                                <h3>{{ $jumlahMahasiswa }}</h3>
                            </div>
                        </div>
                    </div>

                    <!-- CARD PROGRAM STUDI -->
                    <div class="col-md-4 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5>Program Studi</h5>

                                <h3>{{ $jumlahProgramStudi }}</h3>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

</body>
</html>

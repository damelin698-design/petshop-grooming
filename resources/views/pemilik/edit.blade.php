<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-dark .navbar-nav .nav-link {
            color: orange;
        }

        .footer-text {
            color: gray;
        }

        .btn-orange {
            background-color: orange;
            border-color: orange;
            color: white;
        }

        .btn-orange:hover {
            background-color: #e69500;
            border-color: #e69500;
        }

        .fixed-top-right {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 1000;
            color: white;
            /* Added to change the text color to white */
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Pet Grooming</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="/hewan">Daftar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/hewan/create">Add Pets</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <h1 class="mb-4">Edit Data</h1>
        <form action="/pemilik/{{ $pemilik->id }}" method="POST">
            @method('put')
            @csrf

            <div class="form-group">
                <label for="nama">Nama Pemilik</label>
                <input type="text" class="form-control" id="nama" name="nama"
                    placeholder="Nama Pemilik" value="{{ $pemilik->nama }}">
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Alamat"
                    value="{{ $pemilik->alamat }}">
            </div>
            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" placeholder="Nomor HP"
                    value="{{ $pemilik->no_hp }}">
            </div>
            <div class="form-group">
                <label for="j_hewan">Jumlah Hewan</label>
                <input type="text" class="form-control" id="j_hewan" name="j_hewan" placeholder="Jumlah Hewan" value="{{ $pemilik->j_hewan }}">
            </div>
            <button type="submit" class="btn btn-orange">Update</button>
            <div>
                <a href="{{ URL::to('pemilik') }}" class="btn btn-primary">Kembali</a>
            </div>
        </form>
    </div>

    <!-- Top Right Text -->
    <div class="fixed-top-right">
        <h5>ฅ^•ﻌ•^ฅ</h5>
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="container p-4">
            <p class="text-center footer-text">© 2024 Pet Grooming. MELINDA NOVITA SARI.</p>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>

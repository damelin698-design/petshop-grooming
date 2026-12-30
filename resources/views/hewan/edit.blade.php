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
        <form action="/hewan/{{ $hewan->id }}" method="POST">
            @method('put')
            @csrf
            <div class="form-group">
                <label for="jenis_hewan">Jenis Hewan</label>
                <select class="form-control" id="jenis_hewan" name="jenis_hewan">
                    <option value="{{ $hewan->jenis_hewan }}" selected>{{ $hewan->jenis_hewan }}</option>
                    <option value="Kucing Himalaya">Kucing Himalaya</option>
                    <option value="Anjing Husky">Anjing Husky</option>
                    <option value="Anjing Pudel">Anjing Pudel</option>
                    <option value="Kucing Anggora">Kucing Anggora</option>
                </select>
            </div>
            <div class="form-group">
                <label for="nama_hewan">Nama Hewan</label>
                <input type="text" class="form-control" id="nama_hewan" name="nama_hewan" placeholder="Nama Hewan"
                    value="{{ $hewan->nama_hewan }}">
            </div>
            <div class="form-group">
                <label for="pemilik">Nama Pemilik</label>
                <select class="form-control" id="pemilik" name="pemilik">
                    @foreach ($pemilik as $p)
                        <option value="{{ $p->nama }}" {{ $hewan->pemilik_id == $p->nama ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="tanggal_grooming">Tanggal Grooming</label>
                <input type="date" class="form-control" id="tanggal_grooming" name="tanggal_grooming"
                    value="{{ $hewan->tanggal_grooming }}">
            </div>
            <button type="submit" class="btn btn-orange">Update</button>
            <div>
                <a href="{{ URL::to('hewan') }}" class="btn btn-primary">Kembali</a>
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

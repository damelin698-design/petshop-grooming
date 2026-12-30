<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Grooming Data</title>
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
            color: white; /* Added to change the text color to white */
        }
    </style>
</head>
<body>
<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand" href="#">Pet Grooming</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="javascript:void(0)">ฅ^•ﻌ•^ฅ</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/pemilik">Pemilik</a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="/hewan">Daftar</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/info">Jenis</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="/kembali">Pengambilan</a>
            </li>
        </ul>
    </div>
</nav>

<!-- Top Right Text -->
<div class="fixed-left">
    <h5></h5>
</div>

<!-- Main Content -->
<div class="container mt-5">
    <h2 class="mb-4">Daftar Grooming</h2>
    <a href="/hewan/create" class="btn btn-orange mb-3">ADD PETS</a>
    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr>
                <th>No.</th>
                {{-- <th>ID</th> --}}
                <th>JENIS HEWAN</th>
                <th>NAMA HEWAN</th>
                <th>NAMA PEMILIK</th>
                <th>TANGGAL GROOMING</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            @php $i = 1; @endphp
            @foreach($hewan as $h)
            <tr>
                <td>{{$i++}}.</td>
                {{-- <td>{{$h->id}}</td> --}}
                <td>{{$h->jenis_hewan}}</td>
                <td>{{$h->nama_hewan}}</td>
                <td>{{$h->pemilik_id}}</td>
                <td>{{$h->tanggal_grooming}}</td>
                <td>
                    <a href="/hewan/{{$h->id}}/show" class="btn btn-info btn-sm">Lihat</a>
                    <a href="/hewan/{{$h->id}}/edit" class="btn btn-warning btn-sm">Edit</a>
                    <form action="/hewan/{{$h->id}}" method="POST" style="display:inline;">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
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

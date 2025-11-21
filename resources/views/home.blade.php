<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Online</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">Yoapipp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="btn btn-outline-light" href="{{ route('login') }}">Login</a>
                        <a class="btn btn-outline-light" href="{{ route('register') }}">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Body -->
    <div class="container my-4">
        {{-- Search --}}
        <form action="" method="GET" class="mb-4">
            <div class="input-group input-group-lg">
                <input type="text" name="keyword" class="form-control" placeholder="Cari produk..."
                    aria-label="Search">
                <button class="btn btn-dark border" type="submit">
                    Search
                </button>
            </div>
        </form>

        {{-- Banner --}}
        <div class="mb-4">
            <img src="https://placehold.co/1200x300?text=Banner+Toko+Online" class="img-fluid w-100 rounded"
                alt="Banner">
        </div>

        <h2 class="mb-4">Daftar Produk</h2>

        {{-- Product Grid --}}
        <div class="row g-4">
            @foreach ($products as $item)
                <div class="col-md-2">
                    <div class="card bg-secondary text-light border-0 shadow-sm">
                        <div class="bg-dark text-center rounded">
                            <img src="{{ asset('storage/' . $item->image) }}"
                                class="card-img-top object-fit-cover h-100" alt="{{ $item->name }}">
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">{{ $item->name }}</h6>
                            <div class="d-flex justify-content-between">
                                <p class="card-text">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                <p>Stock: {{ $item->stock }}</p>
                            </div>
                            <btn class="btn btn-outline-light btn-sm w-100 actionBtn" data-bs-toggle="modal"
                                data-bs-target="#modal{{ $item->id }}" data-id="{{ $item->id }}"
                                data-name="{{ $item->name }}">
                                Detail</btn>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

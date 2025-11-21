<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Products
        </h2>
    </x-slot>
    <div>
        @if (session('success'))
            <div>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <p style="margin: 0px">{{ session('success') }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        {{-- header --}}
        <div>
            <h2 class="mb-4">Action Button</h2>
            <a class="btn btn-dark mb-4" href="{{ route('products.create') }}">Tambah Produk Baru</a>
            <h2 class="mb-4">Daftar Produk</h2>
        </div>

        {{-- table --}}
        <div class="row g-4">
            @foreach ($products as $item)
                {{-- card --}}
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
                                Manipulasi Data</btn>
                        </div>
                    </div>
                </div>

                {{-- modal --}}
                <div class="modal fade" id="modal{{ $item->id }}" tabindex="-1" aria-labelledby="actionModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="actionModalLabel">Manipulasi Data Produk</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body mx-auto my-2 d-flex gap-2">
                                <a class="btn btn-warning" href="{{ route('products.edit', $item->id) }}">Edit data
                                    produk</a>

                                <form method="POST" action="{{ route('products.destroy', $item->id) }}">
                                    @csrf
                                    @method('delete')
                                    <button class="btn btn-danger" type="submit">Hapus data produk</button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>

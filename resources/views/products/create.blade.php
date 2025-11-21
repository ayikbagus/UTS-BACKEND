<x-app-layout>
    <div>
        <h2 >Tambah Produk Baru</h2>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- name --}}
            <div class="mb-3">
                <label for="name">Nama Produk</label>
                @error('name')
                    <div class="text-danger mb-2"> {{ $message }}</div>
                @enderror
                <input type="text" class="w-full rounded" name="name" placeholder="ex: Tas Kulit" class="form-control" required>
            </div>

            {{-- image --}}
            <div class="mb-3">
                <label for="image">Gambar Produk</label>
                @error('image')
                    <div class="text-danger mb-2"> {{ $message }}</div>
                @enderror
                <input type="file" class="w-full rounded border border-black bg-white p-2" name="image" class="form-control" required>
            </div>

            {{-- price --}}
            <div class="mb-3">
                <label for="price">Harga</label>
                @error('price')
                    <div class="text-danger mb-2"> {{ $message }}</div>
                @enderror
                <input type="number" class="w-full rounded" name="price" placeholder="ex: 120000" class="form-control" required>
            </div>

            {{-- stock --}}
            <div class="mb-3">
                <label for="stock">Stok</label>
                @error('stock')
                    <div class="text-danger mb-2"> {{ $message }}</div>
                @enderror
                <input type="number" class="w-full rounded" name="stock" placeholder="ex: 5" class="form-control" required>
            </div>

            <div>
                <a class="btn btn-outline-dark" href="{{ route('products.index') }}">Kembali</a>
                <button class="btn btn-dark" type="submit">Simpan Produk</button>
            </div>
        </form>
    </div>
</x-app-layout>
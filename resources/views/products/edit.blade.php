<x-app-layout>
    <div>
        <h2>Edit Produk "{{ old('name', $products->name) }}" </h2>

        <form action="{{ route('products.update', $products->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- name --}}
            <div class="mb-3">
                <label for="name">Nama Produk</label>
                @error('name')
                    <div class="text-danger mb-2"> {{ $message }}</div>
                @enderror
                <input type="text" name="name" value="{{ old('name', $products->name) }}" class="form-control">
            </div>

            {{-- image --}}
            <div class="mb-3">
                <label for="image">Gambar Produk</label>
                <input type="file" name="image" class="form-control">
                @if ($products->image)
                    <img src="{{ asset('storage/' . $products->image) }}" class="mt-2 h-28 rounded border">
                @endif
            </div>

            {{-- price --}}
            <div class="mb-3">
                <label for="price">Harga</label>
                @error('price')
                    <div class="text-danger mb-2"> {{ $message }}</div>
                @enderror
                <input type="number" name="price" value="{{ old('price', $products->price) }}" class="form-control">
            </div>

            {{-- stock --}}
            <div class="mb-3">
                <label for="stock">Stok</label>
                @error('stock')
                    <div class="text-danger mb-2"> {{ $message }}</div>
                @enderror
                <input type="number" name="stock" value="{{ old('stock', $products->stock) }}" class="form-control">
            </div>

            <a class="btn btn-outline-dark" href="{{ route('products.index') }}">Kembali</a>
            <button class="btn btn-dark" type="submit">Simpan Produk</button>
        </form>
    </div>
</x-app-layout>

@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <h2 class="text-3xl mb-4 border-b border-gray-600 pb-2">Daftar Produk</h2>

    <a href="{{ route('products.create') }}" 
       class="bg-white text-black px-4 py-2 hover:bg-gray-300">
       + Tambah Produk
    </a>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
            <div class="border border-gray-600 p-4 hover:shadow-lg">
                <h3 class="text-xl font-bold">{{ $product->name }}</h3>
                <p class="text-sm text-gray-400">{{ $product->description }}</p>
                <p class="mt-2">Rp {{ number_format($product->price,0,',','.') }}</p>
                <p>Stok: {{ $product->stock }}</p>

                <div class="mt-4 flex gap-2">
                    <!-- Tombol Edit -->
                    <a href="{{ route('products.edit', $product->id) }}" 
                       class="bg-gray-700 px-3 py-1 hover:bg-gray-500">
                        Edit
                    </a>

                    <!-- Tombol Delete -->
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-600 px-3 py-1 hover:bg-red-400">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection

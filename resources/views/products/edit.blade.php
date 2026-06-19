<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white font-serif">
    <div class="container mx-auto p-6">
        <h1 class="text-3xl mb-4 border-b border-gray-600 pb-2">Edit Produk</h1>

        <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <input type="text" name="name" value="{{ $product->name }}" 
                   class="w-full p-2 bg-gray-800 border border-gray-600">
            <textarea name="description" 
                      class="w-full p-2 bg-gray-800 border border-gray-600">{{ $product->description }}</textarea>
            <input type="number" name="price" value="{{ $product->price }}" 
                   class="w-full p-2 bg-gray-800 border border-gray-600">
            <input type="number" name="stock" value="{{ $product->stock }}" 
                   class="w-full p-2 bg-gray-800 border border-gray-600">

            <button type="submit" 
                    class="bg-white text-black px-4 py-2 hover:bg-gray-300">
                Update
            </button>
        </form>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white font-serif">
    <div class="container mx-auto p-6">
        <h1 class="text-3xl mb-4 border-b border-gray-600 pb-2">Tambah Produk</h1>

        <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
            @csrf
            <input type="text" name="name" placeholder="Nama Produk" 
                   class="w-full p-2 bg-gray-800 border border-gray-600">
            <textarea name="description" placeholder="Deskripsi" 
                      class="w-full p-2 bg-gray-800 border border-gray-600"></textarea>
            <input type="number" name="price" placeholder="Harga" 
                   class="w-full p-2 bg-gray-800 border border-gray-600">
            <input type="number" name="stock" placeholder="Stok" 
                   class="w-full p-2 bg-gray-800 border border-gray-600">

            <button type="submit" 
                    class="bg-white text-black px-4 py-2 hover:bg-gray-300">
                Simpan
            </button>
        </form>
    </div>
</body>
</html>

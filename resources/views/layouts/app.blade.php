<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Youth of Pleasure</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white font-serif">

    <!-- Header -->
    <header class="bg-gray-900 p-4 border-b border-gray-700">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Youth of Pleasure</h1>
            <nav class="space-x-4">
                <a href="{{ route('dashboard') }}" class="hover:text-gray-400">Dashboard</a>
                <a href="{{ route('products.index') }}" class="hover:text-gray-400">Produk</a>
                <a href="{{ route('products.create') }}" class="hover:text-gray-400">Tambah Produk</a>
            </nav>
        </div>
    </header>

    <!-- Konten -->
    <main class="container mx-auto p-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 p-4 border-t border-gray-700 text-center text-gray-400">
        <p>&copy; {{ date('Y') }} Youth of Pleasure. All rights reserved.</p>
    </footer>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan S1TI UKSW</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 antialiased min-h-screen flex flex-col">

    <header class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="font-bold text-xl">S1TI UKSW Library</div>
            <nav class="hidden md:flex space-x-6">
                <a href="#" class="hover:text-blue-200">Beranda</a>
                <a href="#" class="hover:text-blue-200">Tentang</a>
                <a href="{{ route('books.index') }}" class="hover:text-blue-200">Koleksi Buku</a>
                <a href="#" class="hover:text-blue-200">Hubungi Kami</a>
            </nav>
        </div>
    </header>

    <main class="flex-grow flex flex-col items-center justify-center py-20">
        <div class="text-center">
            <h2 class="text-3xl font-bold mb-6 text-gray-800">Selamat Datang</h2>
            <a href="{{ route('books.index') }}" class="bg-blue-600 text-white px-8 py-3 rounded-md hover:bg-blue-700 transition shadow-md">
                Lihat Seluruh Katalog
            </a>
        </div>
    </main>

    <footer class="bg-[#1b1b18] text-gray-300 pt-12 pb-6">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-white font-bold text-lg mb-4">Perpustakaan S1TI UKSW</h3>
                <p class="text-sm leading-relaxed">Pusat layanan informasi dan literasi bagi mahasiswa dan dosen Program Studi S1 Teknik Informatika FTI UKSW.</p>
                <p class="mt-4 text-xs">Jl. Diponegoro 52-60, Salatiga</p>
            </div>
            <div>
                <h3 class="text-white font-bold text-lg mb-4">Tautan Cepat</h3>
                <ul class="text-sm space-y-2">
                    <li><a href="#" class="hover:text-white">Katalog Buku</a></li>
                    <li><a href="#" class="hover:text-white">E-Learning UKSW</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold text-lg mb-4">Jam Layanan</h3>
                <p class="text-sm">Senin - Jumat: 08:00 - 16:00 WIB</p>
                <p class="text-sm text-red-500 font-bold mt-2">Minggu & Hari Libur: Tutup</p>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-10 pt-6 text-center text-xs">
            &copy; 2026 S1TI UKSW Library
        </div>
    </footer>

</body>
</html>
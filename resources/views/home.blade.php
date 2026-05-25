```php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurelia pengaduan</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Pengaduan Wargi Industri</h1>

            <div class="space-x-4">
                <a href="/home" class="hover:text-gray-200">Home</a>
                <a href="/tentang" class="hover:text-gray-200">Tentang</a>
                <a href="/kontak" class="hover:text-gray-200">Kontak</a>
                <div class="flex gap-3">

    <a href="/register"
    class="bg-white text-blue-600 px-6 py-2 rounded-xl font-semibold">
        Register
    </a>

    <a href="/login"
    class="bg-white text-blue-600 px-6 py-2 rounded-xl font-semibold">
        Login
    </a>

</div>
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="bg-blue-500 text-white py-20">
        <div class="container mx-auto text-center">
            <h2 class="text-4xl font-bold mb-4">
                Selamat Datang di Website
            </h2>
            <h2 class="text-5xl font-bold mb-4">
                Pengaduan Wargi Shin-Han
            </h2>

            <p class="text-lg mb-6">
                Laporkan keluhan dan aspirasi masyarakat dengan mudah dan cepat.
            </p>

            <a href="/pengaduan"
               class="bg-white text-blue-600 px-6 py-3 rounded-lg text-lg font-bold hover:bg-gray-200">
                Buat Pengaduan
            </a>
        </div>
    </section>

    <!-- Card -->
    <section class="container mx-auto py-16">
        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold mb-3 text-blue-600">
                    Cepat
                </h3>

                <p>
                    Pengaduan diproses dengan cepat dan transparan.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold mb-3 text-blue-600">
                    Aman
                </h3>

                <p>
                    Data masyarakat dijaga dengan aman dan terpercaya.
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg">
                <h3 class="text-2xl font-bold mb-3 text-blue-600">
                    Mudah
                </h3>

                <p>
                    Bisa diakses kapan saja dan dimana saja.
                </p>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center p-4">
        © 2026 Pengaduan Masyarakat 
        <h1>By : Aurelia Azzura Bilqis</h1>
    </footer>

</body>
</html>
```

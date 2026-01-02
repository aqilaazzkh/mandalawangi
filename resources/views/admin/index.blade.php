<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard - Mandalawangi</title>
    <meta name="description" content="Dashboard admin Mandalawangi Tour & Rent Car">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Heroicons (untuk ikon) -->
    <script src="https://cdn.jsdelivr.net/npm/heroicons@2.1.1/heroicons.min.js" defer></script>

    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Font Inter (opsional, untuk tampilan lebih modern) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .icon {
            width: 24px;
            height: 24px;
            display: inline-block;
            fill: currentColor;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm py-3 px-6 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-blue-700 rounded-lg flex items-center justify-center">
                <svg class="icon text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M12 2L2 7v10c0 5.55 3.84 9.63 9 11 5.16-1.37 9-5.45 9-11V7l-10-5z" />
                </svg>
            </div>
            <span class="text-xl font-bold text-gray-800">Mandalawangi Admin</span>
        </div>

        <ul class="flex items-center space-x-6 text-gray-600 text-sm font-medium">
            <li><a href="{{ route('admin.home') }}" class="text-blue-700 hover:text-blue-900 transition">Home</a></li>
            <li><a href="{{ route('admin.vehicles.index') }}" class="hover:text-blue-900 transition">Mobil</a></li>
            <li><a href="{{ route('admin.pemesanan.index') }}" class="hover:text-blue-900 transition">Pemesanan</a></li>
            <li><a href="{{ route('admin.pengguna.index') }}" class="hover:text-blue-900 transition">Pengguna</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 transition font-medium">Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="py-12 px-6 max-w-6xl mx-auto">
        <div class="text-center mb-12" data-aos="fade-up">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Selamat Datang di Dashboard Admin</h1>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Kelola data kendaraan, pemesanan, pengguna, dan lainnya dari satu tempat yang terintegrasi dan aman.
            </p>
        </div>

        <!-- Quick Actions Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Card 1 -->
            <a href="{{ route('admin.vehicles.index') }}" class="block" data-aos="fade-up" data-aos-delay="100">
                <div
                    class="bg-white rounded-xl shadow-sm hover:shadow-md transition p-6 border border-gray-100 text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="icon text-blue-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11C5.84 5 5.29 5.42 5.08 6.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-1">Kendaraan</h3>
                    <p class="text-gray-500 text-sm">Kelola mobil</p>
                </div>
            </a>

            <!-- Card 2 -->


            <!-- Card 3 -->
            <a href="{{ route('admin.pemesanan.index') }}" class="block" data-aos="fade-up" data-aos-delay="300">
                <div
                    class="bg-white rounded-xl shadow-sm hover:shadow-md transition p-6 border border-gray-100 text-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="icon text-purple-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-1">Pemesanan</h3>
                    <p class="text-gray-500 text-sm">Lihat & ubah status</p>
                </div>
            </a>

            <!-- Card 4 -->
            <a href="{{ route('admin.pengguna.index') }}" class="block" data-aos="fade-up" data-aos-delay="400">
                <div
                    class="bg-white rounded-xl shadow-sm hover:shadow-md transition p-6 border border-gray-100 text-center">
                    <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <svg class="icon text-amber-700" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path
                                d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-1">Pengguna</h3>
                    <p class="text-gray-500 text-sm">Kelola akun pengguna</p>
                </div>
            </a>
        </div>
    </main>

    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 600,
            once: true,
        });
    </script>
</body>

</html>
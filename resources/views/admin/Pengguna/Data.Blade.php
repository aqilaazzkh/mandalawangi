<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Pengguna - Mandalawangi Admin</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-sm py-3 px-6 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-9 h-9 bg-blue-700 rounded-md flex items-center justify-center">
                <i class="bi bi-people-fill text-white text-xl"></i>
            </div>
            <span class="text-lg font-bold text-gray-800">Mandalawangi Admin</span>
        </div>

        <ul class="flex items-center space-x-5 text-gray-600 text-sm font-medium">
            <li><a href="{{ route('admin.home') }}" class="hover:text-blue-700 transition">Home</a></li>
            <li><a href="{{ route('admin.vehicles.index') }}" class="hover:text-blue-700 transition">Mobil</a></li>
            <li><a href="{{ route('admin.pemesanan.index') }}" class="hover:text-blue-700 transition">Pemesanan</a></li>
            <li><a href="{{ route('admin.pengguna.index') }}" class="text-blue-700 font-semibold">Pengguna</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 transition font-medium">Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-8">
        <!-- Header -->
        <div class="mb-8" data-aos="fade-up">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Pengguna</h1>
        </div>

        <!-- Alert -->
        @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg" data-aos="fade-up">
            {{ session('success') }}
        </div>
        @endif

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden" data-aos="fade-up">
            @if ($users->isEmpty())
            <div class="text-center py-12 text-gray-500">
                <i class="bi bi-people text-4xl mb-3 text-gray-400"></i>
                <p>Belum ada data pengguna.</p>
            </div>
            @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Role</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($users as $index => $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-800">{{ $user->name }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-800">{{ $user->email }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($user->role === 'admin')
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="bi bi-shield-fill mr-1"></i> Admin
                                </span>
                                @else
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <i class="bi bi-person-fill mr-1"></i> User
                                </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    <script>
        AOS.init({ duration: 500, once: true });
    </script>
</body>

</html>
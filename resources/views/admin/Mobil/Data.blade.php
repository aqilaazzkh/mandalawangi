<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Data Kendaraan - Mandalawangi Admin</title>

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
                <i class="bi bi-car-front-fill text-white text-xl"></i>
            </div>
            <span class="text-lg font-bold text-gray-800">Mandalawangi Admin</span>
        </div>

        <ul class="flex items-center space-x-5 text-gray-600 text-sm font-medium">
            <li><a href="{{ route('admin.home') }}" class="hover:text-blue-700 transition">Home</a></li>
            <li><a href="{{ route('admin.vehicles.index') }}" class="text-blue-700 font-semibold">Mobil</a></li>
            <li><a href="{{ route('admin.pemesanan.index') }}" class="hover:text-blue-700 transition">Pemesanan</a></li>
            <li><a href="{{ route('admin.pengguna.index') }}" class="hover:text-blue-700 transition">Pengguna</a></li>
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
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8" data-aos="fade-up">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Kendaraan Mobil</h1>
            <a href="{{ route('admin.vehicles.create') }}"
                class="mt-3 md:mt-0 inline-flex items-center px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition shadow-sm">
                <i class="bi bi-plus-circle mr-2"></i> Tambah Kendaraan
            </a>
        </div>

        <!-- Alert -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg" data-aos="fade-up">
                {{ session('success') }}
            </div>
        @endif

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden" data-aos="fade-up">
            @if ($vehicles->isEmpty())
                <div class="text-center py-12 text-gray-500">
                    <i class="bi bi-inbox text-4xl mb-3 text-gray-400"></i>
                    <p>Belum ada data kendaraan.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama Kendaraan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Harga/Hari</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Gambar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($vehicles as $index => $vehicle)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                                        {{ $vehicle->nama_kendaraan }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                                        Rp {{ number_format($vehicle->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($vehicle->gambar)
                                            <img src="{{ asset('storage/' . $vehicle->gambar) }}"
                                                alt="{{ $vehicle->nama_kendaraan }}"
                                                class="w-12 h-12 object-cover rounded-md border">
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <a href="{{ route('admin.vehicles.edit', $vehicle->id) }}"
                                            class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-800 rounded-md hover:bg-yellow-200 transition">
                                            <i class="bi bi-pencil mr-1"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.vehicles.destroy', $vehicle->id) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded-md hover:bg-red-200 transition"
                                                onclick="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                                <i class="bi bi-trash mr-1"></i> Hapus
                                            </button>
                                        </form>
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
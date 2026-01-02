<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan Saya - Mandalawangi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .section-header {
            background-color: #2D4059;
            color: white;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-custom {
            background-color: #2D4059;
            border: none;
        }

        .btn-custom:hover {
            background-color: #1f2d42;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="section-header">
        <h5 class="mb-0 fs-4 fw-bold">Riwayat Pemesanan Saya</h5>
    </div>

    <div class="container mt-5 mb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($rentals->isEmpty())
            <div class="text-center py-5">
                <p class="fs-5 text-muted">Belum ada pemesanan.</p>
                <a href="{{ route('home1') }}" class="btn btn-primary mt-3">Lihat Kendaraan</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped shadow-sm bg-white">
                    <thead class="table-light">
                        <tr>
                            <th>Kendaraan</th>
                            <th>Tanggal</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rentals as $rental)
                            <tr>
                                <td>{{ $rental->nama_kendaraan }}</td>
                                <td>{{ \Carbon\Carbon::parse($rental->tanggal_rental)->format('d M Y') }}
                                    <br> s/d <br>
                                    {{ \Carbon\Carbon::parse($rental->tanggal_kembali)->format('d M Y') }}
                                </td>
                                <td>Rp {{ number_format($rental->harga, 0, ',', '.') }}</td>
                                <td>
                                    @if($rental->status === 'cancelled')
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @elseif($rental->status === 'pending')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($rental->status === 'paid')
                                        <span class="badge bg-success">Dibayar</span>
                                    @elseif($rental->status === 'confirmed')
                                        <span class="badge bg-info text-dark">Dikonfirmasi</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($rental->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($rental->status === 'pending' && \Carbon\Carbon::parse($rental->tanggal_rental)->isFuture())
                                        <form action="{{ route('rentals.cancel', $rental->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                                Batalkan
                                            </button>
                                        </form>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="mt-4 text-center">
            <a href="{{ route('home1') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
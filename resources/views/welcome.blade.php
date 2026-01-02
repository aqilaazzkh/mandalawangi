<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Mandalawangi Tour & Rent Car</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf9 100%);
            min-height: 100vh;
            padding-top: 2rem;
        }

        .hero {
            text-align: center;
            margin-bottom: 3rem;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #2D4059;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            color: #555;
            max-width: 700px;
            margin: 0 auto;
        }

        .action-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            padding: 2rem 1.5rem;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
        }

        .action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .action-card i {
            font-size: 3rem;
            margin-bottom: 1.2rem;
            color: #2D4059;
        }

        .action-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #2D4059;
        }

        .action-card p {
            color: #2D4059;
        }

        .btn-custom {
            background-color: white;
            border: none;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
        }

        .btn-custom:hover {
            background-color: #1f2d42;
        }

        .modal-lg {
            max-width: 600px;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->

        <div class="hero">
            <img src="{{ asset('images/logodepan.png') }}" style="width: 10%;" alt="">
            <h1>Mandalawangi Tour & Rent Car</h1>
            <p>Menyediakan layanan wisata, outbound, dan sewa kendaraan terpercaya untuk kebutuhan liburan, edukasi, dan
                perjalanan Anda di Purwokerto dan Majalengka.</p>
        </div>

        <!-- Action Cards -->
        <div class="row g-4">
            <!-- Wisata -->
            <div class="col-md-4">
                <div class="action-card" data-bs-toggle="modal" data-bs-target="#wisataModal">
                    <i class="fas fa-mountain"></i>
                    <h3>Wisata</h3>
                    <p>Jelajahi berbagai paket wisata dalam dan luar negeri</p>
                    <button class="btn btn-custom">Pilih Paket</button>
                </div>
            </div>

            <!-- Outbond -->
            <div class="col-md-4">
                <a href="https://wa.me/6285129377747?text=Saya%20tertarik%20untuk%20melihat%20informasi%20outbound"
                    class="text-decoration-none" target="_blank">
                    <div class="action-card">
                        <i class="fas fa-hiking"></i>
                        <h3>Outbond</h3>
                        <p>Kegiatan outbound seru untuk kelompok</p>
                        <button class="btn btn-custom">Info Lebih Lanjut</button>
                    </div>
                </a>
            </div>

            <!-- Sewa Kendaraan -->
            <div class="col-md-4">
                <a href="{{ route('home1') }}" class="text-decoration-none">
                    <div class="action-card">
                        <i class="fas fa-car"></i>
                        <h3>Sewa Kendaraan</h3>
                        <p>Sewa mobil atau motor untuk perjalanan Anda</p>
                        <button class="btn btn-custom">Lihat Kendaraan</button>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Modal Wisata -->
    <div class="modal fade" id="wisataModal" tabindex="-1" aria-labelledby="wisataModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="wisataModalLabel">Pilih Jenis Wisata</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <a href="https://wa.me/6285129377747?text=Saya%20tertarik%20dengan%20wisata%20Study%20Tour"
                                class="btn btn-lg btn-outline-primary w-100 py-3" target="_blank">
                                <i class="fas fa-graduation-cap me-2"></i> Study Tour
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="https://wa.me/6285129377747?text=Saya%20tertarik%20dengan%20wisata%20Privat%20Trip"
                                class="btn btn-lg btn-outline-success w-100 py-3" target="_blank">
                                <i class="fas fa-user-friends me-2"></i> Privat Trip
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="https://wa.me/6285129377747?text=Saya%20tertarik%20dengan%20wisata%20Open%20Trip"
                                class="btn btn-lg btn-outline-info w-100 py-3" target="_blank">
                                <i class="fas fa-users me-2"></i> Open Trip
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="https://wa.me/6285129377747?text=Saya%20tertarik%20dengan%20wisata%20Religi"
                                class="btn btn-lg btn-outline-warning w-100 py-3" target="_blank">
                                <i class="fas fa-mosque me-2"></i> Wisata Religi
                            </a>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
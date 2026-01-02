<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Mandalawangi - Rental Mobil & Motor Purwokerto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            padding-top: 80px;
        }

        .navbar-brand img {
            height: 50px;
            object-fit: contain;
        }

        .nav-link {
            color: white;
        }

        .hero-carousel .carousel-item {
            position: relative;
            height: 100vh;
        }

        .hero-carousel img {
            height: 100vh;
            width: 100%;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            /* top, right, bottom, left = 0 */
            background: rgba(22, 31, 44, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
            z-index: 2;
        }


        .hero-overlay h1 {
            font-size: 2.5rem;
            font-weight: 700;
        }

        .btn-link {
            background-color: #2D4059;
            /* Biru tua elegan */
            color: white;
            /* Teks putih untuk kontras baik */
            text-decoration: none;
            /* Hilangkan garis bawah default link */
            padding: 8px 16px;
            /* Beri ruang internal */
            border-radius: 8px;
            /* Sudut melengkung untuk tampilan modern */
            border: 2px solid transparent;
            /* Untuk transisi hover yang halus */
            transition: all 0.3s ease;
            /* Animasi halus saat hover */
        }

        .btn-link:hover {
            /* background-color: #1f2d42; */
            /* Lebih gelap saat hover */
            border-color: #4a6fa5;
            /* Opsional: tambah border saat hover */
            transform: translateY(-2px);
            /* Efek "angkat" halus */
            /* box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); */
            /* Bayangan lembut */
        }


        @media (min-width: 992px) {
            .hero-overlay h1 {
                font-size: 3.5rem;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header>
        <nav class="navbar navbar-expand-lg text-white fixed-top shadow-sm"
            style="background-color: rgba(45, 64, 89); color: white;">
            <div class="container">
                <!-- Logo di kiri -->
                <a class="navbar-brand" href="{{ route('home1') }}">
                    <img src="{{ asset('images/logoumum.png') }}" alt="Mandalawangi Logo">
                </a>

                <!-- Toggler untuk mobile -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menu di kanan -->
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link fs-5" href="#home">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link fs-5" href="#about">Tentang Kami</a></li>
                        <li class="nav-item"><a class="nav-link fs-5" href="#reviews">Ulasan</a></li>
                        <li class="nav-item"><a class="nav-link fs-5" href="#contact">Kontak</a></li>

                        @guest
                            <li class="nav-item"><a class="nav-link fs-5" href="{{ route('register.form') }}">Daftar</a>
                            </li>
                            <li class="nav-item"><a class="nav-link fs-5" href="{{ route('loginuser') }}">Masuk</a></li>
                        @endguest

                        @auth
                            <li class="nav-item"><a class="nav-link fs-5" href="{{ route('my.rentals') }}">Pesanan Saya</a>
                            </li>
                            <li class="nav-item">
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-link nav-link p-0 text-decoration-none">【^】</button>
                                </form>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Carousel -->
    <!-- Hero Carousel - FULL WIDTH -->
    <section id="home" class="position-relative">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('images/crv.jpg') }}" class=" d-block w-100" alt="Gambar 1"
                        style="height: 100vh; object-fit: cover;">
                    <div class="hero-overlay">
                        <div>
                            <h1 class="text-white">
                                Temukan solusi transportasi terbaik<br>
                                untuk kebutuhan Anda di Purwokerto<br>
                                dengan harga terjangkau dan pelayanan prima
                            </h1>
                        </div>
                    </div>

                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/crv.jpg') }}" class=" d-block w-100" alt="Gambar 1"
                        style="height: 100vh; object-fit: cover;">
                    <div class="hero-overlay">
                        <div>
                            <h1 class="text-white">
                                Temukan solusi transportasi terbaik<br>
                                untuk kebutuhan Anda di Purwokerto<br>
                                dengan harga terjangkau dan pelayanan prima
                            </h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('images/crv.jpg') }}" class="d-block w-100" alt="Gambar 3"
                    style="height: 100vh; object-fit: cover;">
                <div class="hero-overlay">
                    <div>
                        <h1 class="text-white">
                            Temukan solusi transportasi terbaik<br>
                            untuk kebutuhan Anda di Purwokerto<br>
                            dengan harga terjangkau dan pelayanan prima
                        </h1>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- About -->
    <section class="py-5" id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h3 class="fw-bold mb-4" style="font-size: 2rem;">
                        Selamat datang di <span class="text-primary">Mandalawangi</span><br>
                        <span class="text-dark">Rental Mobil Terpercaya di Purwokerto</span>
                    </h3>
                    <p style="font-size: 1.1rem;">
                        <strong>Mandalawangi</strong> adalah penyedia layanan <em>sewa mobil dan motor</em> di
                        Purwokerto yang dirancang untuk memberikan kemudahan dan fleksibilitas dalam memenuhi kebutuhan
                        transportasi Anda.
                    </p>
                    <p style="font-size: 1.1rem;">
                        Kami menawarkan berbagai pilihan kendaraan: <strong>Avanza, Innova, Xpander, Rush, Brio, Calya,
                            Xenia, Hiace, Elf.</strong> Harga kompetitif, armada
                        bersih, dan layanan 24 jam.
                    </p>
                </div>
                <div class="col-md-5 text-center">
                    <img src="{{ asset('images/image.png') }}" alt="Kunci Mobil" class="img-fluid rounded shadow">
                </div>
            </div>

            <!-- Logo Merek -->
            <div class="text-center mt-5">
                <h5 class="fw-bold mb-3">Pilihan Merk Kendaraan</h5>
                <div class="d-flex justify-content-center flex-wrap gap-4">
                    @foreach(['a.png', 'b.png', 'c.png', 'd.png', 'e.png'] as $logo)
                        <img src="{{ asset('images/section/' . $logo) }}" alt="Merek"
                            style="height: 100px; object-fit: contain;">
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Daftar Harga Mobil -->
    <section class="py-5 bg-white mt-5" id="vehicles">
        <div class="container">
            <h3 class="text-center fw-bold mb-4">Daftar Harga Sewa Mobil</h3>

            <!-- Filter -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <input type="number" id="harga_min" class="form-control" placeholder="Harga min (Rp)">
                </div>
                <div class="col-md-4">
                    <input type="number" id="harga_max" class="form-control" placeholder="Harga max (Rp)">
                </div>
                <div class="col-md-4">
                    <select id="kategori_filter" class="form-control">
                        <option value="">Semua Kategori</option>
                        <option value="Family Car">Family Car</option>
                        <option value="Hiace Commuter">Hiace Commuter</option>
                        <option value="Hiace Premio">Hiace Premio</option>
                        <option value="Elf">Elf</option>
                        <option value="Bus Medium">Bus Medium</option>
                        <option value="Bus Medium Long">Bus Medium Long</option>
                        <option value="Big Bus">Big Bus</option>
                    </select>
                </div>
                <div class="col-12 mt-2">
                    <button class="btn btn-primary" onclick="filterMobil()">Terapkan Filter</button>
                    <button class="btn btn-secondary" onclick="resetFilter()">Reset</button>
                </div>
            </div>

            <!-- Daftar Kendaraan -->
            <div class="row g-4">
                @foreach($vehicles->reverse() as $vehicle)
                    <div class="col-md-4 mobil-item" data-harga="{{ $vehicle->harga }}"
                        data-kategori="{{ $vehicle->kategori ?? 'Lainnya' }}">
                        <div class="card shadow-sm rounded-4 h-100">
                            <img src="{{ asset('storage/' . $vehicle->gambar) }}" class="card-img-top mx-auto"
                                style="max-height: 150px; width: auto;" alt="{{ $vehicle->nama_kendaraan }}">
                            <div class="card-body">
                                <h6 class="fw-bold">{{ $vehicle->nama_kendaraan }}</h6>
                                @if(!$vehicle->status_tersedia)
                                    <span class="badge bg-danger mb-2">Tidak Tersedia</span>
                                @endif
                                <hr>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold text-dark fs-5">
                                            Rp{{ number_format($vehicle->harga, 0, ',', '.') }}
                                            <small class="text-muted fw-normal">/Hari</small>
                                        </div>
                                    </div>
                                    @if($vehicle->status_tersedia)
                                        <a href="{{ route('mobil.detail', $vehicle->id) }}"
                                            class="text-success fw-semibold text-decoration-none">
                                            Rental Sekarang <i class="bi bi-arrow-right-short"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak Tersedia</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimoni (Ulasan dari Database) -->
    <section class="bg-light py-5" id="reviews">
        <div class="container">
            <h3 class="text-center mb-5 fw-bold">Testimoni Pelanggan Kami 💖</h3>

            <div class="row justify-content-center g-4">
                @forelse($reviews as $review)
                    <div class="col-md-5">
                        <div class="card shadow-sm rounded-4 bg-body-secondary">
                            <div class="card-body">
                                <div class="mb-2">
                                    <span class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </span>
                                    <strong>{{ $review->rating }}/5</strong>
                                </div>
                                <p class="card-text">“{{ $review->message }}”</p>
                                <p class="fw-semibold fst-italic mb-0">Pelanggan Mandalawangi</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted">
                        Belum ada ulasan.
                    </div>
                @endforelse
            </div>

            <!-- Form Ulasan -->
            <div class="row justify-content-center mt-5">
                <div class="col-md-6">
                    <div class="card shadow-sm rounded-4 p-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('reviews.store') }}">
                            @csrf
                            <h5 class="fw-bold mb-3"><span class="text-warning">★</span> Berikan ulasan Anda</h5>
                            <div class="mb-3">
                                <input type="hidden" name="rating" id="rating" value="0">
                                <div id="star-rating" class="fs-4 text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="star bi bi-star" data-value="{{ $i }}"></i>
                                    @endfor
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="message" rows="3" class="form-control"
                                    placeholder="Tulis ulasan Anda..." required></textarea>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-dark px-4">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer-custom text-white p-4 pt-5" style="background-color: rgba(45, 64, 89);" id="contact">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <h4 class="fw-bold">Mandalawangi</h4>
                    <p>Kami melayani sewa sesuai kebutuhan Anda: per 12 jam, 24 jam, harian, mingguan, dan bulanan.</p>
                </div>
                <div class="col-md-4">
                    <h4 class="fw-bold">Kontak Kami</h4>
                    <p><strong>Alamat 1:</strong> Dusun I, Karangtengah, Baturaden, Banyumas</p>
                    <p><strong>Alamat 2:</strong> Mekarjaya, Majalengka, Jawa Barat</p>
                    <p><strong>Telp:</strong> 0851-2937-7747</p>
                    <p><strong>Email:</strong> Mandalawangi@gm.com</p>
                    <div class="mt-3">
                        <a href="https://wa.me/6285129377747" target="_blank" class="me-3">
                            <img src="{{ asset('images/whatsapp-icon.png') }}" width="32" height="32" alt="WhatsApp">
                        </a>
                        <a href="https://www.instagram.com/Mandalawangi_" target="_blank">
                            <img src="{{ asset('images/instagram-icon.png') }}" width="32" height="32" alt="Instagram">
                        </a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h4 class="fw-bold">Lokasi</h4>
                    <iframe class="w-100 rounded" height="200"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.2525133715762!2d108.21839179999999!3d-6.979502899999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f31c68657f047%3A0x960a5507f7418704!2sBiro%20Perjalanan%20Wisata%20Majalengka%20(Mandalawangi%20Tour%20Majalengka)!5e0!3m2!1sen!2sid!4v1765297578927!5m2!1sen!2sid"
                        allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
            <div class="text-center pt-4 border-top mt-4">
                <small>© 2025 Mandalawangi. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Filter Mobil
        function filterMobil() {
            const min = parseInt(document.getElementById('harga_min').value) || 0;
            const max = parseInt(document.getElementById('harga_max').value) || Infinity;
            const kategori = document.getElementById('kategori_filter').value;
            document.querySelectorAll('.mobil-item').forEach(card => {
                const harga = parseInt(card.dataset.harga);
                const kategoriKendaraan = card.dataset.kategori;
                const hargaMatch = harga >= min && harga <= max;
                const kategoriMatch = !kategori || kategoriKendaraan === kategori;
                card.style.display = (hargaMatch && kategoriMatch) ? 'block' : 'none';
            });
        }
        function resetFilter() {
            document.getElementById('harga_min').value = '';
            document.getElementById('harga_max').value = '';
            document.getElementById('kategori_filter').value = '';
            document.querySelectorAll('.mobil-item').forEach(card => {
                card.style.display = 'block';
            });
        }

        // Rating Bintang
        document.addEventListener('DOMContentLoaded', function () {
            const stars = document.querySelectorAll('#star-rating .star');
            const ratingInput = document.getElementById('rating');
            stars.forEach(star => {
                star.addEventListener('click', () => {
                    const rating = parseInt(star.getAttribute('data-value'));
                    ratingInput.value = rating;
                    stars.forEach((s, i) => {
                        s.className = (i < rating) ? 'star bi bi-star-fill text-warning' : 'star bi bi-star';
                    });
                });
                star.addEventListener('mouseover', () => {
                    const rating = parseInt(star.getAttribute('data-value'));
                    stars.forEach((s, i) => {
                        if (i < rating) s.classList.add('text-warning');
                        else s.classList.remove('text-warning');
                    });
                });
                star.addEventListener('mouseout', () => {
                    const current = parseInt(ratingInput.value);
                    stars.forEach((s, i) => {
                        if (i < current) s.classList.add('text-warning');
                        else s.classList.remove('text-warning');
                    });
                });
            });
        });
    </script>
</body>

</html>
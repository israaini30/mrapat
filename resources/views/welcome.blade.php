<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Rapat</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Gaya untuk Hero Section dengan Background Image */
        .hero {
            background-image: url('{{ asset('images/logo.jpg') }}');
            background-size: cover;
            background-position: center;
            height: 100vh;
            position: relative;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        /* Overlay untuk memastikan teks terbaca */
        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5); /* Transparansi hitam */
            z-index: 1;
        }

        /* Konten Hero */
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 600px;
        }

        /* Gaya untuk Tombol */
        .btn-custom {
            background-color: #007bff;
            color: white;
        }

        .btn-custom:hover {
            background-color: #0056b3;
            color: white;
        }

        /* Gaya untuk Fitur */
        .features .feature-item {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 8px;
            transition: transform 0.3s;
        }

        .features .feature-item:hover {
            transform: translateY(-10px);
        }

        /* Gaya Footer */
        footer {
            background-color: #f8f9fa;
        }

        /* Statistik */
        .stats h3 {
            font-size: 2rem;
            color: #007bff;
        }

        .stats p {
            font-size: 1rem;
            color: #333;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <header class="hero">
        <div class="hero-content">
            <h1 class="display-4">Selamat Datang di Sistem Manajemen Rapat</h1>
            <p class="lead">Solusi digital untuk pengelolaan rapat yang mudah dan efisien</p>
            <a href="{{ route('login') }}" class="btn btn-custom btn-lg mt-3">Login Sekarang</a>
        </div>
    </header>

    <!-- Fitur-Fitur Utama -->
    <main class="container my-5">
        <section class="features">
            <h2 class="text-center mb-4">Fitur Utama</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="feature-item text-center">
                        <i class="fa-solid fa-calendar-check fa-3x mb-3 text-primary"></i>
                        <h4>Manajemen Rapat</h4>
                        <p>Kelola jadwal dan data rapat dengan mudah.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-item text-center">
                        <i class="fa-solid fa-user-check fa-3x mb-3 text-primary"></i>
                        <h4>Absensi Digital</h4>
                        <p>Isi absensi peserta rapat secara online dan otomatis.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-item text-center">
                        <i class="fa-solid fa-file-alt fa-3x mb-3 text-primary"></i>
                        <h4>Laporan Rapat</h4>
                        <p>Dapatkan notulensi dan laporan rapat secara instan.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistik -->
        <section class="stats text-center my-5">
            <h2>Statistik</h2>
            <div class="row mt-4">
                <div class="col-md-4">
                    <h3>{{ $jumlahRapat ?? 0 }}</h3>
                    <p>Rapat Terselenggara</p>
                </div>
                <div class="col-md-4">
                    <h3>{{ $rapatDijadwalkan ?? 0 }}</h3>
                    <p>Rapat Dijadwalkan</p>
                </div>
                <div class="col-md-4">
                    <h3>{{ $tugasSelesai ?? 0 }}</h3>
                    <p>Tugas Diselesaikan</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="text-center py-3">
        <p>&copy; {{ date('Y') }} Sistem Manajemen Rapat. Semua hak dilindungi.</p>
    </footer>

    <!-- Font Awesome (Untuk Ikon) -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

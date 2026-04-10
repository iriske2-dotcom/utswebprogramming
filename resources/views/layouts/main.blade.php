<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>UTS Muhammad faris andhika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        /* SOLUSI BACKGROUND TIDAK POLOS */
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f0fdf4; /* Dasar Hijau Sangat Muda */
            background-image: 
                radial-gradient(at 0% 0%, rgba(5, 150, 105, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(13, 110, 253, 0.1) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(251, 191, 36, 0.05) 0px, transparent 50%);
            background-attachment: fixed;
            min-height: 100vh;
            color: #334155; 
        }
        
        /* Navbar Styling [cite: 16, 17] */
        .navbar { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(10px);
            border-bottom: 3px solid #059669; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .navbar-brand img { height: 50px; width: auto; margin-right: 12px; }
        .nav-link { color: #475569 !important; font-weight: 600; }
        .nav-link:hover { color: #059669 !important; }
        
        /* Tombol Kontak [cite: 17] */
        .btn-kontak { 
            background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important; 
            color: #fff !important; 
            border-radius: 50px;
            padding: 8px 25px !important;
            border: none !important;
        }

        /* Card Styling  */
        .card { border: none; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        
        /* Footer [cite: 16] */
        footer { background: #0f172a; color: #94a3b8; padding: 40px 0; margin-top: 60px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold" href="/">
            <img src="{{ asset('img/logouin.png') }}" alt="Logo"> 
            <div class="d-flex flex-column d-none d-sm-flex"> {{-- d-none d-sm-flex biar teks nggak numpuk di HP sangat kecil --}}
                <span class="text-dark" style="font-size: 0.9rem;">Universitas Islam Negeri</span>
                <span class="text-success small" style="margin-top: -5px;">Bukittinggi</span>
            </div>
            <span class="text-dark d-sm-none fs-6">UIN Bukittinggi</span> {{-- Teks singkat khusus HP kecil --}}
        </a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-2 align-items-center py-3 py-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('profil') }}">Profil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('akademik') }}">Akademik</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('fasilitas') }}">Fasilitas</a></li>
                <li class="nav-item"><a class="nav-link btn-kontak ms-lg-3 w-100 text-center" href="{{ route('kontak') }}">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

    <div class="container mt-5">
        @yield('isi_konten')
    </div>

    <footer class="text-center">
        <div class="container text-white">
            <p class="mb-1">UTS Web Programming TA. 2025/2026</p>
            <small class="opacity-75">Dosen: Efmi Maiyana, M. Kom</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
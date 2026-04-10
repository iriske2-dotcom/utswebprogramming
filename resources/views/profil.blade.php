@extends('layouts.main')

@section('isi_konten')
<div class="container pb-5">
    <div class="row mb-5">
        <div class="col-12 text-center mb-4">
            <h2 class="fw-bold display-5" style="color: #059669;">Profil Kampus</h2>
            <div class="mx-auto" style="width: 100px; height: 5px; background: #fbbf24; border-radius: 2px;"></div>
        </div>
        <div class="col-12">
            <div class="card border-0 shadow-lg overflow-hidden rounded-5">
                <img src="{{ asset('img/uin1.jpg') }}" 
                     onerror="this.src='https://images.unsplash.com/photo-1541339907198-e08756ebafe3?auto=format&fit=crop&w=1200&q=80'" 
                     class="img-fluid w-100" style="height: 500px; object-fit: cover;" alt="Kampus UIN Bukittinggi">
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm p-4 p-md-5 bg-white rounded-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-success text-white rounded-3 p-3 me-3 shadow-sm">
                        <i class="bi bi-journal-text fs-3"></i>
                    </div>
                    <h3 class="fw-bold mb-0">Sejarah Singkat</h3>
                </div>
                <div class="text-secondary fs-5" style="line-height: 1.8;">
                    <p>
                        Universitas Islam Negeri (UIN) Sjech M. Djamil Djambek Bukittinggi merupakan lembaga pendidikan tinggi Islam negeri yang terletak di Sumatera Barat. Nama kampus ini diambil sebagai penghormatan kepada Syekh Muhammad Djamil Djambek, seorang ulama besar dan pelopor pembaharuan Islam dari Minangkabau pada awal abad ke-20.
                    </p>
                    <p>
                        Cikal bakal kampus ini dimulai dari Sekolah Tinggi Agama Islam Negeri (STAIN) Sjech M. Djamil Djambek Bukittinggi yang didirikan pada tanggal 21 Maret 1997. Setelah bertransformasi menjadi Institut Agama Islam Negeri (IAIN) Bukittinggi pada tahun 2014, kampus ini akhirnya resmi beralih status menjadi Universitas (UIN) pada tanggal 8 Juni 2022 berdasarkan Perpres RI No. 85 Tahun 2022.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm p-5 text-center" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; border-radius: 30px;">
                <i class="bi bi-eye-fill fs-1 mb-3"></i>
                <h3 class="fw-bold mb-4">Visi</h3>
                <p class="fs-4 fst-italic">"Menjadi Universitas Unggul dalam Keislaman dan Sains Teknologi Berbasis Kearifan Lokal yang Bertaraf Internasional Tahun 2047"</p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4 bg-white">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-success text-white rounded-3 p-2 me-3">
                        <i class="bi bi-bullseye fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-0">Misi Kami</h4>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-success me-3 mt-1 shadow-sm">1</span>
                        <span>Menyelenggarakan tridharma perguruan tinggi yang berbasis kearifan lokal dan bertaraf internasional.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-success me-3 mt-1 shadow-sm">2</span>
                        <span>Mewujudkan sumber daya insani yang unggul.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-success me-3 mt-1 shadow-sm">3</span>
                        <span>Meningkatkan produktivitas dan daya saing pendidikan yang unggul dalam keislaman dan sains teknologi.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-success me-3 mt-1 shadow-sm">4</span>
                        <span>Menyelenggarakan tata kelola perguruan tinggi yang kredibel, akuntabel, transparan, bertanggungjawab, adil, dan mandiri.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-success me-3 mt-1 shadow-sm">5</span>
                        <span>Meningkatkan kerjasama bertaraf internasional.</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4 bg-white">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary text-white rounded-3 p-2 me-3 shadow-sm">
                        <i class="bi bi-flag-fill fs-4"></i>
                    </div>
                    <h4 class="fw-bold mb-0 text-primary">Tujuan Strategis</h4>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-primary me-3 mt-1 shadow-sm">1</span>
                        <span>Menghasilkan tridharma perguruan tinggi yang berbasis kearifan lokal dan bertaraf internasional.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-primary me-3 mt-1 shadow-sm">2</span>
                        <span>Menghasilkan sumber daya insani yang unggul.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-primary me-3 mt-1 shadow-sm">3</span>
                        <span>Menghasilkan produktivitas dan daya saing pendidikan yang unggul dalam keislaman dan sains teknologi.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-primary me-3 mt-1 shadow-sm">4</span>
                        <span>Menghasilkan tata kelola perguruan tinggi yang kredibel akuntabel, transparan, bertanggungjawab, adil, dan mandiri.</span>
                    </li>
                    <li class="list-group-item border-0 px-0 d-flex align-items-start mb-2">
                        <span class="badge bg-primary me-3 mt-1 shadow-sm">5</span>
                        <span>Menghasilkan kerjasama bertaraf internasional.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4 p-md-5 bg-white rounded-4 text-center">
                <h4 class="fw-bold mb-4">Video Profil Universitas</h4>
                <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-lg mx-auto" style="max-width: 900px;">
                    <iframe src="https://www.youtube.com/embed/uBDOlKgHroI" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <p class="text-muted mt-4">Saksikan perjalanan dan fasilitas unggulan kami melalui video profil resmi.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm p-4 rounded-4 text-center">
                <p class="mb-0 text-muted fs-5">
                    <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                    <strong>Alamat:</strong> Jl. Gurun Aua, Kubang Putiah, Kec. Banuhampu, Kota Bukittinggi, Sumatera Barat 26181
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.main')

@section('isi_konten')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4 overflow-hidden border-0 shadow-lg">
            <div class="position-relative">
                <img src="{{ asset('img/uin1.jpg') }}" 
                     onerror="this.src='https://images.unsplash.com/photo-1541339907198-e08756ebafe3?auto=format&fit=crop&w=800&q=80'" 
                     class="card-img-top" style="height: 450px; object-fit: cover;" alt="Banner Kampus">
                <div class="position-absolute bottom-0 start-0 p-4 w-100" style="background: linear-gradient(transparent, rgba(0,0,0,0.7));">
                    <h2 class="text-white fw-bold">Selamat Datang di Portal Kampus</h2>
                </div>
            </div>
            
            <div class="card-body p-4">
                <p class="fs-5 text-secondary">Informasi terpadu seputar kegiatan akademik dan kemahasiswaan di lingkungan UIN Sjech M. Djamil Djambek Bukittinggi.</p>
                
                @if($isLogin)
                    <div class="alert border-0 shadow-sm py-3" style="background: #ecfdf5; color: #065f46; border-left: 5px solid #059669 !important;">
                        <h6 class="fw-bold"><i class="bi bi-info-circle-fill me-2"></i>Sekilas Kampus:</h6>
                        Universitas Islam Negeri (UIN) Sjech M. Djamil Djambek Bukittinggi merupakan Perguruan Tinggi Keagamaan Islam Negeri yang berada di Sumatera Barat. UIN Bukittinggi diberi nama dari Syekh Muhammad Djamil Djambek, seorang ulama pelopor pembaruan Islam dari Sumatera Barat pada awal abad ke-20. Pada awalnya UIN Sjech M. Djamil Djambek Bukittinggi bernama Sekolah Tinggi Agama Islam Negeri (STAIN) Sjech M. Djamil Djambek Bukittinggi.
                    </div>
                @endif
            </div>
        </div>

        <div class="card p-4 mb-4 border-0 shadow-sm">
            <h4 class="fw-bold mb-4 d-flex align-items-center">
                <span class="bg-success rounded-3 p-2 me-3 d-inline-block" style="width: 10px; height: 35px;"></span>
                Berita Kampus Terkini
            </h4>
            @foreach($berita as $b)
                <div class="p-3 mb-3 bg-light rounded-4 border-0 d-flex justify-content-between align-items-center transition-all" style="border: 1px solid #e2e8f0 !important;">
                    <div class="d-flex align-items-center">
                        <div class="bg-white rounded-3 p-2 me-3 shadow-sm text-center" style="min-width: 60px;">
                            <span class="fw-bold d-block text-success">{{ date('d', strtotime($b['tgl'])) }}</span>
                            <small class="text-muted text-uppercase" style="font-size: 0.7rem;">{{ date('M', strtotime($b['tgl'])) }}</small>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark">{{ $b['judul'] }}</h6>
                            <small class="text-muted">{{ $b['tgl'] }}</small>
                        </div>
                    </div>
                    @if($b['tipe'] == 'Penting')
                        <span class="badge rounded-pill bg-danger px-3 py-2 shadow-sm">URGENT</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-4 mb-4 text-white border-0 shadow-lg" style="background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);">
            <h5 class="fw-bold mb-3 d-flex align-items-center">
                <i class="bi bi-file-earmark-pdf-fill me-2"></i> Dokumen Akademik
            </h5>
            <p class="small opacity-75 mb-4">Akses cepat berkas penting universitas dalam format PDF.</p>
            <div class="d-grid gap-3">
                <a href="https://pasca.uinbukittinggi.ac.id/wp-content/uploads/2024/07/Pedoman-Akademik-UIN-SMDD-Bukittinggi-2023-1.pdf" class="btn btn-light fw-bold py-2 shadow-sm text-primary">
                    Pedoman Akademik.pdf
                </a>
                <a href="https://uinbukittinggi.ac.id/wp-content/uploads/2025/01/Prodi-UIN-Bukittinggi-dan-Akreditasi.pdf" class="btn btn-outline-light py-2">
                    Prodi & Akreditasi.pdf
                </a>
            </div>
        </div>

        <div class="card p-3 shadow-sm border-0 bg-white">
            <h5 class="fw-bold mb-3 px-2">Video Profil</h5>
            <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm">
                <iframe src="https://www.youtube.com/embed/uBDOlKgHroI?si=o8A7YOYjEGm9aJyz" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
            <div class="p-2 mt-2">
                <small class="text-muted">Tur virtual kampus UIN Sjech M. Djamil Djambek.</small>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-all:hover { 
        background-color: #f8fafc !important; 
        border-color: #059669 !important; 
        transform: translateX(5px);
        transition: 0.3s;
    }
</style>
@endsection
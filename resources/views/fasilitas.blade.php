@extends('layouts.main')

@section('isi_konten')
<div class="container pb-5">
    <div class="card border-0 rounded-5 shadow-lg overflow-hidden mb-5 text-white" style="background: linear-gradient(45deg, rgba(15, 23, 42, 0.8), rgba(5, 150, 105, 0.8)), url('{{ asset('img/uin1.jpg') }}'); background-size: cover; background-position: center;">
        <div class="card-body p-5 text-center">
            <h1 class="display-4 fw-800">Fasilitas & Unit Terpadu</h1>
            <p class="lead opacity-75">Sarana pendukung terbaik untuk mewujudkan generasi unggul bertaraf internasional.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-12 mb-2">
            <h3 class="fw-bold border-start border-success border-5 ps-3">Unit Pelaksana Teknis (UPT)</h3>
        </div>

        @php 
        $fasilitas = [
            [
                'nama' => 'UPT Perpustakaan', 
                'icon' => 'bi-book-half', 
                'color' => 'bg-primary',
                'desc' => 'Pusat literasi dengan koleksi digital dan cetak terlengkap untuk mendukung riset mahasiswa.'
            ],
            [
                'nama' => 'UPT Laboratorium', 
                'icon' => 'bi-cpu', 
                'color' => 'bg-success',
                'desc' => 'Sarana praktikum teknologi dan sains dengan peralatan modern untuk menunjang perkuliahan.'
            ],
            [
                'nama' => 'UPT Teknologi Informasi', 
                'icon' => 'bi-wifi', 
                'color' => 'bg-info',
                'desc' => 'Pangkalan data dan infrastruktur jaringan internet (E-Campus) di seluruh area kampus.'
            ],
            [
                'nama' => 'UPT Mahad Al-Jamiah', 
                'icon' => 'bi-houses', 
                'color' => 'bg-warning',
                'desc' => 'Asrama mahasiswa sebagai pusat pembinaan karakter, bahasa, dan nilai-nilai keislaman.'
            ],
            [
                'nama' => 'UPT Bahasa', 
                'icon' => 'bi-translate', 
                'color' => 'bg-danger',
                'desc' => 'Layanan pengembangan bahasa asing (Arab & Inggris) untuk sertifikasi internasional.'
            ],
            [
                'nama' => 'Rumah Jurnal', 
                'icon' => 'bi-journal-check', 
                'color' => 'bg-secondary',
                'desc' => 'Wadah publikasi karya ilmiah mahasiswa dan dosen yang terindeks nasional dan internasional.'
            ]
        ];
        @endphp

        @foreach($fasilitas as $f)
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4 transition-hover">
                <div class="{{ $f['color'] }} text-white rounded-4 d-inline-flex align-items-center justify-content-center mb-4 shadow-sm" style="width: 60px; height: 60px;">
                    <i class="bi {{ $f['icon'] }} fs-2"></i>
                </div>
                <h5 class="fw-bold text-dark">{{ $f['nama'] }}</h5>
                <p class="text-muted small mb-0">{{ $f['desc'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white h-100">
                <h4 class="fw-bold mb-4">Informasi Admisi</h4>
                <div class="alert alert-success border-0 rounded-4 p-3 mb-3">
                    <h6 class="fw-bold mb-1"><i class="bi bi-info-circle me-2"></i>Jalur Masuk Tersedia:</h6>
                    <ul class="mb-0 small">
                        <li>SPAN-PTKIN (Prestasi Akademik)</li>
                        <li>UM-PTKIN (Ujian Tulis Nasional)</li>
                        <li>Jalur Mandiri (Seleksi Lokal Kampus)</li>
                    </ul>
                </div>
                <p class="text-muted small">Semua fasilitas di atas dapat dinikmati oleh mahasiswa yang dinyatakan lulus melalui jalur seleksi resmi di atas.</p>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-lg p-4 rounded-4 text-white h-100" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <h4 class="fw-bold mb-3">Layanan Lainnya</h4>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item bg-transparent text-white border-white border-opacity-25 px-0"><i class="bi bi-check-circle me-2"></i>Lembaga Penjaminan Mutu (LPM)</li>
                    <li class="list-group-item bg-transparent text-white border-white border-opacity-25 px-0"><i class="bi bi-check-circle me-2"></i>Lembaga Penelitian (LP2M)</li>
                    <li class="list-group-item bg-transparent text-white border-white border-opacity-25 px-0"><i class="bi bi-check-circle me-2"></i>Pusat Pengembangan Karier</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-hover:hover {
        transform: translateY(-10px);
        background-color: #ffffff;
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        transition: 0.3s;
    }
    .fw-800 { font-weight: 800; }
</style>
@endsection
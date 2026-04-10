@extends('layouts.main')

@section('isi_konten')
<div class="container pb-5">
    <div class="card border-0 rounded-5 shadow-lg overflow-hidden mb-5 text-white" style="background: linear-gradient(rgba(5, 150, 105, 0.8), rgba(5, 150, 105, 0.9)), url('{{ asset('img/uin1.jpg') }}'); background-size: cover; background-position: center;">
        <div class="card-body p-5 text-center">
            <h1 class="display-4 fw-800">Pendidikan Teknik Informatika & Komputer (S1)</h1>
            <p class="lead opacity-75">Fakultas Tarbiyah dan Ilmu Keguruan | Akreditasi Unggul</p>
            <div class="d-flex justify-content-center gap-3 mt-4">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="bi bi-mortarboard-fill me-2"></i>Gelar: S.Pd.</span>
                <span class="badge bg-light text-success px-3 py-2 rounded-pill"><i class="bi bi-clock-fill me-2"></i>Masa Studi: 4 Tahun</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 bg-white">
                <h4 class="fw-bold mb-4 d-flex align-items-center">
                    <span class="bg-success rounded-3 p-1 me-3"><i class="bi bi-rocket-takeoff text-white p-2"></i></span>
                    Visi & Misi Prodi
                </h4>
                <div class="bg-light p-4 rounded-4 mb-4 border-start border-success border-5">
                    <h6 class="fw-bold text-success uppercase small">Visi 2047</h6>
                    <p class="mb-0 fs-5 fst-italic">"Pada tahun 2047 Program Studi Pendidikan Teknik Informatika dan Komputer unggul dalam pengembangan keilmuan Teknologi Informatika dan Komputer berbasis nilai-nilai keislaman dan kearifan lokal."</p>
                </div>
                <h6 class="fw-bold mb-3">Misi Strategis:</h6>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 px-0 d-flex"><i class="bi bi-check2-circle text-success me-3 fs-5"></i> Menyelenggarakan pendidikan tinggi berbasis Teknologi Informasi yang berkualitas dan transparan.</li>
                    <li class="list-group-item border-0 px-0 d-flex"><i class="bi bi-check2-circle text-success me-3 fs-5"></i> Meningkatkan penelitian yang menunjang pengembangan pembelajaran TIK.</li>
                    <li class="list-group-item border-0 px-0 d-flex"><i class="bi bi-check2-circle text-success me-3 fs-5"></i> Menjalin kerjasama bertaraf internasional dalam pengembangan sumber daya prodi.</li>
                </ul>
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                <h4 class="fw-bold mb-4">Profil Lulusan</h4>
                <div class="row g-3">
                    @php 
                    $profi_lulusan = [
                        ['title' => 'Pendidik Profesional', 'icon' => 'bi-person-video3', 'desc' => 'Menjadi guru TIK yang kompeten di SMK/SMA.'],
                        ['title' => 'Software Engineer', 'icon' => 'bi-code-slash', 'desc' => 'Perekayasa perangkat lunak handal.'],
                        ['title' => 'Network Engineer', 'icon' => 'bi-diagram-3', 'desc' => 'Perekayasa jaringan komputer profesional.'],
                        ['title' => 'Pengembang Bahan Ajar', 'icon' => 'bi-book', 'desc' => 'Inovator konten pendidikan digital.']
                    ];
                    @endphp
                    @foreach($profi_lulusan as $p)
                    <div class="col-md-6">
                        <div class="p-3 border rounded-4 h-100 bg-light">
                            <i class="bi {{ $p['icon'] }} fs-3 text-success mb-2 d-block"></i>
                            <h6 class="fw-bold mb-1">{{ $p['title'] }}</h6>
                            <p class="small text-muted mb-0">{{ $p['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 text-white" style="background: linear-gradient(135deg, #1e40af, #3b82f6);">
                <h5 class="fw-bold mb-3"><i class="bi bi-journal-code me-2"></i>Kurikulum KKNI</h5>
                <p class="small opacity-75">Beban total SKS: **159 SKS**</p>
                <div class="d-grid gap-2 mt-4">
                    <a href="https://ftik.uinbukittinggi.ac.id/program-studi/kurikulum-jurusan-pendidikan-teknik-informatika-dan-komputer/" class="btn btn-light fw-bold rounded-pill shadow-sm py-2">
                        <i class="bi bi-file-earmark-pdf-fill me-2"></i>Download Kurikulum
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white">
                <h5 class="fw-bold mb-4 border-bottom pb-2 text-dark">Tenaga Pendidik</h5>
                <div class="list-group list-group-flush overflow-auto" style="max-height: 300px;">
                    @php 
                    $dosen = [
                        'Dr. Supratman Zakir, M.Pd., M.Kom.',
                        'Efmi Maiyana, M. Kom',
                        'Dr. Liza Efriyanti, S.Si., M.Kom.',
                        'Riri Okra, M.Kom.',
                        'Hari Antoni Musril, M.Kom.',
                        'Sarwo Derta, Ss., M.Kom.'
                    ];
                    @endphp
                    @foreach($dosen as $d)
                    <div class="list-group-item border-0 px-0 d-flex align-items-center mb-2">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                            <i class="bi bi-person"></i>
                        </div>
                        <span class="small fw-semibold">{{ $d }}</span>
                    </div>
                    @endforeach
                </div>
                <small class="text-muted d-block mt-3 text-center">...dan staf pengajar lainnya.</small>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.main')

@section('isi_konten')
<div class="container pb-5">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100 bg-white">
                <h3 class="fw-bold mb-4" style="color: #059669;">Hubungi Kami</h3>
                <p class="text-muted mb-4">Punya pertanyaan seputar kampus? Silakan kirimkan pesan Anda melalui formulir di bawah ini.</p>
                
                <form action="#" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" class="form-control rounded-3 py-2 border-light bg-light" placeholder="Masukkan nama Anda...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" class="form-control rounded-3 py-2 border-light bg-light" placeholder="nama@email.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pesan</label>
                        <textarea class="form-control rounded-3 border-light bg-light" rows="4" placeholder="Tuliskan pesan Anda di sini..."></textarea>
                    </div>
                    <button type="button" class="btn btn-primary w-100 py-2 fw-bold rounded-pill shadow-sm" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); border: none;">
                        <i class="bi bi-send me-2"></i>Kirim Pesan
                    </button>
                </form>

                <div class="mt-5 border-top pt-4">
                    <h6 class="fw-bold mb-3">Informasi Kontak</h6>
                    <p class="small mb-1"><i class="bi bi-envelope-fill text-success me-2"></i> info@uinbukittinggi.ac.id</p>
                    <p class="small"><i class="bi bi-telephone-fill text-success me-2"></i> +62 852-5355-6585</p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 bg-white">
                <h4 class="fw-bold mb-2">Lokasi Kampus</h4>
                <p class="text-muted small mb-3">Jl. Gurun Aua, Kubang Putiah, Kec. Banuhampu, Kota Bukittinggi, Sumatera Barat 26181</p>
                
                <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm border">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.743452243407!2d100.39518447432824!3d-0.321934799674895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd2477e210f66cd%3A0x92488fc43d13a6c5!2sUniversitas%20Islam%20Negeri%20Sjech%20M.%20Djamil%20Djambek%20Bukittinggi!5e0!3m2!1sid!2sid!4v1712737600000!5m2!1sid!2sid" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4 bg-primary text-white" style="background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%) !important;">
                <h5 class="fw-bold mb-3 text-white"><i class="bi bi-file-earmark-pdf-fill me-2"></i>Unduh Pedoman Akademik (PDF)</h5>
                <p class="small opacity-75 mb-4">Silakan unduh Pedoman untuk layanan akademik di bawah ini.</p>
                <div class="d-grid">
                    <a href="https://uinbukittinggi.ac.id/wp-content/uploads/2025/01/Prodi-UIN-Bukittinggi-dan-Akreditasi.pdf" class="btn btn-light fw-bold rounded-pill py-2 text-primary shadow-sm" target="_blank">
                        <i class="bi bi-download me-2"></i>Download Pedoman.pdf
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
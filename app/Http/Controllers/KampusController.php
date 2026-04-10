<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class KampusController extends Controller {
    public function index() {
        $berita = [
            ['judul' => 'Pendaftaran Mahasiswa Baru', 'tgl' => '10 April 2026', 'tipe' => 'Penting'],
            ['judul' => 'Workshop UI/UX Modern', 'tgl' => '12 April 2026', 'tipe' => 'Umum'],
            ['judul' => 'Seminar Nasional IT', 'tgl' => '15 April 2026', 'tipe' => 'Penting']
        ];
        $isLogin = true; // Contoh logika IF
        return view('home', compact('berita', 'isLogin'));
    }

    public function profil() { return view('profil'); }
    public function akademik() { return view('akademik'); }
    public function fasilitas() { return view('fasilitas'); }
    public function kontak() { return view('kontak'); }
}
<?php

namespace App\Http\Controllers;

use App\Models\penugasan;
use App\Models\rapat;
use App\Models\User;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Hitung jumlah rapat
        $jumlahRapat = rapat::count();

        // Hitung jumlah pengguna aktif
        $rapatDijadwalkan = Rapat::where('status', 'dijadwalkan')->count();

        // Hitung jumlah tugas yang telah diselesaikan
        $tugasSelesai = penugasan::where('status', 'selesai')->count();

        // Kirim data ke view
        return view('welcome', compact('jumlahRapat', 'rapatDijadwalkan', 'tugasSelesai'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\rapat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung jumlah rapat berdasarkan status
        $rapatDijadwalkan = Rapat::where('status', 'dijadwalkan')->count();
        $rapatProses = Rapat::where('status', 'proses')->count();
        $rapatSelesai = Rapat::where('status', 'selesai')->count();

        // Ambil rapat terbaru (batas 5 data)
        $rapatTerbaru = Rapat::orderBy('tgl_rapat', 'desc')->take(5)->get();

        // Ambil rapat dengan notulensi
        $rapatDenganNotulensi = Rapat::with('notulensi') // Memuat relasi notulensi
            ->whereHas('notulensi') // Hanya rapat yang memiliki notulensi
            ->orderBy('tgl_rapat', 'desc')
            ->take(5)
            ->get();

        // Data untuk grafik
        $grafikData = Rapat::selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('dashboard', [
            'rapatDijadwalkan' => $rapatDijadwalkan,
            'rapatProses' => $rapatProses,
            'rapatSelesai' => $rapatSelesai,
            'rapatTerbaru' => $rapatTerbaru,
            'rapatDenganNotulensi' => $rapatDenganNotulensi,
            'grafikData' => $grafikData,
        ]);
    }
}

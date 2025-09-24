<?php

namespace App\Http\Controllers;

use App\Models\rapat;
use Illuminate\Http\Request;
use PDF; // Jika menggunakan dompdf

class LaporanAgendaController extends Controller
{
    public function printAgenda($rapatId)
    {
        // Ambil data rapat berdasarkan ID yang diberikan, beserta agendanya
        $rapat = Rapat::with('agenda')->findOrFail($rapatId);
    
        // Kirim data rapat dan agenda ke tampilan khusus cetak
        return view('mod_agenda.print', compact('rapat'));
    }
}

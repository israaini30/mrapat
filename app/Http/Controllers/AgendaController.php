<?php

namespace App\Http\Controllers;

use App\Models\agenda;
use App\Models\rapat;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Log;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $tanggal_awal = $request->get('tanggal_awal');
        $tanggal_akhir = $request->get('tanggal_akhir');
        $now = Carbon::now();

        // Query dasar untuk mengambil data rapat dengan status tertentu
        $query = Rapat::query()->whereNotIn('status', ['ditolak', 'diajukan'])->with('agenda');

        // Filter berdasarkan perihal jika ada
        if ($search) {
            $query->where('perihal', 'like', '%' . $search . '%');
        }

        // Filter berdasarkan rentang tanggal jika ada
        if ($tanggal_awal && $tanggal_akhir) {
            $query->whereBetween('tgl_rapat', [$tanggal_awal, $tanggal_akhir]);
        }

        // Ambil data rapat mendatang dan selesai berdasarkan query dan filter yang diterapkan
        $upcomingMeetings = (clone $query)->where('tgl_rapat', '>', $now)->orderBy('tgl_rapat', 'asc')->get();
        $completedMeetings = (clone $query)->where('tgl_rapat', '<=', $now)->orderBy('tgl_rapat', 'desc')->get();

        return view('mod_agenda.index', compact('upcomingMeetings', 'completedMeetings'));
    }


    public function filter(Request $request)
    {
        $tanggal_awal = $request->tanggal_awal;
        $tanggal_akhir = $request->tanggal_akhir;

        $query = Rapat::query();

        if ($tanggal_awal && $tanggal_akhir) {
            $query->whereBetween('tgl_rapat', [$tanggal_awal, $tanggal_akhir]);
        }

        // Filter rapat yang akan datang, tidak termasuk yang ditolak atau diajukan
        $upcomingMeetings = $query->where('tgl_rapat', '>=', now())
            ->whereNotIn('status', ['ditolak', 'diajukan'])
            ->get();

        // Filter rapat yang sudah selesai, tidak termasuk yang ditolak atau diajukan
        $completedMeetings = $query->where('tgl_rapat', '<', now())
            ->whereNotIn('status', ['ditolak', 'diajukan'])
            ->get();

        return view('agenda.laporan', compact('upcomingMeetings', 'completedMeetings'));
    }
    

}

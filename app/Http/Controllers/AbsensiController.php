<?php

namespace App\Http\Controllers;

use App\Models\absensi;
use App\Models\peserta;
use App\Models\rapat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
{
    if (Auth::user()->role_id == 1) {
        $data = Absensi::all();
    } else {
        $peserta = Peserta::where('user_id', Auth::id())->first();
        if ($peserta) {
            \Log::info("Peserta ID untuk user login: " . $peserta->id);
            $data = Absensi::where('peserta_id', $peserta->id)->get();
        } else {
            \Log::info("Peserta tidak ditemukan untuk user_id: " . Auth::id());
            $data = collect();
        }
    }

    return view('mod_absensi.index', ['no' => 1, 'tampildata' => $data]);
}
public function create()
{
    $currentTime = now();
    $data_rapat = Rapat::where('status', 'proses')
        ->where('jam_mulai', '<=', $currentTime)
        ->where('jam_selesai', '>=', $currentTime)
        ->whereDate('tgl_rapat', '=', $currentTime->toDateString())
        ->get();

    $rapat_dengan_absensi = [];

    foreach ($data_rapat as $rapat) {
        $data_peserta = $rapat->peserta()->get();
        
        // Peserta yang sudah mengisi absensi
        $absensi_terisi = Absensi::where('rapat_id', $rapat->id)
            ->pluck('peserta_id')
            ->toArray();

        // Cek apakah semua peserta sudah mengisi absensi
        $absensi_lengkap = $data_peserta->count() == count($absensi_terisi);

        // Filter peserta yang belum mengisi absensi
        $peserta_belum_absen = $data_peserta->filter(function ($peserta) use ($absensi_terisi) {
            return !in_array($peserta->id, $absensi_terisi);
        });

        $rapat_dengan_absensi[] = [
            'rapat' => $rapat,
            'absensi_terisi' => $absensi_terisi,
            'absensi_lengkap' => $absensi_lengkap,
            'peserta_belum_absen' => $peserta_belum_absen,
        ];
    }

    return view('mod_absensi.form_tambah', [
        'rapat_dengan_absensi' => $rapat_dengan_absensi,
    ]);
}
    public function store(Request $request)
    {
        $request->validate([
            'nama_peserta' => 'required|exists:peserta,id',
            'perihal' => 'required|exists:rapat,id',
            'kehadiran' => 'required|in:hadir,tidak hadir,izin,sakit',
        ]);
    
        // Peserta hanya bisa mengisi absensi untuk diri mereka sendiri, kecuali admin
        if (Auth::user()->role_id != 1) { // Bukan admin
            $peserta = Peserta::where('user_id', Auth::id())->first(); // Ambil peserta terkait dengan user yang login
    
            if (!$peserta || $peserta->id != $request->nama_peserta) {
                return redirect()->back()->withErrors('Anda tidak memiliki izin untuk mengisi absensi ini.');
            }
        }
    
        // Cek jika absensi sudah terisi
        $existingAbsensi = Absensi::where('peserta_id', $request->nama_peserta)
            ->where('rapat_id', $request->perihal)
            ->first();
    
        if ($existingAbsensi) {
            return redirect()->back()->withErrors('Anda sudah mengisi absensi untuk rapat ini.');
        }
    
        $data = new Absensi;
        $data->peserta_id = $request->nama_peserta;
        $data->rapat_id = $request->perihal;
        $data->kehadiran = $request->kehadiran;
        $data->waktu = $request->waktu;
        $data->save();
    
        return redirect('absensi')->with('success', 'Absensi berhasil disimpan.');
    }
    public function edit($id)
    {
        $absensi = Absensi::findOrFail($id);

        // Hanya admin atau peserta terkait yang bisa mengedit
        if (Auth::user()->role_id != 1 && Auth::id() != $absensi->peserta_id) {
            return redirect()->route('absensi.index')->withErrors('Anda tidak memiliki izin untuk mengedit absensi ini.');
        }

        $data_rapat = Rapat::where('id', $absensi->rapat_id)->get();
        $data_peserta = $data_rapat->isNotEmpty() ? $data_rapat->first()->peserta()->get() : collect();

        return view('mod_absensi.form_ubah', [
            'absensi' => $absensi,
            'tampilrapat' => $data_rapat,
            'tampilpeserta' => $data_peserta,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kehadiran' => 'required|in:hadir,tidak hadir,izin,sakit',
        ]);

        $absensi = Absensi::findOrFail($id);

        // Hanya admin atau peserta terkait yang bisa mengupdate
        if (Auth::user()->role_id != 1 && Auth::id() != $absensi->peserta_id) {
            return redirect()->route('absensi.index')->withErrors('Anda tidak memiliki izin untuk mengubah absensi ini.');
        }

        $absensi->kehadiran = $request->kehadiran;
        $absensi->save();

        return redirect('absensi')->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        // Hanya admin yang bisa menghapus absensi
        if (Auth::user()->role_id == 1) {
            Absensi::where('id', $id)->delete();
            return redirect('/absensi')->with('success', 'Absensi berhasil dihapus.');
        } else {
            return redirect('/absensi')->withErrors('Anda tidak memiliki izin untuk menghapus absensi ini.');
        }
    }
}

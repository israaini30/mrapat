<?php

namespace App\Http\Controllers;

use App\Models\notulensi;
use App\Models\rapat;
use Illuminate\Http\Request;

class NotulensiController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->get('search');

        // Query dasar untuk mengambil rapat yang memiliki notulensi
        $query = Rapat::with('notulensi')
            ->whereHas('notulensi'); // Hanya ambil rapat yang memiliki notulensi

        if ($search) {
            // Jika ada pencarian, filter berdasarkan perihal rapat
            $query->where('perihal', 'like', '%' . $search . '%');
        }

        // Ambil data rapat yang memenuhi syarat beserta notulensinya
        $tampildata = $query->get();

        return view('mod_notulensi.index', compact('tampildata'));
    }


    public function create($rapat_id = null)
    {
        if ($rapat_id) {
            // Ambil rapat berdasarkan ID, jika diberikan
            $data_rapat = rapat::where('id', $rapat_id)
                ->whereIn('status', ['proses', 'selesai'])
                ->with('peserta')
                ->firstOrFail();

            return view('mod_notulensi.form_tambah', [
                'tampilrapat' => collect([$data_rapat]), // Masukkan ke dalam koleksi untuk konsistensi view
            ]);
        } else {
            // Ambil rapat yang berstatus 'proses' atau 'selesai' yang belum memiliki notulensi
            $data_rapat = rapat::whereIn('status', ['proses', 'selesai'])
                ->doesntHave('notulensi')
                ->with('peserta')
                ->get();

            return view('mod_notulensi.form_tambah', [
                'tampilrapat' => $data_rapat,
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'rapat_id' => 'required|exists:rapat,id',
            'catatan.*' => 'required|string',
            'waktu_catat.*' => 'required|date_format:H:i',
        ]);

        foreach ($request->catatan as $index => $catatan) {
            Notulensi::create([
                'rapat_id' => $request->rapat_id,
                'waktu_catat' => $request->waktu_catat[$index],
                'catatan' => $catatan,
            ]);
        }

        return redirect()->route('notulensi.index')->with('success', 'Notulensi berhasil disimpan.');
    }
    public function edit($id)
    {
        $notulensi = notulensi::find($id);

        if (!$notulensi) {
            return redirect('/notulensi')->with('error', 'Data notulensi tidak ditemukan');
        }

        return view('mod_notulensi.form_ubah', compact('notulensi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'waktu_catat' => 'required',
            'catatan' => 'required'
        ]);

        $notulensi = notulensi::find($id);
        if (!$notulensi) {
            return redirect('/notulensi')->with('error', 'Data notulensi tidak ditemukan');
        }

        $notulensi->waktu_catat = $request->waktu_catat;
        $notulensi->catatan = $request->catatan;
        $notulensi->save();

        return redirect('/notulensi')->with('success', 'Notulensi berhasil diperbarui');
    }


    public function destroy($id)
    {
        $notulensi = Notulensi::findOrFail($id);
        $notulensi->delete();

        return redirect('/notulensi')->with('success', 'Notulensi berhasil dihapus');
    }
}

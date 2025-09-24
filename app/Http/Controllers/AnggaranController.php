<?php

namespace App\Http\Controllers;

use App\Models\anggaran;
use App\Models\rapat;
use App\Models\rinciananggaran;
use Illuminate\Http\Request;

class AnggaranController extends Controller
{
    public function index()
    {
        $anggarans = anggaran::with('rapat')->get();
        return view('mod_anggaran.index', compact('anggarans'));
    }

    public function create()
    {
        // Mengambil rapat yang belum memiliki anggaran
        $rapat_tanpa_anggaran = rapat::whereDoesntHave('anggaran')->get();

        // Mengambil rapat yang sudah memiliki anggaran
        $rapat_dengan_anggaran = rapat::whereHas('anggaran')->get();

        return view('mod_anggaran.form_tambah', compact('rapat_tanpa_anggaran', 'rapat_dengan_anggaran'));
    }
    public function show($id)
    {
        $anggaran = Anggaran::with(['rapat', 'rincianAnggaran'])->findOrFail($id);
        return view('mod_anggaran.show', compact('anggaran'));
    }

    // Menyimpan data anggaran baru
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'rapat_id' => 'required|exists:rapat,id',
            'jenis_anggaran' => 'required|array',
            'jenis_anggaran.*' => 'required|string',
            'jumlah_unit' => 'required|array',
            'jumlah_unit.*' => 'required|integer|min:1',
            'harga_satuan' => 'required|array',
            'harga_satuan.*' => 'required|numeric|min:0',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string',
        ]);

        $total_anggaran = 0;

        // Menyimpan anggaran utama
        $anggaran = Anggaran::create([
            'rapat_id' => $request->rapat_id,
            'total_anggaran' => 0, // Placeholder, akan diperbarui setelah rincian dihitung
        ]);

        // Menyimpan rincian anggaran
        foreach ($request->jenis_anggaran as $index => $jenis) {
            $jumlah_unit = $request->jumlah_unit[$index];
            $harga_satuan = $request->harga_satuan[$index];
            $total_harga = $jumlah_unit * $harga_satuan;
            $total_anggaran += $total_harga;

            RincianAnggaran::create([
                'anggaran_id' => $anggaran->id,
                'jenis_anggaran' => $jenis,
                'jumlah_unit' => $jumlah_unit,
                'harga_satuan' => $harga_satuan,
                'total_harga' => $total_harga,
                'keterangan' => $request->keterangan[$index] ?? null,
            ]);
        }

        // Update total anggaran
        $anggaran->update(['total_anggaran' => $total_anggaran]);

        return redirect()->route('anggaran.index')->with('success', 'Anggaran rapat berhasil ditambahkan.');
    }

    // Mengedit anggaran rapat
    public function edit($id)
    {
        $anggaran = Anggaran::with('rincianAnggaran')->findOrFail($id);
        $rapat = rapat::all();
        return view('mod_anggaran.form_ubah', compact('anggaran', 'rapat'));
    }

    // Memperbarui anggaran rapat
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'rapat_id' => 'required|exists:rapat,id',
            'jenis_anggaran' => 'required|array',
            'jenis_anggaran.*' => 'required|string',
            'jumlah_unit' => 'required|array',
            'jumlah_unit.*' => 'required|integer|min:1',
            'harga_satuan' => 'required|array',
            'harga_satuan.*' => 'required|numeric|min:0',
            'keterangan' => 'nullable|array',
            'keterangan.*' => 'nullable|string',
        ]);

        $anggaran = Anggaran::findOrFail($id);

        // Reset total anggaran
        $total_anggaran = 0;

        // Hapus rincian anggaran lama
        RincianAnggaran::where('anggaran_id', $anggaran->id)->delete();

        // Menyimpan rincian anggaran baru
        foreach ($request->jenis_anggaran as $index => $jenis) {
            $jumlah_unit = $request->jumlah_unit[$index];
            $harga_satuan = $request->harga_satuan[$index];
            $total_harga = $jumlah_unit * $harga_satuan;
            $total_anggaran += $total_harga;

            RincianAnggaran::create([
                'anggaran_id' => $anggaran->id,
                'jenis_anggaran' => $jenis,
                'jumlah_unit' => $jumlah_unit,
                'harga_satuan' => $harga_satuan,
                'total_harga' => $total_harga,
                'keterangan' => $request->keterangan[$index] ?? null,
            ]);
        }

        // Update total anggaran
        $anggaran->update(['rapat_id' => $request->rapat_id, 'total_anggaran' => $total_anggaran]);

        return redirect()->route('anggaran.index')->with('success', 'Anggaran rapat berhasil diperbarui.');
    }

    // Menghapus anggaran rapat
    public function destroy($id)
    {
        // Cari anggaran yang akan dihapus
        $anggaran = anggaran::findOrFail($id);

        // Hapus rincian anggaran terlebih dahulu
        RincianAnggaran::where('anggaran_id', $anggaran->id)->delete();

        // Hapus anggaran utama
        $anggaran->delete();

        return redirect()->route('anggaran.index')->with('success', 'Anggaran rapat berhasil dihapus.');
    }
}

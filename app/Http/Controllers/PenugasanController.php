<?php

namespace App\Http\Controllers;

use App\Models\penugasan;
use App\Models\peserta;
use App\Models\rapat;
use Illuminate\Support\Str; //
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenugasanController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input pencarian dari form
        $cariPerihal = $request->input('cari_perihal');
        $cariTanggal = $request->input('cari_tanggal');

        $query = rapat::with(['penugasan.peserta'])
            ->whereHas('penugasan');
        // Jika ada input pencarian berdasarkan perihal rapat
        if ($cariPerihal) {
            $query->where('perihal', 'LIKE', "%{$cariPerihal}%");
        }

        // Jika ada input pencarian berdasarkan tanggal rapat
        if ($cariTanggal) {
            $query->where('tgl_rapat', $cariTanggal);
        }

        // Ambil data rapat beserta penugasan dan peserta yang sesuai
        $rapatData = $query->get();

        // Mengirim data ke view
        return view('mod_penugasan.index', [
            'rapatData' => $rapatData,
        ]);
    }
    public function create(Request $request)
    {
        // Ambil data rapat yang hanya memiliki status 'proses' atau 'selesai'
        $data_rapat = rapat::whereIn('status', ['proses', 'selesai'])->get();
        $selectedRapat = null; // Inisialisasi $selectedRapat

        // Jika ada input rapat_id, ambil rapat dan peserta yang terkait
        if ($request->has('rapat_id')) {
            $selectedRapat = rapat::with('peserta')->find($request->rapat_id);
        }

        // Passing variabel ke view, termasuk rapat yang sudah dipilih
        return view('mod_penugasan.form_tambah', [
            'tampilrapat' => $data_rapat,
            'selectedRapat' => $selectedRapat,
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'rapat_id' => 'required|exists:rapat,id',
            'peserta_id' => 'required|exists:peserta,id',
            'tugas' => 'required|string',
            'tenggat_waktu' => 'required|date',
            'status' => 'required|in:proses,selesai',
            'file' => 'nullable|file|mimes:pdf,doc,docx', // File boleh kosong
            'deskripsi' => 'nullable|string',

        ]);

        $data = new penugasan();
        $data->rapat_id = $request->rapat_id;
        $data->peserta_id = $request->peserta_id;
        $data->tugas = $request->tugas;
        $data->tenggat_waktu = $request->tenggat_waktu;
        $data->status = $request->status;

        if ($request->hasFile('file')) {
            $data->file = $request->file('file')->store('penugasan_files', 'public');
        }
        $data->deskripsi = $request->deskripsi;
        $data->is_filled = false;

        $data->save();
        return redirect('/penugasan')->with('success', 'Penugasan berhasil ditambahkan.');
    }

    public function show($id)
    {
        // Ambil data penugasan berdasarkan ID, bersama relasi rapat dan peserta
        $penugasan = penugasan::with('rapat', 'peserta')->find($id);

        // Periksa apakah data ditemukan
        if (!$penugasan) {
            return redirect('/penugasan')->with('error', 'Penugasan tidak ditemukan.');
        }

        // Kirim data ke view detail
        return view('mod_penugasan.detail', ['penugasan' => $penugasan]);
    }
    public function edit($id)
    {

        $data_rapat = rapat::get();
        $data_peserta = peserta::get();
        $data = penugasan::where('id', $id)->first();
        return view('mod_penugasan.form_ubah', ['data' => $data, 'tampilrapat' => $data_rapat], ['tampilpeserta' => $data_peserta]);
    }
    public function update(Request $request, $id)
    {
        // Validasi data
        $request->validate([
            'rapat_id' => 'required|exists:rapat,id', // rapat_id harus ada di tabel rapat
            'peserta_id' => 'required|exists:peserta,id', // peserta_id harus ada di tabel peserta
            'tugas' => 'required|string', // Tugas wajib diisi
            'tenggat_waktu' => 'required|date', // Tenggat waktu dalam format tanggal
            'status' => 'required|in:proses,selesai', // Status harus salah satu dari 'proses' atau 'selesai'
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',// File bersifat opsional
            'deskripsi' => 'nullable|string', // Deskripsi bersifat opsional
        ]);

        // Temukan data berdasarkan ID
        $data = penugasan::findOrFail($id);

        // Update data dengan input dari request
        $data->rapat_id = $request->rapat_id; // Gunakan rapat_id dari request
        $data->peserta_id = $request->peserta_id; // Gunakan peserta_id dari request
        $data->tugas = $request->tugas;
        $data->tenggat_waktu = $request->tenggat_waktu;
        $data->status = $request->status;

        // Cek apakah file baru diunggah
        if ($request->hasFile('file')) {
            // Simpan file baru
            $data->file = $request->file('file')->store('penugasan_files', 'public');
        }

        // Update deskripsi
        $data->deskripsi = $request->deskripsi;

        // Simpan perubahan ke database
        $data->save();

        // Redirect ke halaman penugasan dengan pesan sukses
        return redirect('/penugasan')->with('success', 'Penugasan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        penugasan::where('id', $id)->delete();
        return redirect('/penugasan');
    }
    public function tugasSaya()
    {
        // Ambil ID pengguna yang sedang login
        $userId = Auth::id();
    
        // Ambil peserta yang terkait dengan pengguna login
        $peserta = Peserta::where('user_id', $userId)->first();
    
        if (!$peserta) {
            return redirect()->route('dashboard')->with('error', 'Data peserta tidak ditemukan.');
        }
    
        // Ambil tugas yang belum diisi
        $tugasBelumDiisi = Penugasan::where('peserta_id', $peserta->id)
            ->where('is_filled', false) // Tugas belum diisi
            ->with('rapat') // Sertakan detail rapat
            ->get();
    
        // Ambil tugas yang telah diisi
        $tugasSudahDiisi = Penugasan::where('peserta_id', $peserta->id)
            ->where('is_filled', true) // Tugas telah diisi
            ->with('rapat') // Sertakan detail rapat
            ->get();
    
        // Kirim kedua data ke view
        return view('mod_penugasan.tugas_saya', compact('tugasBelumDiisi', 'tugasSudahDiisi'));
    }
    

    public function isiTugas($id)
    {
        // Ambil ID pengguna yang sedang login
        $userId = Auth::id();

        // Ambil peserta yang terkait dengan pengguna login
        $peserta = Peserta::where('user_id', $userId)->first();

        // Jika peserta tidak ditemukan
        if (!$peserta) {
            return redirect()->route('tugas.saya')->with('error', 'Data peserta tidak ditemukan.');
        }

        // Cari penugasan berdasarkan ID dan peserta yang sedang login
        $penugasan = Penugasan::where('id', $id)
            ->where('peserta_id', $peserta->id)
            ->first();

        // Jika penugasan tidak ditemukan
        if (!$penugasan) {
            return redirect()->route('tugas.saya')->with('error', 'Tugas tidak ditemukan.');
        }

        // Tampilkan form isi tugas
        return view('mod_penugasan.isi_tugas', compact('penugasan'));
    }

    // Proses update tugas
    public function updateTugas(Request $request, $id)
    {
        // Validasi input dari form
        $request->validate([
            'deskripsi' => 'required|string|max:500', // Deskripsi wajib diisi
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048', // File wajib diunggah
        ]);

        // Ambil ID pengguna yang sedang login
        $userId = Auth::id();

        // Ambil peserta yang terkait dengan pengguna login
        $peserta = Peserta::where('user_id', $userId)->first();

        // Jika peserta tidak ditemukan
        if (!$peserta) {
            return redirect()->route('tugas.saya')->with('error', 'Data peserta tidak ditemukan.');
        }

        // Cari penugasan berdasarkan ID dan peserta yang sedang login
        $penugasan = Penugasan::where('id', $id)
            ->where('peserta_id', $peserta->id)
            ->first();

        // Jika penugasan tidak ditemukan
        if (!$penugasan) {
            return redirect()->route('tugas.saya')->with('error', 'Tugas tidak ditemukan.');
        }

        // Proses simpan file dan update data penugasan
        $fileName = Str::random(20) . '.' . $request->file('file')->getClientOriginalExtension(); // Random 20 karakter
        $filePath = $request->file('file')->storeAs('penugasan_files', $fileName, 'public'); // Simpan dengan nama baru

        $penugasan->deskripsi = $request->deskripsi; // Update deskripsi
        $penugasan->file = $filePath; // Simpan path file
        $penugasan->is_filled = true; // Tandai tugas sudah diisi
        $penugasan->status = 'selesai'; // Ubah status menjadi selesai
        $penugasan->save(); // Simpan ke database

        // Redirect ke halaman tugas saya dengan pesan sukses
        return redirect()->route('tugas.saya')->with('success', 'Tugas berhasil diselesaikan.');
    }



}

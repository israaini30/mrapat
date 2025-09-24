<?php

namespace App\Http\Controllers;


use App\Models\agenda;
use App\Models\peserta;
use App\Models\pimpinan;
use App\Models\rapat;
use App\Models\ruangan;
use App\Models\surat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use PDF;



class RapatController extends Controller
{
    public function index()
    {

        // Ambil semua data rapat beserta relasi yang diperlukan
        $data = rapat::with('peserta', 'ruangan', 'pimpinan', 'surat', 'agenda', 'sekretaris')->get();

        $currentTime = \Carbon\Carbon::now(); // Waktu saat ini

        // Iterasi setiap rapat untuk memperbarui status jika diperlukan
        foreach ($data as $rapat) {
            $waktuMulai = \Carbon\Carbon::parse($rapat->tgl_rapat)->setTimeFromTimeString($rapat->jam_mulai);
            $waktuSelesai = \Carbon\Carbon::parse($rapat->tgl_rapat)->setTimeFromTimeString($rapat->jam_selesai);
            
            if ($rapat->status == 'diajukan') {
                // Logika persetujuan pimpinan
                if ($rapat->disetujui_oleh_pimpinan) {
                    $rapat->status = 'disetujui';
                } elseif ($rapat->ditolak_oleh_pimpinan) {
                    $rapat->status = 'ditolak';
                }
            }
            // Update status berdasarkan waktu dan status persetujuan
            if ($rapat->status == 'disetujui') {
                if ($currentTime < $waktuMulai) {
                    $rapat->status = 'dijadwalkan'; // Rapat dijadwalkan tetapi belum mulai
                } elseif ($currentTime >= $waktuMulai && $currentTime <= $waktuSelesai) {
                    $rapat->status = 'proses'; // Rapat sedang berlangsung
                } elseif ($currentTime > $waktuSelesai) {
                    $rapat->status = 'selesai'; // Rapat sudah selesai
                }
            }
            if ($rapat->status == 'proses') {
                if ($currentTime >= $waktuMulai && $currentTime <= $waktuSelesai) {
                    $rapat->status = 'proses'; // Rapat sedang berlangsung
                } elseif ($currentTime > $waktuSelesai) {
                    $rapat->status = 'selesai'; // Rapat sudah selesai
                }
            }

            // Simpan perubahan status jika ada

            $rapat->save();
        }

        // Kirim data ke view
        return view('mod_rapat.index', ['no' => 1, 'tampildata' => $data]);

    }

    public function indexPimpinan()
    {

        $data = rapat::with('peserta', 'ruangan', 'pimpinan', 'surat', 'agenda')->get();
        return view('mod_rapat.indexPimpinan', ['no' => 1, 'tampildata' => $data]);

    }


    public function setujui($id)
    {
        $rapat = Rapat::findOrFail($id);

        if (auth()->user()->role_id == 2 && strtolower($rapat->status) == 'diajukan') {
            // Tentukan status berdasarkan input 'disetujui'
            $rapat->status = request('disetujui') ? 'disetujui' : 'ditolak';
            $rapat->save();

            // Pesan sukses
            $message = request('disetujui') ? 'Rapat telah disetujui.' : 'Rapat telah ditolak.';
            return redirect()->route('rapat.detail', $rapat->id)->with('success', $message);
        }

        // Jika user tidak berhak mengubah status
        return redirect()->route('rapat.index')->with('error', 'Anda tidak berhak mengubah status rapat ini.');
    }
    public function create()
    {
        $data_pimpinan = pimpinan::get();
        $data_ruangan = ruangan::get();
        $data_peserta = peserta::get();
        $data_surat = Surat::where('status', 'proses')->whereHas('jenissurat', function ($query) {
            $query->where('jenis_surat', 'undangan');
        })->get();

        // Mengambil user dengan role_id = 1 sebagai sekretaris
        $data_sekretaris = User::where('role_id', 1)->get();

        return view('mod_rapat.form_tambah', [
            'tampilruangan' => $data_ruangan,
            'tampilpimpinan' => $data_pimpinan,
            'tampilsurat' => $data_surat,
            'tampilpeserta' => $data_peserta,
            'tampilsekretaris' => $data_sekretaris
        ]);
    }
    public function store(Request $request)
    {
        // Validasi Data
        $request->validate([
            'perihal' => 'required|string|max:255',
            'tgl_rapat' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'nama_ruangan' => 'required|integer',
            'nama_pimpinan' => 'required|integer',
            'sekretaris_id' => 'required|integer|exists:users,id',
            'no_surat' => 'required|integer',
            'peserta' => 'required|array',
            'dokumentasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'topik_agenda.*' => 'required|string|max:255',
            'waktu_agenda.*' => 'required|date_format:H:i',
            'deskripsi_agenda.*' => 'required|string|max:1000',
        ]);

        // Set status menjadi "diajukan" secara langsung
        $rapat = new Rapat();
        $rapat->perihal = $request->perihal;
        $rapat->tgl_rapat = $request->tgl_rapat;
        $rapat->jam_mulai = $request->jam_mulai;
        $rapat->jam_selesai = $request->jam_selesai;
        $rapat->ruang_id = $request->nama_ruangan;
        $rapat->pimpinan_id = $request->nama_pimpinan;
        $rapat->sekretaris_id = $request->sekretaris_id;
        $rapat->surat_id = $request->no_surat;
        $rapat->status = 'diajukan'; // Status otomatis menjadi "diajukan"

        // Logika upload dokumentasi (jika ada file yang diunggah)
        if ($request->hasFile('dokumentasi')) {
            $file = $request->file('dokumentasi');
            $filename = md5(time()) . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('public/dokumentasi', $filename);
            $rapat->dokumentasi = $filename;
        }

        // Simpan perubahan status surat menjadi "selesai" jika sesuai
        $surat = Surat::find($request->no_surat);
        if ($surat) {
            $surat->status = 'selesai';
            $surat->save();
        }

        $rapat->save();

        // Simpan Data Agenda
        foreach ($request->topik_agenda as $index => $topik) {
            $agenda = new Agenda();
            $agenda->rapat_id = $rapat->id;
            $agenda->topik = $topik;
            $agenda->waktu = $request->waktu_agenda[$index];
            $agenda->deskripsi = $request->deskripsi_agenda[$index];
            $agenda->save();
        }

        // Sinkronisasi Peserta
        $rapat->peserta()->sync($request->peserta);

        return redirect('/rapat')->with('success', 'Data rapat berhasil ditambahkan.');
    }

    public function uploadDokumentasi(Request $request, $id)
    {
        // Validasi file
        $request->validate([
            'dokumentasi' => 'required|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        // Ambil data rapat berdasarkan ID
        $rapat = Rapat::find($id);

        // Proses upload file
        if ($request->hasFile('dokumentasi')) {
            // Hapus dokumentasi lama jika ada
            if ($rapat->dokumentasi) {
                Storage::delete('public/dokumentasi/' . $rapat->dokumentasi);
            }

            // Simpan dokumentasi baru
            $file = $request->file('dokumentasi');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/dokumentasi', $filename);

            // Update kolom dokumentasi di database
            $rapat->dokumentasi = $filename;
            $rapat->save();
        }

        return redirect()->back()->with('success', 'Dokumentasi berhasil diupload');
    }

    public function edit($id)
    {

        $rapat = rapat::with('peserta')->findOrFail($id);

        $data_ruangan = ruangan::get();
        $data_pimpinan = pimpinan::get();
        $data_surat = surat::where('status', 'proses')->whereHas('jenissurat', function ($query) {
            $query->where('jenis_surat', 'undangan');
        })->get();
        $data_peserta = peserta::get();
        // Mengambil user dengan role_id = 1 sebagai sekretaris
        $data_sekretaris = User::where('role_id', 1)->get();

        $selectedPeserta = $rapat->peserta->pluck('id')->toArray(); // Pastikan menggunakan primary key yang benar

        return view('mod_rapat.form_ubah', [
            'data' => $rapat,
            'tampilruangan' => $data_ruangan,
            'tampilpimpinan' => $data_pimpinan,
            'tampilsurat' => $data_surat,
            'tampilpeserta' => $data_peserta,
            'tampilsekretaris' => $data_sekretaris,
            'selectedPeserta' => $selectedPeserta
        ]);
    }
    public function update(Request $request, $id)
    {
        $rapat = Rapat::findOrFail($id);

        // Update data rapat
        $rapat->perihal = $request->input('perihal');
        $rapat->tgl_rapat = $request->input('tgl_rapat');
        $rapat->jam_mulai = $request->input('jam_mulai');
        $rapat->jam_selesai = $request->input('jam_selesai');
        $rapat->ruang_id = $request->input('ruang_id');
        $rapat->pimpinan_id = $request->input('pimpinan_id');
        $rapat->surat_id = $request->input('surat_id');
        $rapat->sekretaris_id = $request->input('sekretaris_id');
        $rapat->status = $request->input('status');

        // Update peserta
        $pesertaIds = $request->input('peserta', []);
        $rapat->peserta()->sync($pesertaIds);

        // Update agenda
        $agendaIds = $request->input('agenda_ids', []);
        $agendaData = $request->input('agenda', []);

        foreach ($agendaIds as $agendaId) {
            $agenda = Agenda::find($agendaId);
            if ($agenda) {
                $agenda->topik = $agendaData[$agendaId]['topik'] ?? '';
                $agenda->waktu = $agendaData[$agendaId]['waktu'] ?? '';
                $agenda->deskripsi = $agendaData[$agendaId]['deskripsi'] ?? '';
                $agenda->save();
            }
        }

        // Cek jika ada file dokumentasi yang diupload
        if ($request->hasFile('dokumentasi')) {
            // Hapus dokumentasi lama jika ada
            if ($rapat->dokumentasi) {
                Storage::delete('public/dokumentasi/' . $rapat->dokumentasi);
            }

            // Simpan file baru
            $extension = $request->file('dokumentasi')->getClientOriginalExtension();
            $filename = md5(time()) . '.' . $extension;
            $request->file('dokumentasi')->storeAs('public/dokumentasi', $filename);

            // Update nama file di database
            $rapat->dokumentasi = $filename;
        }

        $rapat->save();

        return redirect('/rapat')->with('success', 'Data rapat berhasil diubah!');
    }
    public function updateStatus()
    {
        $currentTime = now();

        // Ambil semua rapat
        $rapats = rapat::all();

        foreach ($rapats as $rapat) {
            // Cek status berdasarkan waktu
            if ($currentTime->isBefore($rapat->jam_mulai)) {
                $rapat->status = 'dijadwalkan';
            } elseif ($currentTime->isBetween($rapat->jam_mulai, $rapat->jam_selesai)) {
                $rapat->status = 'proses';
            } else {
                $rapat->status = 'selesai';
            }

            $rapat->save();
        }
    }
    public function upcomingMeetings()
    {
        $rapat = Rapat::where('tgl_rapat', '>=', now())
            ->whereHas('peserta', function ($query) {
                $query->where('peserta_id', auth()->user()->id);
            })
            ->get();
        return view('mod_peserta.upcoming_meetings', compact('rapat'));
    }
    public function setujuiRapat($id)
    {
        $rapat = rapat::find($id);
        $rapat->status = 'disetujui';
        $rapat->save();

        return redirect()->route('rapat.index')->with('success', 'Rapat berhasil disetujui.');
    }
    public function updateStatusRapatOtomatis()
    {
        $currentTime = now(); // Mendapatkan waktu saat ini

        // Ambil semua rapat yang masih dijadwalkan atau sedang berlangsung
        $rapats = rapat::whereIn('status', ['dijadwalkan', 'proses'])->get();

        foreach ($rapats as $rapat) {
            // Periksa jika waktu sekarang lebih besar dari waktu selesai rapat
            if ($currentTime->gt($rapat->tgl_rapat . ' ' . $rapat->jam_selesai)) {
                // Jika waktu saat ini melewati waktu selesai rapat, ubah status menjadi "selesai"
                $rapat->status = 'selesai';
                $rapat->save();
            }
        }
    }

    public function destroy($id)
    {
        // Temukan rapat berdasarkan ID
        $rapat = Rapat::findOrFail($id);

        // Hapus agenda terkait
        $rapat->agenda()->delete();

        // Hapus absensi terkait
        $rapat->absensi()->delete();

        // Hapus hubungan peserta pada tabel pivot peserta_rapat
        $rapat->peserta()->detach();
        // Hapus notulensi terkait
        $rapat->notulensi()->delete();
        $rapat->penugasan()->delete();


        // Hapus anggaran rapat dan rincian anggaran terkait
        foreach ($rapat->anggaran as $anggaran) {
            // Hapus rincian anggaran terkait
            $anggaran->rincianAnggaran()->delete();
            // Hapus anggaran itu sendiri
            $anggaran->delete();
        }

        // Hapus dokumentasi jika ada
        if ($rapat->dokumentasi) {
            Storage::delete('public/dokumentasi/' . $rapat->dokumentasi);
        }

        // Hapus rapat dari database
        $rapat->delete();


        return redirect()->route('rapat.index')->with('success', 'Rapat dan data terkait berhasil dihapus.');
    }

    public function kirimUndanganWhatsApp($id)
    {
        // Ambil data rapat berdasarkan ID
        $rapat = Rapat::with('peserta')->findOrFail($id);

        // API Key atau credentials untuk WhatsApp API (misalnya Twilio)
        $account_sid = env('TWILIO_ACCOUNT_SID');
        $auth_token = env('TWILIO_AUTH_TOKEN');
        $twilio_whatsapp_number = env('TWILIO_WHATSAPP_NUMBER');

        // Format pesan yang akan dikirim
        $message = "Undangan Rapat\n\n"
            . "Perihal: {$rapat->perihal}\n"
            . "Tanggal: {$rapat->tgl_rapat}\n"
            . "Waktu: {$rapat->jam_mulai} - {$rapat->jam_selesai}\n"
            . "Lokasi: {$rapat->ruangan->nama_ruangan}\n\n"
            . "Harap hadir tepat waktu.";

        // Kirim pesan ke setiap peserta rapat
        foreach ($rapat->peserta as $peserta) {
            $to_number = $peserta->wa; // Pastikan Anda memiliki kolom `nomor_telepon` di tabel `peserta`

            // Kirim pesan menggunakan Twilio API atau API lainnya
            $response = Http::withBasicAuth($account_sid, $auth_token)->post("https://api.twilio.com/2010-04-01/Accounts/{$account_sid}/Messages.json", [
                'From' => "whatsapp:{$twilio_whatsapp_number}",
                'To' => "whatsapp:{$to_number}",
                'Body' => $message,
            ]);

            if (!$response->successful()) {
                return response()->json(['error' => 'Gagal mengirim pesan ke ' . $peserta->nama_peserta], 500);
            }
        }

        return redirect()->route('rapat.index')->with('success', 'Undangan rapat berhasil dikirim melalui WhatsApp.');
    }
    public function cetakSurat($id)
    {
        $rapat = Rapat::with('ruangan', 'pimpinan', 'surat', 'peserta')->findOrFail($id);

        $pdf = PDF::loadView('mod_rapat.surat', compact('rapat'));

        return $pdf->download('surat_rapat_' . $rapat->id . '.pdf');
    }
    public function detail($id)
    {
        // $rapat = Rapat::with('peserta', 'pimpinan', 'ruangan', 'surat')->findOrFail($id);
        // return view('mod_rapat.detail', compact('rapat'));
        $rapat = Rapat::with('surat', 'pimpinan', 'ruangan', 'peserta')->findOrFail($id);

        // Cek apakah surat terkait ada
        if ($rapat->surat) {
            $isiSurat = $rapat->surat->isi_surat;
        } else {
            $isiSurat = "Isi surat belum tersedia.";
        }

        return view('mod_rapat.detail', compact('rapat', 'isiSurat'));
    }
    public function show($id)
    {
        $rapat = Rapat::with('surat', 'pimpinan', 'ruangan', 'peserta')->findOrFail($id);

        // Cek apakah surat terkait ada
        if ($rapat->surat) {
            $isiSurat = $rapat->surat->isi_surat;
        } else {
            $isiSurat = "Isi surat belum tersedia.";
        }

        return view('rapat.undangan', compact('rapat', 'isiSurat'));
    }


    public function cetakUndangan($id, $peserta_id)
    {
        

        $rapat = Rapat::with('surat')->findOrFail($id);
        $peserta = Peserta::findOrFail($peserta_id);

        // Cek apakah surat terkait ada
        if ($rapat->surat) {
            $isiSurat = $rapat->surat->isi_surat;
        } else {
            $isiSurat = "Isi surat belum tersedia.";
        }

        return view('mod_rapat.cetakUndangan', compact('rapat', 'peserta', 'isiSurat'));
    }
}

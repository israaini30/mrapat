<?php

namespace App\Http\Controllers;

use App\Models\absensi;
use App\Models\anggaran;
use App\Models\jenissurat;
use App\Models\notulensi;
use App\Models\rapat;
use App\Models\surat;
use Barryvdh\DomPDF\Facade as PDF;

use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{

    public function laporanNotulensi(Request $request)
    {
        $query = Notulensi::query();

        // Filter berdasarkan tanggal jika kedua tanggal diisi
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai)->endOfDay();

            $query->whereHas('rapat', function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('tgl_rapat', [$tanggalMulai, $tanggalSelesai]);
            });
        }

        // Filter berdasarkan rapat jika dipilih
        if ($request->filled('rapat_id')) {
            $query->where('rapat_id', $request->rapat_id);
        }

        // Ambil data notulensi dengan relasi peserta, rapat, ruangan, pimpinan, dan sekretaris
        $tampildata = $query->with([
            'rapat' => function ($q) {
                $q->with(['ruangan', 'pimpinan', 'peserta', 'sekretaris']); // Ambil data sekretaris dari kolom sekretaris_id
            }
        ])->get();

        $no = 1;

        // Ambil daftar rapat untuk dropdown
        $rapats = Rapat::all();

        return view('mod_laporan.notulensi', compact('tampildata', 'no', 'rapats'));
    }


    public function cetakNotulensi(Request $request)
    {
        // Ambil semua notulensi yang terkait dengan rapat_id tertentu
        $rapat_id = $request->input('rapat_id');
        $notulensis = Notulensi::with(['rapat', 'rapat.peserta', 'rapat.pimpinan', 'rapat.sekretaris'])
            ->where('rapat_id', $rapat_id)
            ->get();

        // Pastikan ada data notulensi yang ditemukan
        if ($notulensis->isEmpty()) {
            return redirect()->back()->with('error', 'Notulensi tidak ditemukan!');
        }

        // Kembalikan view dengan data notulensis
        return view('mod_laporan.cetak_notulensi', compact('notulensis'));
    }
    public function laporanAbsensi(Request $request)
    {
        $query = Absensi::query();

        // Filter berdasarkan tanggal jika kedua tanggal diisi
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai)->endOfDay();

            $query->whereHas('rapat', function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('tgl_rapat', [$tanggalMulai, $tanggalSelesai]);
            });
        }

        // Filter berdasarkan rapat jika dipilih
        if ($request->filled('rapat_id')) {
            $query->where('rapat_id', $request->rapat_id);
        }

        // Ambil data absensi dengan relasi peserta, rapat, dan ruangan
        $tampildata = $query->with(['rapat.ruangan', 'peserta'])->get();
        $no = 1;

        // Ambil daftar rapat untuk dropdown
        $rapats = Rapat::all();

        return view('mod_laporan.absensi', compact('tampildata', 'no', 'rapats'));
    }

    public function cetakAbsensi(Request $request)
    {
        $query = Absensi::query();

        if ($request->has('rapat_id') && $request->rapat_id != '') {
            $query->where('rapat_id', $request->rapat_id);
        }

        $tampildata = $query->with(['rapat.ruangan', 'peserta'])->get();
        $no = 1;

        return view('mod_laporan.cetak_absensi', compact('tampildata', 'no'));
    }
    public function laporanSurat(Request $request)
    {
        // Mengambil data input pencarian
        $jenisSuratId = $request->input('jenis_surat_id');
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');
    
        // Query dasar dengan relasi 'jenissurat' dan 'lembagas'
        $query = Surat::with(['jenissurat', 'lembagas']);
    
        // Filter jenis surat jika dipilih
        if ($jenisSuratId) {
            $query->where('jenissurat_id', $jenisSuratId);
        }
    
        // Filter tanggal jika diberikan
        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereBetween('tgl_surat', [$tanggalAwal, $tanggalAkhir]);
        }
    
        // Ambil hasil query
        $surat = $query->get();
    
        // Ambil jenis surat untuk dropdown
        $jenisSurat = Jenissurat::all();
    
        return view('mod_laporan.surat_keluar', compact('surat', 'jenisSurat'));
    }
    

    public function cetakSurat(Request $request)
    {
        // Query dasar dengan relasi 'jenissurat' dan 'lembagas'
        $query = Surat::with(['jenissurat', 'lembagas']);
    
        // Filter berdasarkan jenis surat jika ada
        if ($request->has('jenis_surat_id') && $request->jenis_surat_id != '') {
            $query->where('jenissurat_id', $request->jenis_surat_id);
        }
    
        // Filter berdasarkan tanggal jika ada
        if (
            $request->has('tanggal_awal') && $request->has('tanggal_akhir') &&
            $request->tanggal_awal != '' && $request->tanggal_akhir != ''
        ) {
            $query->whereBetween('tgl_surat', [$request->tanggal_awal, $request->tanggal_akhir]);
        }
    
        $tampildata = $query->get();
    
        return view('mod_laporan.cetak_surat', compact('tampildata'));
    }
    
    public function laporanAnggaran(Request $request)
    {
        $query = anggaran::query();

        // Filter berdasarkan tanggal jika kedua tanggal diisi
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_selesai')) {
            $tanggalMulai = Carbon::parse($request->tanggal_mulai)->startOfDay();
            $tanggalSelesai = Carbon::parse($request->tanggal_selesai)->endOfDay();

            $query->whereHas('rapat', function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('tgl_rapat', [$tanggalMulai, $tanggalSelesai]);
            });
        }

        // Filter berdasarkan rapat jika dipilih
        if ($request->filled('rapat_id')) {
            $query->where('rapat_id', $request->rapat_id);
        }

        // Ambil data anggaran beserta relasi rapat dan rincian anggaran
        $anggarans = $query->with(['rapat', 'rincianAnggaran'])->get();
        $no = 1;

        // Ambil daftar rapat untuk dropdown
        $rapats = Rapat::all();

        // Kirim data ke view
        return view('mod_laporan.anggaran', compact('anggarans', 'no', 'rapats'));
    }
    // Mencetak laporan anggaran sesuai filter tanggal
    public function cetakAnggaran(Request $request)
    {
        // Mulai query untuk anggaran
        $query = Anggaran::query();

        // Filter berdasarkan rapat_id jika ada
        if ($request->has('rapat_id') && $request->rapat_id != '') {
            $query->where('rapat_id', $request->rapat_id);
        }

        // Ambil data anggaran dengan relasi yang diperlukan
        $tampildata = $query->with(['rapat.ruangan', 'rapat.pimpinan', 'rincianAnggaran'])->get();

        $no = 1;

        // Kirim data ke view untuk ditampilkan
        return view('mod_laporan.cetak_anggaran', compact('tampildata', 'no'));
    }

}

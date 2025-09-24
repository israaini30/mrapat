<?php

namespace App\Http\Controllers;

use App\Models\jenissurat;
use App\Models\lembaga;
use App\Models\rapat;
use App\Models\surat;
use Carbon\Carbon;
use Log;
use Barryvdh\DomPDF\Facade as PDF;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\TemplateProcessor;

use Illuminate\Http\Request;

class SuratController extends Controller
{

    public function index()
    {
        // Mengambil data surat beserta lembaga terkait
        $data = Surat::with('lembagas')->get(); // Eager load lembagas

        // Mengirim data ke view
        return view('mod_surat.index', ['no' => 1, 'tampildata' => $data]);
    }

    public function create()
    {
        // Ambil data Jenis Surat
        $data_jenissurat = Jenissurat::get();

        // Ambil data Lembaga
        $data_lembaga = Lembaga::get();

        // Ambil Surat dan relasi lembagas yang terkait
        $surat = Surat::with('lembagas')->get();  // Mengambil Surat beserta lembagas terkait melalui pivot

        // Kode tetap untuk nomor surat
        $kode_surat = '140';

        // Ambil surat terakhir berdasarkan tahun saat ini
        $lastSurat = Surat::whereYear('tgl_surat', date('Y'))->orderBy('id', 'desc')->first();

        // Tentukan nomor urut surat berikutnya
        $nomor_urut = $lastSurat ? intval(substr($lastSurat->no_surat, 4, 3)) + 1 : 1;

        // Format nomor urut menjadi 3 digit (misalnya: 001, 013, dst.)
        $nomor_urut_formatted = str_pad($nomor_urut, 3, '0', STR_PAD_LEFT);

        // Kode lembaga atau singkatan (dapat diambil dari request atau tetap)
        $kode_lembaga = 'KamHil';

        // Tahun surat (mengambil tahun saat ini)
        $tahun = date('Y');

        // Gabungkan menjadi nomor surat lengkap
        $nomor_surat = "$kode_surat/$nomor_urut_formatted/$kode_lembaga-$tahun";

        return view('mod_surat.form_tambah', [
            'tampiljenissurat' => $data_jenissurat,
            'tampillembaga' => $data_lembaga,
            'surat' => $surat,
            'nomor_surat' => $nomor_surat
        ]);
    }
    public function setujuiSurat($id)
    {
        $surat = surat::find($id);
        $surat->status = 'disetujui';
        $surat->save();

        return redirect()->route('surat.index')->with('success', 'Surat berhasil disetujui.');
    }
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'jenis_surat' => 'required|exists:jenissurat,id',
            'tgl_surat' => 'required|date',
            'perihal' => 'required|string',
            'isi_surat' => 'required|string',
            'lampiran' => 'nullable|string',
            'nama_lembaga' => 'required|array|min:1', // Validasi bahwa lembaga dipilih
            'nama_lembaga.*' => 'exists:lembaga,id', // Validasi bahwa setiap ID lembaga valid
        ]);

        // Kode tetap untuk nomor surat
        $kode_surat = '140';

        // Ambil surat terakhir berdasarkan tahun saat ini
        $lastSurat = Surat::whereYear('tgl_surat', date('Y'))->orderBy('id', 'desc')->first();

        // Tentukan nomor urut surat berikutnya
        $nomor_urut = $lastSurat ? intval(substr($lastSurat->no_surat, 4, 3)) + 1 : 1;

        // Format nomor urut menjadi 3 digit (misalnya: 001, 013, dst.)
        $nomor_urut_formatted = str_pad($nomor_urut, 3, '0', STR_PAD_LEFT);

        // Kode lembaga atau singkatan (dapat diambil dari request atau tetap)
        $kode_lembaga = 'KamHil';

        // Tahun surat (mengambil tahun saat ini)
        $tahun = date('Y');

        // Gabungkan menjadi nomor surat lengkap
        $nomor_surat = "$kode_surat/$nomor_urut_formatted/$kode_lembaga-$tahun";

        // Simpan surat dengan nomor otomatis
        $data = new Surat;
        $data->no_surat = $nomor_surat;  // Nomor surat otomatis
        $data->jenissurat_id = $request->jenis_surat;
        $data->tgl_surat = $request->tgl_surat;
        $data->perihal = $request->perihal;
        $data->isi_surat = $request->isi_surat;
        $data->lampiran = $request->lampiran;
        $data->status = 'proses';

        $data->save();

        // Menyimpan lembaga yang dipilih ke tabel pivot
        if ($request->has('nama_lembaga')) {
            $data->lembagas()->sync($request->nama_lembaga);  // Menghubungkan surat dengan lembaga
        }

        return redirect('/surat')->with('success', 'Surat berhasil dibuat dengan nomor: ' . $nomor_surat);
    }
    public function downloadPdf($id)
    {
        try {
            // Ambil data surat dengan relasi yang diperlukan
            $surat = Surat::with(['jenissurat', 'lembaga'])->findOrFail($id);

            // Render view surat dan kirimkan data surat
            $pdf = PDF::loadView('mod_surat.surat', compact('surat'))->setPaper('a4', 'portrait');

            // Unduh file PDF
            return $pdf->download('Surat-' . $surat->no_surat . '.pdf');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }
    public function cetakSurat($id)
{
    // Ambil data surat berdasarkan ID
    $surat = Surat::with('lembagas')->findOrFail($id);

    // Tampilkan tampilan cetak surat
    return view('mod_surat.cetak_surat', compact('surat'));
}
    public function downloadWord($id)
    {
        try {
            // Ambil data surat dengan relasi yang diperlukan
            $surat = Surat::with(['jenissurat', 'lembaga'])->findOrFail($id);

            // Inisialisasi PHPWord
            $phpWord = new \PhpOffice\PhpWord\PhpWord();
            $section = $phpWord->addSection();

            // Tambahkan Kop Surat
            $header = $section->addHeader();
            $table = $header->addTable();

            // Tambahkan baris pertama untuk header (Logo dan Informasi)
            $table->addRow();

            // Kolom pertama untuk logo "agam.png"
            $logoCell1 = $table->addCell(1150, [
                'valign' => 'center',
                'borderBottomColor' => '000000',
                'borderBottomSize' => 6
            ]);

            // Cek dan tambahkan logo pertama jika file ada
            $agamLogoPath = public_path('images/agam.png');
            if (file_exists($agamLogoPath)) {
                $logoCell1->addImage($agamLogoPath, [
                    'width' => 50,
                    'height' => 50,
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
                ]);
            }

            // Kolom kedua untuk teks kop surat
            $cell = $table->addCell(8000, [
                'valign' => 'center',
                'borderBottomColor' => '000000',
                'borderBottomSize' => 6
            ]);

            // Opsi paragraf dengan jarak antar baris lebih dekat
            $paragraphOptions = [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
                'spaceAfter' => 0, // Jarak setelah paragraf
                'spaceBefore' => 0, // Jarak sebelum paragraf
                'lineHeight' => 1.0 // Tinggi baris
            ];

            // Tambahkan teks dengan paragraf yang diatur
            $cell->addText("PEMERINTAHAN KABUPATEN AGAM", [
                'name' => 'Times New Roman',
                'size' => 14,
                'bold' => true
            ], $paragraphOptions);

            $cell->addText("NAGARI KAMANG HILIA", [
                'name' => 'Times New Roman',
                'size' => 14,
                'bold' => true
            ], $paragraphOptions);

            $cell->addText("KECAMATAN KAMANG MAGEK", [
                'name' => 'Times New Roman',
                'size' => 14,
                'bold' => true
            ], $paragraphOptions);

            $cell->addText("Jln. M Saleh. Dt Rajo Pangulu, Kamang Hilia Tlp (0752) 7445205 – Kode Pos 26153", [
                'name' => 'Times New Roman',
                'size' => 9
            ], $paragraphOptions);

            // Kolom ketiga untuk logo "logo.jpg"
            $logoCell2 = $table->addCell(1150, [
                'valign' => 'center',
                'borderBottomColor' => '000000',
                'borderBottomSize' => 6
            ]);

            // Cek dan tambahkan logo kedua jika file ada
            $logoPath = public_path('images/logo.jpg');
            if (file_exists($logoPath)) {
                $logoCell2->addImage($logoPath, [
                    'width' => 60,
                    'height' => 60,
                    'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
                ]);
            }

            // Tambahkan Tanggal Surat
            $tanggalSurat = $surat->tanggal
                ? Carbon::parse($surat->tanggal)->format('d F Y')
                : date('d F Y');
            $section->addText("Kamang Hilia, " . $tanggalSurat, [
                'name' => 'Times New Roman',
                'size' => 12
            ], [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::RIGHT,
            ]);

            // Tambahkan Detail Surat
            $table = $section->addTable();
            $table->addRow();
            $table->addCell(1500)->addText("Nomor", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);
            $table->addCell(200)->addText(":", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);
            $table->addCell(4000)->addText($surat->no_surat ?? '-', [
                'name' => 'Times New Roman',
                'size' => 12
            ]);

            $table->addCell(4500)->addText("Kepada", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);

            // Lampiran
            $table->addRow();
            $table->addCell(1500)->addText("Lampiran", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);
            $table->addCell(200)->addText(":", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);
            $table->addCell(4000)->addText($surat->lampiran ?? '-', [
                'name' => 'Times New Roman',
                'size' => 12
            ]);

            // Modifikasi untuk mendukung multiple lembaga
            $lembagaList = $surat->lembaga->pluck('nama_lembaga')->filter()->implode(', ');
            // Menambahkan Cell
            $cell = $table->addCell(4500);

            // Membuat TextRun untuk teks dengan format berbeda
            $textRun = $cell->addTextRun();

            // Menambahkan "Yth:" tanpa bold
            $textRun->addText("Yth: ", [
                'name' => 'Times New Roman',
                'size' => 12,
                'bold' => false // Tidak tebal
            ]);

            // Menambahkan nama lembaga dengan bold
            $textRun->addText($lembagaList ?: 'Tidak Diketahui', [
                'name' => 'Times New Roman',
                'size' => 12,
                'bold' => true // Tebal
            ]);

            // Hal
            $table->addRow();
            $table->addCell(1500)->addText("Hal", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);
            $table->addCell(200)->addText(":", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);

            // Gabungkan jenis surat dan perihal dengan penanganan null
            $jenisSurat = optional($surat->jenissurat)->jenis_surat ?? 'Surat';
            $perihal = $surat->perihal ?? '-';
            $table->addCell(4000)->addText("{$jenisSurat} {$perihal}", [
                'name' => 'Times New Roman',
                'size' => 12,
                'bold' => true
            ]);

            $table->addCell(4500)->addText("di-", [
                'name' => 'Times New Roman',
                'size' => 12,
            ]);
            // Hal
            $table->addRow();
            $table->addCell(1500)->addText("", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);
            $table->addCell(200)->addText("", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);


            $table->addCell(4000)->addText("", [
                'name' => 'Times New Roman',
                'size' => 12,
                'bold' => true
            ]);

            $table->addCell(4500)->addText("Tempat", [
                'name' => 'Times New Roman',
                'size' => 12,
                'bold' => true,
                'italic' => true,
                'underline' => 'single'
            ], [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,

            ]);

            // Tambahkan Isi Surat
            $section->addText("Dengan Hormat,", [
                'name' => 'Times New Roman',
                'size' => 12
            ], [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH,
                'indentation' => ['firstLine' => 432]
            ]);

            $section->addText($surat->isi_surat ?? 'Tidak ada isi surat', [
                'name' => 'Times New Roman',
                'size' => 12
            ], [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH,
                'indentation' => ['firstLine' => 432]
            ]);

            $section->addText("Demikianlah {$jenisSurat} ini disampaikan, atas perhatian Bapak kami ucapkan terima kasih.", [
                'name' => 'Times New Roman',
                'size' => 12
            ], [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::BOTH,
                'indentation' => ['firstLine' => 432]
            ]);

            $section->addTextBreak(2);

            // Tambahkan Penutup
            $footerTable = $section->addTable();
            $footerTable->addRow();
            $footerTable->addCell(6000)->addText(""); // Cell kosong untuk mengatur jarak
            $cell = $footerTable->addCell(4000); // Cell untuk penutup di kanan bawah
            $cell->addText("Mengetahui", [
                'name' => 'Times New Roman',
                'size' => 12
            ], [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
            ]);
            $cell->addText("Wali Nagari Kamang Hilia", [
                'name' => 'Times New Roman',
                'size' => 12
            ], [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
            ]);
            $cell->addTextBreak(3);
            $cell->addText("Drs. Eryanson", [
                'name' => 'Times New Roman',
                'size' => 12,
                'bold' => true
            ], [
                'alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER,
            ]);

            // Tambahkan Tembusan
            $section->addText("Tembusan :", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);
            $section->addText("1. Yth. Bapak Camat Kamang Magek di Kamang Hilia", [
                'name' => 'Times New Roman',
                'size' => 12
            ]);

            // Simpan dan Unduh File Word
            $fileName = 'Surat_' . str_replace([' ', '/'], '_', $surat->judul ?? 'Dokumen') . '.docx';
            $tempFile = tempnam(sys_get_temp_dir(), $fileName);
            $phpWord->save($tempFile, 'Word2007');

            return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);

        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Gagal membuat dokumen Word: ' . $e->getMessage());

            // Kembalikan respon error yang informatif
            return response()->json([
                'error' => 'Gagal membuat dokumen',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    private function validateSuratData($surat)
    {
        // Tambahkan validasi untuk setiap field kritis
        return
            !empty($surat->no_surat) &&
            !empty($surat->lampiran) &&
            !empty($surat->kepada) &&
            !empty($surat->isi_surat) &&
            $surat->jenissurat !== null;
    }

    private function addLetterHeader($section)
    {
        // Tambahkan pemeriksaan file exist sebelum menambahkan gambar
        $agamLogoPath = public_path('images/agam.png');
        $logoPath = public_path('images/logo.jpg');

        if (!file_exists($agamLogoPath) || !file_exists($logoPath)) {
            \Log::warning('Logo file tidak ditemukan');
            // Anda bisa menambahkan logo default atau melewatkan penambahan logo
        }

        // ... (sisanya sama seperti kode asli)
    }

    private function addLetterContent($section, $surat)
    {
        // Tambahkan penanganan null/empty
        $jenisSeurat = optional($surat->jenissurat)->jenis_surat ?? 'Surat';

        // ... (sisanya sama seperti kode asli, dengan penambahan null checking)
    }

    public function edit($id)
    {
        // Ambil data jenis surat, lembaga, dan rapat
        $data_jenissurat = jenissurat::get();
        $data_lembaga = lembaga::get();
        $data_rapat = rapat::get();

        // Ambil data surat berdasarkan ID
        $data = surat::where('id', $id)->first();

        // Mengirimkan data ke view
        return view('mod_surat.form_ubah', [
            'data' => $data,
            'tampiljenissurat' => $data_jenissurat,
            'tampillembaga' => $data_lembaga,
            'tampilrapat' => $data_rapat
        ]);
    }
    public function update(Request $request, $id)
    {
        // Ambil data surat berdasarkan ID
        $data = surat::where('id', $id)->first();

        // Update data surat
        $data->no_surat = $request->no_surat;
        $data->jenissurat_id = $request->jenis_surat;
        $data->tgl_surat = $request->tgl_surat;
        $data->perihal = $request->perihal;
        $data->isi_surat = str_replace(['<p>', '</p>'], '', $request->input('isi_surat'));
        $data->lampiran = $request->lampiran;
        $data->status = $request->status;

        // Sinkronkan lembaga yang dipilih
        // Menggunakan sync() untuk memastikan lembaga yang dipilih sesuai dengan input
        $data->lembagas()->sync($request->nama_lembaga);

        // Simpan data surat setelah update
        $data->save();

        // Redirect ke halaman surat setelah berhasil disimpan
        return redirect('/surat');
    }

    public function destroy($id)
    {
        // Hapus data surat berdasarkan ID
        surat::where('id', $id)->delete();

        // Redirect kembali ke halaman surat
        return redirect('/surat');
    }
    public function detail($id)
    {
        $data_jenissurat = jenissurat::get();
        $data = surat::where('id', $id)->first();
        return view('mod_surat.detail', ['data' => $data, 'tampiljenissurat' => $data_jenissurat]);
    }
    public function cetak($id)
    {
        $data_jenissurat = jenissurat::get();
        $data = surat::where('id', $id)->first();
        $pdf = PDF::loadView('mod_surat.cetak', ['data' => $data, 'tampiljenissurat' => $data_jenissurat]);
        return $pdf->stream();
    }

}

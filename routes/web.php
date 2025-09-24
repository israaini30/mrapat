<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\JenissuratController;
use App\Http\Controllers\LaporanAgendaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LembagaController;
use App\Http\Controllers\NotulensiController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\PerangkatController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PimpinanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RapatController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\UndanganController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index']);
    Route::post('/profile', [ProfileController::class, 'store']);
    Route::post('/profile/password', [ProfileController::class, 'storepassword']);


    Route::middleware(['auth', 'role:1'])->group(function () {
        Route::resource("/user", UserController::class);
        Route::get('/jabatan', [JabatanController::class, 'index']);
        Route::get('/jabatan/create', [JabatanController::class, 'create']);
        Route::post('/jabatan', [JabatanController::class, 'store']);
        Route::get('/jabatan/{id}/edit', [JabatanController::class, 'edit']);
        Route::post('/jabatan/{id}', [JabatanController::class, 'update']);
        Route::delete('/jabatan/{id}', [JabatanController::class, 'destroy']);
        Route::get('/jabatan/cetak', [JabatanController::class, 'cetak']);
        // routes/web.php
        Route::post('/rapat/{id}/upload-dokumentasi', [RapatController::class, 'uploadDokumentasi'])->name('rapat.uploadDokumentasi');
        Route::resource("/perangkat", PerangkatController::class);
        Route::resource("/lembaga", LembagaController::class);
        Route::resource("/ruangan", RuanganController::class);
        // Route::resource("/agenda", AgendaController::class);
        // Route::get('/agenda/filter', [AgendaController::class, 'filter'])->name('agenda.filter');
        Route::resource("/pimpinan", PimpinanController::class);
        Route::resource("/surat", SuratController::class);
        Route::get('/surat/{id}/detail', [SuratController::class, 'detail']);
        Route::get('/surat/{id}/cetak', [SuratController::class, 'cetak']);
        Route::get('/rapat/{id}/cetak-undangan/{peserta_id}', [RapatController::class, 'cetakUndangan'])->name('rapat.cetakUndangan');
        Route::get('/surat/{id}/generate-word', [SuratController::class, 'generateWord'])->name('surat.generateWord');
        // Route::get('/surat/cetak/{id}', [SuratController::class, 'cetakSuratWord'])->name('surat.cetak');
        Route::get('/surat/{id}/download-word', [SuratController::class, 'downloadWord'])->name('surat.downloadWord');
        Route::get('/surat/download-word/{id}', [SuratController::class, 'downloadWord'])->name('surat.downloadWord');
        Route::get('/laporan/surat-keluar', [LaporanController::class, 'laporanSurat'])->name('laporan.surat_keluar');
        Route::get('/surat/{id}/cetak', [SuratController::class, 'cetakSurat'])->name('surat.cetak');
        
        Route::resource("/jenissurat", JenissuratController::class);
        Route::resource("/peserta", PesertaController::class);
        // Route::resource("/absensi", AbsensiController::class);

        Route::resource("/notulensi", NotulensiController::class);
        Route::get('/notulensi/create/{rapat_id?}', [NotulensiController::class, 'create'])->name('notulensi.create');
        // Route::get('/agenda/{id}/print', [LaporanAgendaController::class, 'print'])->name('agenda.print');
        Route::get('/agenda/print/{rapatId}', [LaporanAgendaController::class, 'printAgenda'])->name('agenda.print');
        Route::get('/agenda/filter', [AgendaController::class, 'filter'])->name('agenda.filter');




    });
    Route::middleware(['auth', 'role:1,2,3,4'])->group(function () {
        Route::resource("/agenda", AgendaController::class);
        Route::get('/agenda/filter', [AgendaController::class, 'filter'])->name('agenda.filter');

    });

    Route::middleware(['auth', 'role:1,2'])->group(function () {
        // Semua rute di sini bisa diakses oleh admin dan pimpinan
        Route::resource("/rapat", RapatController::class);
        Route::resource("/penugasan", PenugasanController::class);
        Route::get('/penugasan/{id}', [PenugasanController::class, 'show']);
        // Route::get('/rapat/{id}/detail', [RapatController::class, 'detail'])->name('rapat.detail');
        Route::get('/rapat/{id}/detail', [RapatController::class, 'detail'])->name('rapat.detail')->middleware(['auth', 'role:1,2']);
        Route::get('/rapat/{id}/cetakSurat', [RapatController::class, 'cetakSurat'])->name('rapat.cetakSurat');
        Route::get('/rapat/{id}/kirim-undangan', [RapatController::class, 'kirimUndanganWhatsApp'])->name('rapat.kirimUndangan');
        Route::get('/laporan/notulensi', [LaporanController::class, 'laporanNotulensi'])->name('laporan.notulensi');
        Route::get('/laporan/cetak-notulensi', [LaporanController::class, 'cetakLaporanNotulensi'])->name('laporan.cetakLaporanNotulensi');
        Route::get('/laporan/notulensi/cetak', [LaporanController::class, 'cetakNotulensi'])->name('laporan.notulensi.cetak');
        Route::get('/laporan/surat-keluar', [LaporanController::class, 'laporanSurat'])->name('laporan.surat_keluar');
        Route::get('/cetak-surat', [LaporanController::class, 'cetakSurat'])->name('cetak.surat');
   
    });
    Route::middleware(['auth', 'role:2'])->group(function () {

        // Route::post('/rapat/{id}/setujui', [RapatController::class, 'setujui'])->name('rapat.setujui');
        Route::post('/rapat/{id}/persetujuan', [RapatController::class, 'setujui'])->name('rapat.setujui');

    });

    Route::middleware(['auth', 'role:1,2,3'])->group(function () {
        // Rute khusus untuk bendahara
        Route::resource('anggaran', AnggaranController::class);

        Route::get('/laporan/anggaran', [LaporanController::class, 'laporanAnggaran'])->name('laporan.anggaran');
        Route::get('/laporan/cetak-anggaran', [LaporanController::class, 'cetakLaporanAnggaran'])->name('laporan.cetakLaporanAnggaran');
        Route::get('/laporan/absensi', [LaporanController::class, 'laporanAbsensi'])->name('laporan.absensi');
        Route::get('/laporan/anggaran/cetak', [LaporanController::class, 'cetakAnggaran'])->name('laporan.anggaran.cetak');
        Route::get('/laporan/absensi', [LaporanController::class, 'laporanAbsensi'])->name('laporan.absensi');
        Route::get('/laporan/absensi/cetak', [LaporanController::class, 'cetakAbsensi'])->name('laporan.absensi.cetak');
        Route::get('/laporan/absensi/cetak/{id}', [LaporanController::class, 'cetakAbsensi'])->name('laporan.cetak_absensi');

    });

    Route::middleware(['auth', 'role:1,4'])->group(function () {
        // Rute khusus untuk peserta
        Route::resource("/absensi", AbsensiController::class);
        Route::get('absensi/get-peserta/{rapat_id}', [AbsensiController::class, 'getPesertaByRapat']);
        Route::get('/rapat/akan-berlangsung', [RapatController::class, 'upcomingMeetings']);
        Route::get('/penugasan-saya', [PenugasanController::class, 'penugasanPeserta'])
            ->middleware(['auth', 'role:peserta'])
            ->name('penugasan.saya');
        Route::get('/penugasan/{id}/lengkapi', [PenugasanController::class, 'editPeserta'])
            ->middleware(['auth', 'role:peserta']);
        Route::put('/penugasan/{id}/lengkapi', [PenugasanController::class, 'updatePeserta'])
            ->middleware(['auth', 'role:peserta']);

    });
    Route::middleware(['auth', 'role:1,4'])->group(function () {
        // Rute khusus untuk peserta
        Route::resource("/absensi", AbsensiController::class);
        Route::get('absensi/get-peserta/{rapat_id}', [AbsensiController::class, 'getPesertaByRapat']);
        Route::get('/rapat/akan-berlangsung', [RapatController::class, 'upcomingMeetings']);
        Route::get('/penugasan-saya', [PenugasanController::class, 'penugasanPeserta'])
            ->middleware(['auth', 'role:peserta'])
            ->name('penugasan.saya');
        Route::get('/penugasan/{id}/lengkapi', [PenugasanController::class, 'editPeserta'])
            ->middleware(['auth', 'role:peserta']);
        Route::put('/penugasan/{id}/lengkapi', [PenugasanController::class, 'updatePeserta'])
            ->middleware(['auth', 'role:peserta']);

        Route::get('/tugas-saya', [PenugasanController::class, 'tugasSaya'])->name('tugas.saya');
        Route::get('/tugas/isi/{id}', [PenugasanController::class, 'isiTugas'])->name('tugas.isi');

        Route::get('/tugas-saya/{id}', [PenugasanController::class, 'isiTugas'])->name('tugas.isi');
        Route::put('/tugas-saya/{id}', [PenugasanController::class, 'isiTugasUpdate'])->name('tugas.update');
        Route::put('/tugas/update/{id}', [PenugasanController::class, 'updateTugas'])->name('tugas.update');

    });
    Route::middleware(['auth', 'role:4'])->group(function () {
        // Rute khusus untuk peserta
        Route::get('/penugasan-saya', [PenugasanController::class, 'penugasanPeserta'])
            ->middleware(['auth', 'role:peserta'])
            ->name('penugasan.saya');
        Route::get('/penugasan/{id}/lengkapi', [PenugasanController::class, 'editPeserta'])
            ->middleware(['auth', 'role:peserta']);
        Route::put('/penugasan/{id}/lengkapi', [PenugasanController::class, 'updatePeserta'])
            ->middleware(['auth', 'role:peserta']);


    });




});

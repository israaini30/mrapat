<?php

namespace App\Console\Commands;
use App\Models\rapat;
use Illuminate\Console\Command;
use Carbon\Carbon;
class UpdateRapatStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-rapat-status';
    

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update status rapat berdasarkan waktu saat ini';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Ambil semua rapat yang masih berstatus dijadwalkan atau proses
        $rapats = rapat::whereIn('status', ['dijadwalkan', 'proses'])->get();

        $currentTime = Carbon::now();

        foreach ($rapats as $rapat) {
            $jamMulai = Carbon::createFromFormat('H:i', $rapat->jam_mulai);
            $jamSelesai = Carbon::createFromFormat('H:i', $rapat->jam_selesai);

            if ($jamMulai > $currentTime) {
                $rapat->status = 'dijadwalkan';
            } elseif ($jamSelesai < $currentTime) {
                $rapat->status = 'selesai';
            } else {
                $rapat->status = 'proses';
            }

            // Simpan perubahan
            $rapat->save();
        }

        $this->info('Status rapat berhasil diperbarui berdasarkan waktu saat ini.');
    }
}

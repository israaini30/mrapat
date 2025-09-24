<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rinciananggaran extends Model
{
    use HasFactory;
    protected $table = 'rincian_anggaran';
    protected $fillable = ['anggaran_id', 'jenis_anggaran', 'jumlah_unit','harga_satuan','total_harga','keterangan'];

    // Relasi ke AnggaranRapat
    public function anggaran()
    {
        return $this->belongsTo(anggaran::class, 'anggaran_id');
    }
}

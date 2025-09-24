<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class anggaran extends Model
{
    use HasFactory;
    protected $table = 'anggaran_rapat';
    protected $fillable = ['rapat_id', 'total_anggaran'];
    public function rapat()
    {
        return $this->belongsTo(rapat::class, 'rapat_id');
    }

    // Relasi ke RincianAnggaran
    public function rincianAnggaran()
    {
        return $this->hasMany(rinciananggaran::class, 'anggaran_id');
    }
}

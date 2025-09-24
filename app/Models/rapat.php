<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rapat extends Model
{
    use HasFactory;
    protected $table = 'rapat';

    protected $fillable = ['perihal', 'tgl_rapat', 'jam_mulai', 'jam_selesai', 'ruang_id', 'pimpinan_id','sekretaris_id', 'surat_id', 'status', 'dokumentasi'];
    protected $casts = [
        'tgl_rapat' => 'datetime', // Konversi otomatis ke objek Carbon
    ];
    public function peserta()
    {
        return $this->belongsToMany(peserta::class, 'peserta_rapat', 'rapat_id', 'peserta_id');
    }
    public function ruangan()
    {
        return $this->belongsTo(ruangan::class, 'ruang_id', 'id');
    }
    public function pimpinan()
    {
        return $this->belongsTo(pimpinan::class, 'pimpinan_id');
    }

    public function surat()
    {
        return $this->belongsTo(surat::class, 'surat_id', 'id');
    }
    public function agenda()
    {
        return $this->hasMany(agenda::class, 'rapat_id');
    }

    public function absensi()
    {
        return $this->hasMany(absensi::class);
    }
    public function notulensi()
    {
        return $this->hasMany(notulensi::class);
    }
    public function penugasan()
    {
        return $this->hasMany(penugasan::class, 'rapat_id');
    }
    public function anggaran()
    {
        return $this->hasMany(anggaran::class, 'rapat_id');
    }
    public function sekretaris()
    {
        return $this->belongsTo(User::class, 'sekretaris_id');
    }

}

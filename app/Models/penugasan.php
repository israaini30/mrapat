<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class penugasan extends Model
{
    use HasFactory;
    protected $table = "penugasan";

    protected $fillable = ['id', 'rapat_id', 'peserta_id', 'tugas', 'tenggat_waktu', 'status', 'file'];

    public function rapat()
    {
        return $this->belongsTo(rapat::class, 'rapat_id');
    }
    public function peserta()
    {
        return $this->belongsTo(peserta::class, 'peserta_id');
    }   

    public function files()
    {
        return $this->hasMany(PenugasanFile::class);
    }
    public function setFileAttribute($value)
    {
        $this->attributes['file'] = $value;
        $this->attributes['status'] = 'proses'; // Ubah status otomatis jika file diisi
    }
}

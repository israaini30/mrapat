<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class peserta extends Model
{
    use HasFactory;
    protected $table = "peserta";
    protected $fillable = ['nama_peserta', 'jabatan', 'lembaga_id', 'email', 'wa', 'jekel', 'user_id'];
    public $timestamps = true;

    public function rapat()
    {
        return $this->belongsToMany(rapat::class, 'peserta_rapat', 'peserta_id', 'rapat_id');
    }
    public function penugasan()
    {
        return $this->hasMany(penugasan::class, 'peserta_id');
    }
    public function lembaga()
    {
        return $this->belongsTo(lembaga::class)->withDefault();
    }

    public function absensi()
    {
        return $this->hasMany(absensi::class)->withDefault();
    }
    public function notulensi()
    {
        return $this->hasMany(notulensi::class)->withDefault();
    }
    public function user()
    {
        
        return $this->belongsTo(User::class, 'user_id');
    }


}

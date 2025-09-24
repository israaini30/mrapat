<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class absensi extends Model
{
    use HasFactory;
    protected $table="absensi";
    protected $fillable=['id','peserta_id','rapat_id','kehadiran','ttd'];
    
    public function rapat(){
        return $this->belongsTo(rapat::class)->withDefault();
    }
    public function peserta(){
        return $this->belongsTo(peserta::class)->withDefault();
    }
}

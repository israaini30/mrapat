<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class penugasanFile extends Model
{
    use HasFactory;
    protected $table = "penugasan_files";

    protected $fillable = ['id', 'penugasan_id', 'file_path', 'deskripsi'];
    public function penugasan()
    {
        return $this->belongsTo(Penugasan::class);
    }
    public function peserta()
    {
        return $this->belongsTo(Peserta::class, 'peserta_id');
    }

}

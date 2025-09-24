<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class lembaga extends Model
{
    use HasFactory;
    protected $table = "lembaga";

    protected $fillable = ['id', 'nama_lembaga', 'alamat_lbg'];

    public function surat()
    {
        return $this->hasMany(surat::class)->withDefault();
    }
    public function surats()
    {
        return $this->belongsToMany(Surat::class, 'lembaga_surat', 'lembaga_id', 'surat_id');
    }


}

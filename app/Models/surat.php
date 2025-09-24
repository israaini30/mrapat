<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class surat extends Model
{
    use HasFactory;
    protected $table = 'surat';
    protected $fillable = ['no_surat', 'jenissurat_id', 'tgl_surat', 'perihal', 'isi_surat', 'lampiran', 'status'];

    public function jenissurat()
    {
        return $this->belongsTo(jenissurat::class, 'jenissurat_id', 'id');
    }
    // public function lembaga()
    // {
    //     return $this->belongsTo(lembaga::class, 'lembaga_id', 'id');
    // }
    public function lembaga()
    {
        return $this->belongsToMany(Lembaga::class, 'lembaga_surat');
    }
    // public function rapat(){
    // return $this->hasMany(rapat::class)->withDefault();
    // }
    public function rapat()
    {
        return $this->hasMany(rapat::class, 'surat_id');
    }
    public function lembagas()
    {
        return $this->belongsToMany(Lembaga::class, 'lembaga_surat', 'surat_id', 'lembaga_id');
    }
}

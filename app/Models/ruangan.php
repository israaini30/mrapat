<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ruangan extends Model
{
    use HasFactory;
    protected $table='ruangan';
    protected $fillable=['id','nama_ruangan','kapasitas','lokasi_ruangan'];
    public function rapat()
    {
        return $this->hasMany(rapat::class);
        
    }
}

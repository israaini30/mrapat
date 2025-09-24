<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class jenissurat extends Model
{
    use HasFactory;
    protected $table='jenissurat';
    protected $fillable=['id','jenis_surat'];
    public function surat(){
        return $this->hasMany(surat::class)->withDefault();

    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pimpinan extends Model
{
    use HasFactory;
    protected $table="pimpinan";
    public function agenda(){
        return $this->hasMany(agenda::class);
    }
    public function rapat()
    {
        return $this->hasMany(rapat::class)->withDefault();
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

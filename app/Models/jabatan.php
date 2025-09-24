<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class jabatan extends Model
{
    use HasFactory;
    protected $table ="jabatan";

    public function perangkat(){
        return $this->hasMany(perangkat::class);
    }
}

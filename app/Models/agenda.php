<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class agenda extends Model
{
    use HasFactory;
    protected $table="agenda";
    protected $fillable=['id','rapat_id','topik','waktu','deskripsi'];
    
    public function rapat()
    {
        return $this->belongsTo(rapat::class, 'rapat_id');
    }
    
    
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class notulensi extends Model
{
    use HasFactory;
    protected $table = "notulensi";
    protected $fillable = ['id', 'rapat_id', 'waktu_catat', 'catatan'];

    public function rapat()
    {
        return $this->belongsTo(rapat::class)->withDefault();
    }
    public function sekretaris()
    {
        return $this->belongsTo(User::class, 'sekretaris_id')
            ->where('role_id', 1); // 1 adalah role_id untuk admin
    }

}

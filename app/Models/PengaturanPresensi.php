<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanPresensi extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function sub_wilayah()
    {
        return $this->belongsTo(SubWilayah::class, 'id_wilayah', 'id');
    }
}

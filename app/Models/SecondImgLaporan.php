<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondImgLaporan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Relasi balik ke laporan personil
     */
    public function laporanPersonil()
    {
        return $this->belongsTo(SecondLaporanPersonil::class, 'second_laporan_personil_id');
    }
}

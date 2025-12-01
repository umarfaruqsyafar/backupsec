<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondLaporanMg extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function pesan()
    {
        return $this->hasMany(SecondPesan::class, 'second_laporan_mg_id');
    }
    public function nilai()
    {
        return $this->hasOne(SecondNilaiLaporan::class, 'second_laporan_mg_id');
    }
}

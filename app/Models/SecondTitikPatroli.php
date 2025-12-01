<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondTitikPatroli extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'second_area_wilayah_id', 'lat', 'lng', 'pos', 'lokasi'];

    public function laporanPatroli()
    {
        return $this->hasMany(SecondPatroliSecurity::class, 'second_titik_patroli_id');
    }

    public function area()
    {
        return $this->belongsTo(SecondAreaWilayah::class, 'second_area_wilayah_id');
    }

}

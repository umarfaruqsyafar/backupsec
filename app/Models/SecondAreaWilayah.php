<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondAreaWilayah extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'area', 'second_wilayah_id'];

    public function wilayah()
    {
        return $this->belongsTo(SecondWilayah::class, 'second_wilayah_id');
    }

    public function titikAbsen()
    {
        return $this->hasOne(SecondTitikAbsen::class, 'second_area_wilayah_id');
    }

    public function titikPatroli()
    {
        return $this->hasMany(SecondTitikPatroli::class, 'second_area_wilayah_id');
    }
}

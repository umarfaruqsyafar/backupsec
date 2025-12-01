<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondWilayah extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'id',
        'nama',
        'group',
    ];

    public function regu()
    {
        return $this->hasMany(SecondRegu::class);
    }

    public function area()
    {
        return $this->hasMany(SecondAreaWilayah::class);
    }

    public function penempatan()
    {
        return $this->hasMany(SecondPenempatanPersonil::class);
    }

    public function jamAbsen()
    {
        return $this->hasMany(SecondJamAbsen::class);
    }

    public function detail()
    {
        return $this->hasOne(SecondWilayahDetail::class, 'second_wilayah_id');
    }

    public function map()
    {
        return $this->hasOne(SecondWilayahMap::class, 'second_wilayah_id');
    }
}

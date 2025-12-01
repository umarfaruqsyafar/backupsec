<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TitikPatroli extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function patroli()
    {
        return $this->hasMany(Patroli::class, 'id_titik_patroli');
    }

    public function sub_wilayah()
    {
        return $this->belongsTo(SubWilayah::class, 'id_wilayah', 'id');
    }
}

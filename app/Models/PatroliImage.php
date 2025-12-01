<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatroliImage extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function patroliTitik()
    {
        return $this->hasMany(Patroli::class, 'id_titik_patroli');
    }

    // public function patroli()
    // {
    //     return $this->belongsTo(Patroli::class, 'id', 'id_patroli'); // Pastikan kolom ini ada di tabel PatroliImage
    // }
}

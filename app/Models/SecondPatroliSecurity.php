<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondPatroliSecurity extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function gambarPatroli()
    {
        return $this->hasMany(SecondGambarPatroliSecurity::class, 'second_patroli_security_id');
    }

    public function titikPatroli()
    {
        return $this->belongsTo(SecondTitikPatroli::class, 'second_titik_patroli_id');
    }


    public function user()
    {
        return $this->belongsTo(SecondUser::class, 'second_user_id');
    }

    public function verifikasi()
    {
        return $this->hasOne(SecondAccPatroli::class, 'second_patroli_security_id');
    }
}

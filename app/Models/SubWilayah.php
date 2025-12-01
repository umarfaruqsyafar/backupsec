<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubWilayah extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function absensi()
    {
        return $this->hasOne(TitikAbsen::class, 'id_wilayah');
    }

    public function regu()
    {
        return $this->hasMany(PengaturanPresensi::class, 'id_wilayah');
    }

    public function titik_patroli()
    {
        return $this->hasMany(TitikPatroli::class, 'id_wilayah', 'id');
    }

    public function titik_patroli_aktif($tanggal)
    {
        return $this->titik_patroli()
            ->whereHas('patroli', function ($query) use ($tanggal) {
                $query->whereDate('created_at', $tanggal);
            })
            ->with(['patroli' => function ($query) use ($tanggal) {
                $query->whereDate('created_at', $tanggal)->with('user');
            }])
            ->get();
    }
}

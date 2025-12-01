<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanWilayah extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function chat()
    {
        return $this->hasMany(LaporanChat::class, 'id_laporan');
    }

    public function lastChat()
    {
        return $this->hasOne(LaporanChat::class, 'id_laporan')->orderByDesc('id');
    }
}

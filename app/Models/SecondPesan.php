<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondPesan extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * Relasi ke user wilayah
     */
    public function userWilayah()
    {
        return $this->belongsTo(SecondUser::class, 'mg_wilayah_id');
    }

    /**
     * Relasi ke user HO
     */
    public function userHo()
    {
        return $this->belongsTo(SecondUser::class, 'staff_ho_id');
    }

    public function dilihat()
    {
        return $this->hasMany(SecondLihatPesan::class, 'second_pesan_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondPenempatanPersonil extends Model
{
    use HasFactory;
    protected $fillable = [
        'second_user_id',
        'second_wilayah_id',
        'second_role_id',
        'second_regu_id',
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(SecondUser::class, 'second_user_id');
    }

    public function wilayah()
    {
        return $this->belongsTo(SecondWilayah::class, 'second_wilayah_id');
    }

    public function role()
    {
        return $this->belongsTo(SecondRole::class, 'second_role_id');
    }

    public function regu()
    {
        return $this->belongsTo(SecondRegu::class, 'second_regu_id');
    }

    public function shifts()
    {
        return $this->hasMany(SecondShiftPersonil::class, 'second_user_id', 'second_user_id');
    }

}

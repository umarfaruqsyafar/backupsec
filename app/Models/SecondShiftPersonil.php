<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondShiftPersonil extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'second_user_id',
        'second_jam_absen_id',
    ];

    public function user()
    {
        return $this->belongsTo(SecondUser::class, 'second_user_id');
    }

    public function jamAbsen()
    {
        return $this->belongsTo(SecondJamAbsen::class, 'second_jam_absen_id');
    }


}

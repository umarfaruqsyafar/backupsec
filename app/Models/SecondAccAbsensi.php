<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondAccAbsensi extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function absen()
    {
        return $this->belongsTo(SecondAbsenSecurity::class, 'second_absen_security_id');
    }

    public function user()
    {
        return $this->belongsTo(SecondUser::class, 'second_user_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JamPresensi extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function subPresensi()
    {
        return $this->hasMany(JamPresensiSub::class, 'id_jam');
    }
}

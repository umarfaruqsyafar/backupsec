<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondJamAbsen extends Model
{
    use HasFactory;

    protected $fillable = ['shift', 'second_wilayah_id', 'jam_masuk', 'start_jam_masuk', 'end_jam_masuk', 'jam_pulang', 'start_jam_pulang', 'end_jam_pulang'];

    public function wilayah()
    {
        return $this->belongsTo(SecondWilayah::class, 'second_wilayah_id');
    }
    
}

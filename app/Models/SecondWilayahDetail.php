<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondWilayahDetail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function wilayah()
    {
        return $this->belongsTo(SecondWilayah::class, 'second_wilayah_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecondWilayahMg extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function wilayah()
    {
        return $this->hasOne(SecondWilayah::class, 'id', 'second_wilayah_id');
    }
}
